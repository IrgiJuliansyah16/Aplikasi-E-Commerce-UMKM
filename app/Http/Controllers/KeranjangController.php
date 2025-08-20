<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori; // Add this import statement
use App\Models\User;

class KeranjangController extends Controller
{
    /**
     * Display the shopping cart.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Retrieve the cart items from the session
        $keranjang = session()->get('keranjang', []);
        
        // Retrieve product details from the database
        $produk = Produk::whereIn('id', array_keys($keranjang))->get();

        // Group cart items by toko_id
        $cartByToko = [];
        $storeNames = [];

        foreach ($keranjang as $productId => $item) {
            $produkItem = $produk->firstWhere('id', $productId);
            if ($produkItem) {
                $tokoId = $produkItem->user_id; // Assuming user_id is toko_id
                if (!isset($cartByToko[$tokoId])) {
                    $cartByToko[$tokoId] = [];
                    $store = User::find($tokoId);
                    $storeNames[$tokoId] = $store ? $store->nama_usaha : 'Nama Usaha Tidak Diketahui';
                }
                $cartByToko[$tokoId][$productId] = $item;
            }
        }

        // Retrieve categories from the database
        $kategori = Kategori::all();

        return view('contents.customer.keranjang', [
            'title' => 'Keranjang Belanja',
            'cartByToko' => $cartByToko,
            'storeNames' => $storeNames,
            'kategori' => $kategori, // Pass the categories to the view
        ]);
    }

    /**
     * Add a product to the cart and redirect to pembayaran page.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function beliSekarang(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $keranjang = session()->get('keranjang', []);
    
        if (isset($keranjang[$id])) {
            $keranjang[$id]['quantity']++;
        } else {
            $keranjang[$id] = [
                'name' => $produk->nama_produk,
                'quantity' => 1,
                'price' => $produk->harga_jual,
                'gambar' => $produk->gambar,
            ];
        }
    
        session()->put('keranjang', $keranjang);
    
        return redirect()->route('pembayaran.index');
    }

    /**
     * Add a product to the shopping cart.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function tambah(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $keranjang = session()->get('keranjang', []);
    
        if (isset($keranjang[$id])) {
            $keranjang[$id]['quantity']++;
        } else {
            $keranjang[$id] = [
                'name' => $produk->nama_produk,
                'quantity' => 1,
                'price' => $produk->harga_jual,
                'gambar' => $produk->gambar, // Ensure this is the correct field for the image
            ];
        }
    
        session()->put('keranjang', $keranjang);
    
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }
    
    public function hapus($id)
    {
        // Check if the cart session exists
        if (session()->has('keranjang')) {
            $keranjang = session('keranjang');
            
            // Remove the item with the given ID
            if (isset($keranjang[$id])) {
                unset($keranjang[$id]);
                session()->put('keranjang', $keranjang);
            }
        }
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
    

    /**
     * Update the quantity of a product in the shopping cart.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        $id = $request->input('id');
        $quantity = $request->input('quantity');

        if (isset($keranjang[$id])) {
            $keranjang[$id]['quantity'] = $quantity;
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('customer.keranjang')->with('success', 'Keranjang berhasil diperbarui.');
    }
}
