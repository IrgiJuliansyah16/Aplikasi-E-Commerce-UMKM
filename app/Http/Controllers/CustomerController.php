<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\Penjualan;
use App\Models\Pembayaran;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $reqsearch = $request->get('search');
        $produkdb = Produk::with('user', 'kategori');

        // Get all stores with role 'seller' and eager load kategori relation
        $stores = User::with('kategori')->where('role', 'seller')->get();

        // Fetch approved reviews
        $approvedReviews = Review::where('status', 'approved')->latest()->take(10)->get();

        $data = [
            'title' => 'Customer Home',
            'kategori' => Kategori::all(),
            'produk' => $produkdb->latest()->paginate(8),
            'stores' => $stores,
            'approvedReviews' => $approvedReviews,
        ];

        return view('contents.customer.home', $data);
    }

    public function kategori(Request $request, $id)
    {
        $category = Kategori::findOrFail($id);

        $searchStore = $request->get('search_store');
        $searchProduct = $request->get('search_product');

        // Get stores (users) that have products in this category, filtered by store name if search_store provided
        $storesQuery = User::whereHas('produk', function ($query) use ($id) {
            $query->where('id_kategori', $id);
        });

        if ($searchStore) {
            $storesQuery->where('name', 'like', '%' . $searchStore . '%');
        }

        $stores = $storesQuery->get();

        // For each store, get their products in this category, filtered by product name if search_product provided
        $storesWithProducts = $stores->map(function ($store) use ($id, $searchProduct) {
            $produkQuery = $store->produk()->where('id_kategori', $id);
            if ($searchProduct) {
                $produkQuery->where('nama_produk', 'like', '%' . $searchProduct . '%');
            }
            $store->produk_in_category = $produkQuery->get();
            return $store;
        });

        // Filter out stores with no products after filtering
        $storesWithProducts = $storesWithProducts->filter(function ($store) {
            return $store->produk_in_category->isNotEmpty();
        })->values();

        $data = [
            'title' => $category->nama_kategori,
            'kategori' => Kategori::all(),
            'storesWithProducts' => $storesWithProducts,
            'searchStore' => $searchStore,
            'searchProduct' => $searchProduct,
        ];

        return view('contents.customer.kategori', $data);
    }

    public function search(Request $request)
    {
        $reqsearch = $request->get('keyword');
        $produkdb = Produk::with('user', 'kategori')
            ->when($reqsearch, function ($query, $reqsearch) {
                $search = '%' . $reqsearch . '%';
                return $query->whereHas('kategori', function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', $search);
                })->orWhere('nama_produk', 'like', $search);
            });

        $data = [
            'title' => 'Search Results: ' . $reqsearch,
            'kategori' => Kategori::all(),
            'produk' => $produkdb->latest()->paginate(8),
        ];

        return view('contents.customer.search', $data);
    }

    public function produk(Request $request, $id)
    {
        $produk = Produk::with('user', 'kategori')->findOrFail($id);
        $category = $produk->kategori;

        $data = [
            'title' => $produk->nama_produk,
            'kategori' => Kategori::all(),
            'produk' => $produk,
            'edit' => $produk,
        ];

        return view('contents.customer.produk', $data);
    }

    public function profil(Request $request)
    {
        $kategori = Kategori::all();
        $data = [
            'title' => 'Profil Akun',
            'edit' => User::findOrFail(auth()->user()->id),
            'request' => $request,
            'kategori' => $kategori,
        ];
        return view('contents.customer.profil', $data);
    }

    public function update_profil(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "name" => "required",
            "email" => "required|email",
            "phone" => "nullable",
            "address" => "nullable",
            "password" => "nullable|min:6|confirmed",
        ]);

        if ($validator->passes()) {
            $user = User::findOrFail(auth()->user()->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;

            if ($request->password) {
                $user->password = bcrypt($request->password);
            }

            $user->save();

            return redirect()->back()->with('success', 'Profile updated successfully.');
        }

        return redirect()->back()->withErrors($validator)->withInput();
    }

    public function keranjang(Request $request)
    {
        $cart = session()->get('cart', []);

        // Group cart items by toko_id
        $cartByToko = collect($cart)->groupBy('toko_id');

        // Fetch store names for each toko_id
        $storeNames = [];
        foreach ($cartByToko->keys() as $tokoId) {
            $store = User::find($tokoId);
            $storeNames[$tokoId] = $store ? $store->nama_usaha : 'Nama Usaha Tidak Diketahui';
        }

        $data = [
            'title' => 'Keranjang Belanja',
            'cartByToko' => $cartByToko,
            'storeNames' => $storeNames,
        ];

        return view('contents.customer.keranjang', $data);
    }

    public function addToCart($id)
    {
        $produk = Produk::findOrFail($id);

        // Check if product stock is available
        if ($produk->stock <= 0) {
            return redirect()->back()->with('failed', 'Produk ' . $produk->nama_produk . ' sedang habis dan tidak bisa dipesan.');
        }

        $cart = session()->get('cart', []);
        $cart[$id] = $produk;
        session()->put('cart', $cart);

        return redirect()->route('customer.keranjang')->with('success', 'Product added to cart');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('customer.keranjang')->with('success', 'Product removed from cart');
    }

    public function salesReport(Request $request)
    {
        $user = Auth::user();

        // Ambil data pembayaran hanya untuk user yang sedang login
        $pembayarans = Pembayaran::where('user_id', $user->id)->latest()->paginate(10);

        $kategori = Kategori::all(); // Ambil semua kategori jika diperlukan di tampilan

        return view('contents.customer.sales_report', [
            'title' => 'Payment History',
            'pembayarans' => $pembayarans,
            'kategori' => $kategori,
        ]);
    }
    public function exportSalesReport()
    {
        $user = Auth::user();

        // Ambil semua pembayaran milik user yang sedang login, beserta penjualan dan produk terkait
        $pembayarans = Pembayaran::with(['penjualans.produk.kategori'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Load view PDF dan kirim data
        $pdf = Pdf::loadView('contents.customer.pdf_sales_report', [
            'pembayarans' => $pembayarans,
            'user' => $user,
        ]);

        // Download file PDF
        return $pdf->download('laporan_pembayaran_' . $user->name . '.pdf');
    }
    // New method to show rating review menu
    public function ratingReview(Request $request)
    {
        $user = Auth::user();

        // Ambil semua pembayaran beserta penjualannya dan produk terkait hanya untuk user yang sedang login
        $pembayarans = Pembayaran::with('penjualans.produk')->where('user_id', $user->id)->latest()->paginate(10);

        // Ambil review user dan index berdasarkan pembayaran_id dan produk_id (gabungan key)
        $userReviews = Review::where('user_id', $user->id)->get()->keyBy(function ($item) {
            return $item->pembayaran_id . '_' . $item->produk_id;
        });

        $kategori = Kategori::all();

        return view('contents.customer.rating_review', [
            'title' => 'Rating & Review',
            'pembayarans' => $pembayarans,
            'userReviews' => $userReviews,
            'kategori' => $kategori,
        ]);
    }


    // New method to handle review submission
    public function submitRatingReview(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'pembayaran_id' => 'required|exists:pembayarans,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        // Check if review exists for this user, product, and pembayaran
        $review = Review::where('user_id', $user->id)
            ->where('produk_id', $request->produk_id)
            ->where('pembayaran_id', $request->pembayaran_id)
            ->first();

        if ($review) {
            // Update existing review
            $review->rating = $request->rating;
            $review->review_text = $request->review_text;
            $review->status = 'pending'; // Pending approval
            $review->save();
        } else {
            // Create new review
            Review::create([
                'user_id' => $user->id,
                'produk_id' => $request->produk_id,
                'pembayaran_id' => $request->pembayaran_id,
                'rating' => $request->rating,
                'review_text' => $request->review_text,
                'status' => 'pending', // Pending approval
            ]);
        }

        return redirect()->route('customer.rating_review')->with('success', 'Review submitted successfully and pending approval.');
    }

    public function toko($id)
    {
        $store = User::findOrFail($id);

        // Calculate average rating and total review count for the store's products
        $productIds = $store->produk()->pluck('id');
        $reviews = \App\Models\Review::whereIn('produk_id', $productIds)->where('status', 1);

        $averageRating = $reviews->avg('rating');
        $reviewCount = $reviews->count();

        // Calculate average review count per product (like Shopee)
        $productCount = $productIds->count();
        $averageReviewCount = $productCount > 0 ? round($reviewCount / $productCount) : 0;

        // Get follower count
        $followerCount = $store->followers()->count();

        // Check if current user follows this store
        $user = auth()->user();
        $isFollowing = false;
        if ($user) {
            $isFollowing = $user->following()->where('store_id', $store->id)->exists();
        }

        // Debug: Log review count and average review count
        \Log::info("Store ID: {$store->id}, Review Count: {$reviewCount}, Average Review Count: {$averageReviewCount}");

        return view('contents.customer.toko', [
            'title' => $store->nama_usaha ?? 'Toko',
            'store' => $store,
            'kategori' => Kategori::all(),
            'averageRating' => $averageRating,
            'reviewCount' => $averageReviewCount,
            'followerCount' => $followerCount,
            'isFollowing' => $isFollowing,
        ]);
    }

    public function follow(Request $request, $storeId)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if ($user->id == $storeId) {
            return response()->json(['message' => 'Cannot follow your own store'], 400);
        }

        $store = User::findOrFail($storeId);

        // Attach follower if not already following
        if (!$user->following()->where('store_id', $storeId)->exists()) {
            $user->following()->attach($storeId);

            // Create notification for the store owner
            \App\Models\Notification::create(attributes: [
                'seller_id' => $store->id,
                'message' => $user->name . ' started following your store',
                'is_read' => false,
            ]);
        }

        $followerCount = $store->followers()->count();

        return response()->json(['message' => 'Followed successfully', 'followerCount' => $followerCount]);
    }

    public function unfollow(Request $request, $storeId)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $store = User::findOrFail($storeId);

        // Detach follower if following
        if ($user->following()->where('store_id', $storeId)->exists()) {
            $user->following()->detach($storeId);
        }

        $followerCount = $store->followers()->count();

        return response()->json(['message' => 'Unfollowed successfully', 'followerCount' => $followerCount]);
    }

    public function produkByStore($id)
    {
        $store = User::findOrFail($id);
        $products = $store->produk()->paginate(12);

        return view('contents.customer.produk_by_store', [
            'title' => 'Produk dari ' . ($store->nama_usaha ?? 'Toko'),
            'store' => $store,
            'products' => $products,
            'kategori' => Kategori::all(),
        ]);
    }
    public function orderHistory()
    {
        $user = Auth::user();

        // Ambil data penjualan berdasarkan user_id dari tabel pembayaran
        $orders = Penjualan::with(['produk', 'pembayaran'])
            ->whereHas('pembayaran', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return view('contents.customer.order_history', [
            'title' => 'Order History',
            'orders' => $orders,
            'kategori' => Kategori::all(),
        ]);
    }

    public function markOrderReceived($id)
    {
        $user = Auth::user();

        $order = Penjualan::with('produk', 'pembayaran')
            ->where('id', $id)
            ->whereHas('pembayaran', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        if ($order->status !== 'sudah dikirim') {
            return redirect()->back()->with('failed', 'Order status tidak valid untuk konfirmasi penerimaan.');
        }

        $order->status = 'sudah diterima';
        $order->save();

        // Create notification for seller
        \App\Models\Notification::create([
            'seller_id' => $order->produk->user_id,
            'message' => 'Produk "' . $order->produk->nama_produk . '" telah diterima oleh pembeli.',
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Pesanan telah dikonfirmasi diterima.');
    }


}
