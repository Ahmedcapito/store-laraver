<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->cartWithProducts($request);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);

        $cart[$product->id] = ($cart[$product->id] ?? 0) + $qty;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'تمت إضافة المنتج للسلة.');
    }

    public function update(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $qty;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'تم تحديث السلة.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'تم حذف المنتج من السلة.');
    }

    public static function cartWithProductsFor(Request $request): array
    {
        $raw = $request->session()->get('cart', []);
        $items = [];
        $total = 0;

        if (! empty($raw)) {
            $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');
            foreach ($raw as $productId => $qty) {
                $product = $products->get($productId);
                if (! $product) {
                    continue;
                }
                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $items[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return ['items' => $items, 'total' => $total];
    }

    private function cartWithProducts(Request $request): array
    {
        return self::cartWithProductsFor($request);
    }
}
