<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UmkmProduct;
use App\Models\User;

class UmkmController extends Controller
{
    public function index()
    {
        $products = UmkmProduct::with('user')->where('status', 'approved')->latest()->paginate(12);
        $myProducts = UmkmProduct::where('user_id', Auth::id())->latest()->get();
        $users = User::where('is_approved', true)->orderBy('name')->get();

        return view('umkm.index', compact('products', 'myProducts', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_name' => 'required|string|max:100',
            'product_name' => 'required|string|max:150',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'whatsapp_number' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:3072',
        ], [
            'user_id.exists' => 'Warga pemilik toko yang dipilih tidak valid. Silakan pilih dari daftar pencarian.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/umkm'), $fileName);
            $imagePath = 'uploads/umkm/' . $fileName;
        }

        $product = UmkmProduct::create([
            'user_id' => $request->user_id,
            'store_name' => $request->store_name,
            'product_name' => $request->product_name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'whatsapp_number' => $request->whatsapp_number,
            'location' => $request->location,
            'image' => $imagePath,
            'status' => 'approved',
        ]);

        \App\Models\ActivityLog::log('add_product', "Mendaftarkan produk UMKM: {$request->product_name} di Toko {$request->store_name}");

        return redirect()->back()->with('success', 'Produk UMKM berhasil dipublikasikan di etalase warga!');
    }

    public function destroy($id)
    {
        $product = UmkmProduct::findOrFail($id);
        if ($product->user_id === Auth::id() || in_array(Auth::user()->role, ['superadmin', 'rt'])) {
            $productName = $product->product_name;
            $product->delete();

            \App\Models\ActivityLog::log('delete_product', "Menghapus produk UMKM: {$productName}");

            return redirect()->back()->with('success', 'Produk UMKM berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Akses ditolak.');
    }
}
