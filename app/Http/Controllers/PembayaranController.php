<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\Pembayaran;
use App\Models\Notification;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification as MidtransNotification;

class PembayaranController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index(Request $request)
    {
        $productIds = $request->query('product_ids', []);
        $tokoId = $request->query('toko_id');
        $filteredCart = [];
        $produk = collect();

        if (!empty($productIds)) {
            // Filter cart by selected product IDs
            $keranjang = session()->get('keranjang', []);
            $produkList = Produk::whereIn('id', array_keys($keranjang))->get();
            foreach ($keranjang as $productIdInCart => $item) {
                if (in_array($productIdInCart, $productIds)) {
                    $filteredCart[$productIdInCart] = $item;
                }
            }
            $produkIds = array_keys($filteredCart);
            $produk = Produk::whereIn('id', $produkIds)->get();
        } elseif ($tokoId) {
            $keranjang = session()->get('keranjang', []);
            $produkList = Produk::whereIn('id', array_keys($keranjang))->get();
            foreach ($keranjang as $productIdInCart => $item) {
                $produkItem = $produkList->firstWhere('id', $productIdInCart);
                if ($produkItem && $produkItem->user_id == $tokoId) {
                    $filteredCart[$productIdInCart] = $item;
                }
            }
            $produkIds = array_keys($filteredCart);
            $produk = Produk::whereIn('id', $produkIds)->get();
        } else {
            $keranjang = session()->get('keranjang', []);
            $filteredCart = $keranjang;
            $produkIds = array_keys($filteredCart);
            $produk = Produk::whereIn('id', $produkIds)->get();
        }

        $kategori = Kategori::all(); // Get all categories

        // Check if any product in filtered cart is out of stock
        $outOfStock = false;
        foreach ($produk as $item) {
            $quantity = $filteredCart[$item->id]['quantity'] ?? 0;
            if ($item->stock <= 0 || $item->stock < $quantity) {
                $outOfStock = true;
                break;
            }
        }

        return view('contents.customer.pembayaran', [
            'title' => 'Pembayaran',
            'keranjang' => $filteredCart,
            'produk' => $produk,
            'kategori' => $kategori, // Include categories
            'outOfStock' => $outOfStock,
        ]);
    }

    /**
     * Generate snap token from selected products for AJAX request
     */
    public function generateSnapToken(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        if (empty($productIds)) {
            return response()->json(['error' => 'No products selected'], 400);
        }

        $keranjang = session()->get('keranjang', []);
        $filteredCart = [];

        foreach ($productIds as $productId) {
            if (isset($keranjang[$productId])) {
                $filteredCart[$productId] = $keranjang[$productId];
            } else {
                // For direct purchase product not in cart, add with quantity 1 and price from DB
                $produk = Produk::find($productId);
                if ($produk) {
                    $filteredCart[$productId] = ['quantity' => 1, 'price' => $produk->harga_jual];
                } else {
                    // If product not found, skip or handle error
                    continue;
                }
            }
        }

        // Check stock for all products before creating payment
        foreach ($filteredCart as $productId => $productData) {
            $produk = Produk::find($productId);
            if (!$produk || $produk->stock < $productData['quantity']) {
                return response()->json(['error' => 'Stok produk ' . ($produk ? $produk->nama_produk : '') . ' tidak cukup.'], 400);
            }
        }

        // Concatenate product names and calculate gross amount
        $productNames = [];
        $grossAmount = 0;
        foreach ($filteredCart as $productId => $productData) {
            $produk = Produk::find($productId);
            if ($produk) {
                $productNames[] = $produk->nama_produk;
                $grossAmount += $productData['quantity'] * $produk->harga_jual;
            }
        }
        $namaProdukConcatenated = implode(', ', $productNames);

        // Prepare Midtrans transaction parameters
        $transactionDetails = [
            'order_id' => 'ORDER-' . uniqid(),
            'gross_amount' => $grossAmount,
        ];

        $itemDetails = [];
        foreach ($filteredCart as $productId => $productData) {
            $produk = Produk::find($productId);
            if ($produk) {
                $itemDetails[] = [
                    'id' => $produk->id,
                    'price' => $produk->harga_jual,
                    'quantity' => $productData['quantity'],
                    'name' => $produk->nama_produk,
                ];
            }
        }

        $customerDetails = [
            'first_name' => auth()->check() ? auth()->user()->name : 'Guest',
            'email' => auth()->check() ? auth()->user()->email : '',
            'phone' => '',
            'billing_address' => [
                'address' => '',
            ],
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'enabled_payments' => ['credit_card', 'bank_transfer', 'gopay', 'shopeepay', 'bca_klikpay', 'bca_klikbca', 'bri_epay', 'echannel', 'permata', 'indomaret', 'alfamart'],
            'vtweb' => [],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage()], 500);
        }

        // Save payment data to pembayaran table with Midtrans order id and snap token
        $userId = auth()->check() ? auth()->id() : null;

        $pesanUntukPenjual = $request->input('pesan_untuk_penjual', '');
        $alamat = $request->input('alamat', '');
        $jasaEkspedisi = $request->input('jasa_ekspedisi', '');

        $pembayaran = Pembayaran::create([
            'user_id' => $userId,
            'payment_method' => 'midtrans_snap',
            'buyer_name' => auth()->check() ? auth()->user()->name : 'Guest',
            'nama_produk' => $namaProdukConcatenated,
            'alamat' => $alamat,
            'jasa_ekspedisi' => $jasaEkspedisi,
            'pesan_untuk_penjual' => $pesanUntukPenjual,
            'midtrans_order_id' => $transactionDetails['order_id'],
            'snap_token' => $snapToken,
            'status' => 'pending',
        ]);

        // Create penjualan records for each product and reduce stock
        foreach ($filteredCart as $productId => $productData) {
            $produk = Produk::find($productId);
            if ($produk) {
                // Reduce stock
                $produk->stock = max(0, $produk->stock - $productData['quantity']);
                $produk->save();

                Penjualan::create([
                    'user_id' => $userId,
                    'produk_id' => $produk->id,
                    'jumlah' => $productData['quantity'],
                    'harga_satuan' => $produk->harga_jual,
                    'total' => $productData['quantity'] * $produk->harga_jual,
                    'payment_method' => 'midtrans_snap',
                    'buyer_name' => auth()->check() ? auth()->user()->name : 'Guest',
                    'nama_produk' => $produk->nama_produk,
                    'alamat' => $alamat,
                    'jasa_ekspedisi' => $jasaEkspedisi,
                    'pesan_untuk_penjual' => $pesanUntukPenjual,
                    'pembayaran_id' => $pembayaran->id,
                    'status' => 'pending',
                ]);
            }
        }

        return response()->json(['snap_token' => $snapToken]);
    }

    public function showPaymentSuccess()
    {
        $userId = auth()->id();
        $pembayaran = Pembayaran::where('user_id', $userId)->latest()->first();

        // Clear the cart after successful payment
        session()->forget('keranjang');

        // Fetch purchased products and quantities from penjualans related to this pembayaran
        $penjualans = $pembayaran ? $pembayaran->penjualans()->with('produk')->get() : collect();

        // Prepare keranjang-like array for the view
        $keranjang = [];
        foreach ($penjualans as $penjualan) {
            if ($penjualan->produk) {
                $keranjang[$penjualan->produk->id] = [
                    'quantity' => $penjualan->jumlah,
                    'price' => $penjualan->harga_satuan,
                    'produk' => $penjualan->produk,
                ];
            }
        }

        $kategori = \App\Models\Kategori::all();

        return view('contents.customer.success', [
            'title' => 'Pembayaran Berhasil',
            'keranjang' => $keranjang,
            'kategori' => $kategori,
            'paymentMethod' => $pembayaran ? $pembayaran->payment_method : '',
            'buyerAccount' => $pembayaran ? $pembayaran->buyer_account : '',
            'jasaEkspedisi' => $pembayaran ? $pembayaran->jasa_ekspedisi : '',
            'alamat' => $pembayaran ? $pembayaran->alamat : '',
            'pesanUntukPenjual' => $pembayaran ? $pembayaran->pesan_untuk_penjual : '',
        ]);
    }
}
