<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CartController extends Controller
{
    // tampilkan semua item cart user yang login
    public function index(Request $request)
    {
        return CartItem::with('product')
            ->where('user_id', $request->user()->id)
            ->get();
    }

    // tambah produk ke cart
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::updateOrCreate(
            [
                'user_id'    => $request->user()->id,
                'product_id' => $request->product_id,
            ],
            [
                'quantity' => DB::raw('quantity + ' . $request->quantity),
            ]
        );

        return response()->json($cartItem, 201);
    }

    // update jumlah produk di cart
    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorize('update', $cartItem); // opsional: pastikan hanya pemiliknya yang bisa update

        $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json($cartItem);
    }

    // hapus item dari cart
    public function destroy(CartItem $cartItem)
    {
        $this->authorize('delete', $cartItem);
        $cartItem->delete();

        return response()->json(null, 204);
    }
}
