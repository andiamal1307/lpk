<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Module;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Tambah modul ke keranjang */
    public function add(Request $request, Module $module)
    {
        if (! auth()->check()) {
            return response()->json([
                'status'   => 'unauthenticated',
                'redirect' => route('login'),
            ], 401);
        }

        $user = auth()->user();

        // Cek sudah pernah dibeli
        $exists = CartItem::where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => 'already',
                'message' => 'Modul sudah ada di daftar beli kamu.',
            ]);
        }

        CartItem::create([
            'user_id'   => $user->id,
            'module_id' => $module->id,
            'price'     => $module->price,
        ]);

        $count = CartItem::where('user_id', $user->id)->count();

        return response()->json([
            'status'  => 'success',
            'message' => 'Modul berhasil ditambahkan ke daftar beli!',
            'count'   => $count,
        ]);
    }

    /** Hapus modul dari keranjang */
    public function remove(CartItem $cartItem)
    {
        abort_if($cartItem->user_id !== auth()->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Modul dihapus dari daftar beli.');
    }
}
