<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = CartController::cartWithProductsFor($request);

        if (empty($cart['items'])) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = CartController::cartWithProductsFor($request);

        if (empty($cart['items'])) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ], [], [
            'name' => 'الاسم',
            'phone' => 'رقم الهاتف',
            'address' => 'العنوان',
        ]);

        $order = DB::transaction(function () use ($data, $cart, $request) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total' => $cart['total'],
                'status' => 'pending',
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'تم إنشاء طلبك بنجاح!');
    }
}
