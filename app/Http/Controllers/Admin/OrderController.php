<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    private const STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'shipped',
        'delivered',
        'cancelled',
    ];

    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') &&
            in_array($request->status, self::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

            return redirect()->route('admin.orders.index', $request->only('search', 'status'))
            ->with('success', 'Order updated successfully.');
    }
    public function edit(Order $order)
{
    return view('admin.orders.edit', compact('order'));
}

    
public function export(): StreamedResponse
{
    $filename = 'orders-' . now()->format('Y-m-d-His') . '.csv';

    return response()->streamDownload(function () {
        $handle = fopen('php://output', 'w');

        // UTF-8 BOM for Excel compatibility.
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'Order Number',
            'Customer Name',
            'Mobile Number',
            'City',
            'Product',
            'Package',
            'Quantity',
            'Unit Price',
            'Total Price',
            'Status',
            'Admin Notes',
            'Order Date',
        ]);

        Order::query()
            ->orderBy('id')
            ->chunk(500, function ($orders) use ($handle) {
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->order_number,
                        $order->customer_name,

                        // Excel formula forces the phone number to text.
                        '="' . str_replace('"', '""', (string) $order->mobile_number) . '"',

                        $order->city,
                        $order->product_name,
                        $order->package_name,
                        $order->quantity,
                        $order->unit_price,
                        $order->total_price,
                        $order->status,
                        $order->admin_notes,
                        $order->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

        fclose($handle);
    }, $filename, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}

}
