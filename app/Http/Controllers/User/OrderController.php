<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Store a new order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.food_id' => ['required', 'exists:foods,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $orderDetails = [];

            // Validate stock and calculate totals
            foreach ($validated['items'] as $item) {
                $food = Food::lockForUpdate()->findOrFail($item['food_id']);

                if ($food->stock < $item['quantity']) {
                    throw new \Exception("Stok {$food->name} tidak mencukupi. Tersisa: {$food->stock}");
                }

                $subtotal = $food->price * $item['quantity'];
                $totalPrice += $subtotal;

                $orderDetails[] = [
                    'food_id' => $food->id,
                    'quantity' => $item['quantity'],
                    'price' => $food->price,
                    'subtotal' => $subtotal,
                ];

                // Reduce stock
                $food->decrement('stock', $item['quantity']);
            }

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $totalPrice,
                'status' => 'success',
            ]);

            // Create order details
            foreach ($orderDetails as $detail) {
                $order->details()->create($detail);
            }

            DB::commit();

            return redirect()->route('order.success', $order)
                ->with('success', 'Makanan berhasil dipesan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show order success page
     */
    public function success(Order $order)
    {
        // Ensure user can only see their own order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('details.food');
        return view('user.order-success', compact('order'));
    }
}
