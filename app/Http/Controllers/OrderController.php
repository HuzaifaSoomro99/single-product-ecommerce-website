<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate customer and order information.
        $validated = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:150',
            ],
            'mobile_number' => [
                'required',
                'string',
                'max:25',
                'regex:/^[0-9+\-\s()]{7,25}$/',
            ],
            'city' => [
                'required',
                'string',
                'max:100',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],
            'package_id' => [
                'nullable',
                'integer',
                'exists:product_packages,id',
            ],
            'fbp' => [
                'nullable',
                'string',
                'max:255',
            ],
            'fbc' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        // 2. Find the active product.
        $product = Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (!$product) {
            return back()
                ->withErrors([
                    'order' => 'No active product is currently available.',
                ])
                ->withInput();
        }

        // 3. Check whether packages are enabled.
        $packagesEnabled = SiteSetting::query()
            ->where('key', 'packages_enabled')
            ->value('value') === '1';

        $package = null;

        // 4. Validate the selected package.
        if ($packagesEnabled) {
            $activePackagesExist = ProductPackage::query()
                ->where('is_active', true)
                ->exists();

            if ($activePackagesExist) {
                if (empty($validated['package_id'])) {
                    throw ValidationException::withMessages([
                        'package_id' => 'Please select a package.',
                    ]);
                }

                $package = ProductPackage::query()
                    ->where('is_active', true)
                    ->find($validated['package_id']);

                if (!$package) {
                    throw ValidationException::withMessages([
                        'package_id' => 'Please select a valid package.',
                    ]);
                }

                if (
                    (int) $package->quantity < 1 ||
                    !is_numeric($package->price) ||
                    (float) $package->price < 0
                ) {
                    throw ValidationException::withMessages([
                        'package_id' => 'The selected package has invalid pricing or quantity.',
                    ]);
                }
            }
        }

        // 5. Calculate final quantity and total price.
        $selectedQuantity = (int) $validated['quantity'];

        if ($package) {
            // Quantity represents the number of packages ordered.
            $quantity = (int) $package->quantity * $selectedQuantity;

            $totalPrice = round(
                (float) $package->price * $selectedQuantity,
                2
            );
        } else {
            // Without packages, quantity represents individual products.
            $quantity = $selectedQuantity;

            $totalPrice = round(
                (float) $product->price * $quantity,
                2
            );
        }

        // 6. Final price and quantity checks.
        if (
            $quantity < 1 ||
            !is_finite($totalPrice) ||
            $totalPrice < 0
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'The selected quantity or price is invalid.',
            ]);
        }

        // Average price per individual item.
        $unitPrice = round($totalPrice / $quantity, 2);

        // 7. Save the order inside a database transaction.
        $order = DB::transaction(function () use (
            $validated,
            $product,
            $package,
            $selectedQuantity,
            $quantity,
            $totalPrice,
            $unitPrice
        ) {
            return Order::create([
                'order_number' => 'DE-'
                    . now()->format('Ymd')
                    . '-'
                    . strtoupper(Str::random(6)),

                'customer_name' => $validated['customer_name'],
                'mobile_number' => $validated['mobile_number'],
                'city' => $validated['city'],

                'product_name' => $product->name,

                'package_name' => $package
                    ? $package->title
                        . ($selectedQuantity > 1
                            ? ' x ' . $selectedQuantity
                            : '')
                    : null,

                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,

                'status' => 'pending',
                'event_id' => (string) Str::uuid(),

                'fbp' => $validated['fbp'] ?? null,
                'fbc' => $validated['fbc'] ?? null,
            ]);
        });

        // 8. Send Purchase event to Meta Conversions API.
        // Tracking failure must never cancel a saved COD order.
        $pixelId = config('services.meta.pixel_id');
        $accessToken = config('services.meta.access_token');

        if ($pixelId && $accessToken) {
            try {
                $eventUrl = route('landing.home', [
                    'lang' => $request->route('lang')
                        ?? $request->query('lang', config('app.locale', 'en')),
                ]);

                $eventData = [
                    'data' => [
                        [
                            'event_name' => 'Purchase',
                            'event_time' => now()->timestamp,
                            'event_id' => $order->event_id,
                            'action_source' => 'website',
                            'event_source_url' => $request->fullUrl(),

                            'user_data' => array_filter([
                                'client_ip_address' => $request->ip(),
                                'client_user_agent' => $request->userAgent(),
                                'fbp' => $order->fbp,
                                'fbc' => $order->fbc,
                            ], static function ($value) {
                                return $value !== null && $value !== '';
                            }),

                            'custom_data' => [
                                'currency' => 'PKR',
                                'value' => (float) $order->total_price,
                                'order_id' => $order->order_number,
                            ],
                        ],
                    ],
                ];

                $testEventCode = config(
                    'services.meta.test_event_code'
                );

                if ($testEventCode) {
                    $eventData['test_event_code'] = $testEventCode;
                }

                $apiVersion = config(
                    'services.meta.graph_api_version',
                    'v26.0'
                );

                $response = Http::timeout(5)
                    ->post(
                        'https://graph.facebook.com/'
                            . $apiVersion
                            . '/'
                            . $pixelId
                            . '/events',
                        array_merge($eventData, [
                            'access_token' => $accessToken,
                        ])
                    );

                if (!$response->successful()) {
                    Log::warning('Meta CAPI request failed.', [
                        'status' => $response->status(),
                        'response' => $response->json(),
                    ]);
                }
            } catch (\Throwable $exception) {
                Log::warning(
                    'Meta CAPI request could not be completed.',
                    [
                        'message' => $exception->getMessage(),
                    ]
                );
            }
        }

        // 9. Redirect back to the landing page with success message.
        $locale = $request->route('lang')
            ?? $request->query('lang', config('app.locale', 'en'));

        return redirect()
            ->route('landing.home', [
                'lang' => $locale,
            ])
            ->with(
                'order_success',
                'Your order has been placed successfully.'
            )
            ->with('purchase_event', [
                'event_id' => $order->event_id,
                'value' => (float) $order->total_price,
                'currency' => 'PKR',
            ]);
    }
}
