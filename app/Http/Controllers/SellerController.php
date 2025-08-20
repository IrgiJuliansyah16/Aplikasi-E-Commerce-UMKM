<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\Penjualan;
use App\Exports\SalesReportExport;
use PDF;
use App\Models\Notification;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensure only authenticated users can access these routes
    }

    public function index()
    {
        $sellerId = auth()->user()->id;

        $totalProducts = Produk::where('user_id', $sellerId)->count();

        $totalSold = Penjualan::whereHas('produk', function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        })->sum('jumlah');

        $notifications = Notification::where('seller_id', $sellerId)
            ->whereNull('admin_id')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $averageRating = \App\Models\Review::whereIn('produk_id', function ($query) use ($sellerId) {
            $query->select('id')->from('produk')->where('user_id', $sellerId);
        })->avg('rating');

        $reviewCount = \App\Models\Review::whereIn('produk_id', function ($query) use ($sellerId) {
            $query->select('id')->from('produk')->where('user_id', $sellerId);
        })->count();

        return view('contents.seller.home', [
            'title' => 'Dashboard Seller',
            'totalProducts' => $totalProducts,
            'totalSold' => $totalSold,
            'notifications' => $notifications,
            'averageRating' => $averageRating,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function toko()
    {
        $sellerId = auth()->user()->id;
        $store = \App\Models\User::with('kategori')->findOrFail($sellerId);

        $followerCount = \DB::table('store_followers')->where('store_id', $sellerId)->count();

        $productCount = Produk::where('user_id', $sellerId)->count();

        $averageRating = \App\Models\Review::whereIn('produk_id', function ($query) use ($sellerId) {
            $query->select('id')->from('produk')->where('user_id', $sellerId);
        })->avg('rating');

        $reviewCount = \App\Models\Review::whereIn('produk_id', function ($query) use ($sellerId) {
            $query->select('id')->from('produk')->where('user_id', $sellerId);
        })->count();

        return view('contents.seller.toko', [
            'store' => $store,
            'followerCount' => $followerCount,
            'productCount' => $productCount,
            'averageRating' => $averageRating,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function notifications()
    {
        $notifications = Notification::where('seller_id', auth()->user()->id)
            ->whereNull('admin_id')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('contents.seller.notifications', compact('notifications'));
    }

    public function getNotifications()
    {
        return Notification::where('seller_id', auth()->user()->id)
            ->whereNull('admin_id')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Produk
    public function produk(Request $request)
    {
        $reqsearch = $request->get('search');
        $produkdb = Produk::with('user', 'kategori')
            ->where('user_id', auth()->user()->id)
            ->when($reqsearch, function ($query, $reqsearch) {
                $search = '%' . $reqsearch . '%';
                return $query->whereHas('kategori', function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', $search);
                })->orWhere('nama_produk', 'like', $search);
            });

        // Add average rating and review count for each product
        $produkdb = $produkdb->withCount([
            'reviews as average_rating' => function ($query) {
                $query->select(DB::raw('coalesce(avg(rating),0)'));
            },
            'reviews as review_count'
        ]);

        $data = [
            'title' => 'Data Produk',
            'kategori' => Kategori::all(),
            'produk' => $produkdb->latest()->paginate(5),
            'request' => $request
        ];
        return view('contents.seller.produk', $data);
    }

    public function edit_produk(Request $request)
    {
        $produk = Produk::where('id', $request->get('id'))
            ->where('user_id', auth()->user()->id)
            ->firstOrFail();

        $data = [
            'edit' => $produk,
            'kategori' => Kategori::all(),
        ];
        return view('components.seller.produk.edit', $data);
    }

    public function createProduk(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "id_kategori" => "required",
            "gambar" => "required",
            "nama_produk" => "required",
            "deskripsi" => "required",
            "harga_jual" => "required",
        ]);

        if ($validator->passes()) {
            $image = $request->file('gambar');
            $input['imagename'] = 'produk_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path() . '/fotoproduk', $input['imagename']);

            Produk::insert([
                'id_kategori' => $request->get("id_kategori"),
                'user_id' => auth()->user()->id,
                'gambar' => $input['imagename'],
                'nama_produk' => $request->get("nama_produk"),
                'deskripsi' => $request->get("deskripsi"),
                'harga_jual' => $request->get("harga_jual"),
                'created_at' => now(),
            ]);
            return redirect()->back()->with("success", "Berhasil Insert Data!");
        } else {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Insert Data!");
        }
    }

    public function update_produk(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "id" => "required",
            "id_kategori" => "required",
            "nama_produk" => "required",
            "deskripsi" => "required",
            "harga_jual" => "required",
            "stock" => "required|integer|min:0",
        ]);

        if ($validator->passes()) {
            $produkdb = Produk::where('id', $request->get('id'))
                ->where('user_id', auth()->user()->id)
                ->firstOrFail();

            $gambar = $produkdb->gambar;

            if ($request->file('gambar')) {
                $validator = \Validator::make($request->all(), [
                    "gambar" => "required|image|max:1024",
                ]);
                if ($validator->passes()) {
                    $image = $request->file('gambar');
                    $input['imagename'] = 'produk_' . time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path() . '/fotoproduk', $input['imagename']);
                    $gambar = $input['imagename'];
                } else {
                    return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
                }
            }

            $produkdb->update([
                'id_kategori' => $request->get("id_kategori"),
                'gambar' => $gambar,
                'nama_produk' => $request->get("nama_produk"),
                'deskripsi' => $request->get("deskripsi"),
                'harga_jual' => $request->get("harga_jual"),
                'stock' => $request->get("stock"),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with("success", "Berhasil Update Data Produk " . $request->get("nama_produk") . '!');
        } else {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
        }
    }

    public function deleteProduk(Request $request, $id)
    {
        $produk = Produk::where('id', $id)
            ->where('user_id', auth()->user()->id)
            ->firstOrFail();

        $produk->delete();
        return redirect()->back()->with("success", "Berhasil Delete Data Produk!");
    }

    // Kategori
    public function kategori(Request $request)
    {
        $edit = $request->get('id') ? Kategori::findOrFail($request->get('id')) : '';
        $data = [
            'title' => 'Data Kategori',
            'kategori' => Kategori::paginate(5),
            'edit' => $edit,
            'request' => $request
        ];
        return view('contents.seller.kategori', $data);
    }

    public function create_kategori(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "nama_kategori" => "required",
        ]);
        if ($validator->passes()) {
            Kategori::insert([
                'nama_kategori' => $request->get("nama_kategori"),
                'created_at' => now(),
            ]);
            return redirect()->back()->with("success", "Berhasil Insert Data!");
        } else {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Insert Data!");
        }
    }

    public function update_kategori(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "id" => "required",
            "nama_kategori" => "required",
        ]);
        if ($validator->passes()) {
            Kategori::findOrFail($request->get('id'))->update([
                'nama_kategori' => $request->get("nama_kategori"),
                'updated_at' => now(),
            ]);
            return redirect()->back()->with("success", "Berhasil Update Data!");
        } else {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
        }
    }

    public function delete_kategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->back()->with("success", "Berhasil Delete Data!");
    }

    // Profil
    public function profil(Request $request)
    {
        $data = [
            'title' => 'Profil Akun',
            'edit' => User::findOrFail(auth()->user()->id),
            'request' => $request
        ];
        return view('contents.seller.profil', $data);
    }

    public function update_profil(Request $request)
    {
        // Validation rules
        $rules = [
            "name" => "required",
            "email" => "required",
            "role" => "required|in:user,seller", // Tambahkan validasi role
            "nama_usaha" => "nullable|required_if:role,seller",
            "kategori_usaha" => "nullable|required_if:role,seller",
            "izin_usaha" => "nullable|required_if:role,seller",
            "no_hp" => "nullable|required_if:role,seller",
            "address" => "nullable|string",
            "profile_image" => "nullable|image|max:2048",
            "password" => "nullable|min:6",
            "password_confirmation" => "nullable|min:6",
        ];

        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
        }

        // If password is filled, confirm password_confirmation is filled and matches
        if ($request->filled('password')) {
            if (!$request->filled('password_confirmation')) {
                return redirect()->back()->with("failed", "Konfirmasi Password harus diisi jika ingin mengganti password!");
            }
            if ($request->get("password") !== $request->get("password_confirmation")) {
                return redirect()->back()->with("failed", "Confirm Password Tidak Sama!");
            }
        }

        $user = User::findOrFail(auth()->user()->id);
        $data = [
            'name' => $request->get("name"),
            'email' => $request->get("email"),
            'phone' => $request->get("phone"),
            'role' => $request->get("role"),
            'updated_at' => now(),
        ];

        // Jika user adalah seller, tambahkan informasi usaha
        if ($request->get("role") === 'seller') {
            $data['nama_usaha'] = $request->get("nama_usaha");
            $data['kategori_usaha'] = $request->get("kategori_usaha");
            $data['izin_usaha'] = $request->get("izin_usaha");
            $data['no_hp'] = $request->get("no_hp");
            $data['address'] = $request->get("address");
        }

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = 'profile_' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/profile_images', $imageName);
            $data['profile_image'] = $imageName;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->get("password"));
        }

        $user->update($data);
        return redirect()->back()->with("success", "Berhasil Update Data!");
    }

    // Sales Report
    public function salesReport(Request $request)
    {
        $sellerId = auth()->user()->id;
        // Ambil data penjualan dengan relasi produk milik user yang sedang login dan eager load pembayaran
        $penjualans = Penjualan::whereHas('produk', function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        })->with(['produk', 'pembayaran'])->latest()->paginate(10); // Pagination for better readability

        $kategori = Kategori::all(); // Ambil semua kategori jika diperlukan di tampilan

        return view('contents.seller.sales_report', [
            'title' => 'Laporan Penjualan',
            'penjualans' => $penjualans,
            'kategori' => $kategori,
        ]);
    }

    // Order management for seller
    public function orders(Request $request)
    {
        $sellerId = auth()->user()->id;

        $statusFilter = $request->get('status');

        $query = Penjualan::whereHas('produk', function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        });

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->with(['produk', 'user'])->latest()->paginate(10);

        // Pass buyer name from pembayaran if buyer_name is empty
        $orders = $query->with(['produk', 'user', 'pembayaran'])->orderBy('created_at', 'asc')->paginate(10);

        foreach ($orders as $order) {
            if (empty($order->buyer_name) && $order->pembayaran && !empty($order->pembayaran->buyer_name)) {
                $order->buyer_name = $order->pembayaran->buyer_name;
            } elseif (empty($order->buyer_name) && $order->user) {
                $order->buyer_name = $order->user->name;
            }
        }

        return view('contents.seller.order_management', [
            'title' => 'Manage Orders',
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:belum dikirim,sedang dikemas,sudah dikirim',
        ]);

        $sellerId = auth()->user()->id;

        $order = Penjualan::where('id', $id)
            ->whereHas('produk', function ($query) use ($sellerId) {
                $query->where('user_id', $sellerId);
            })->firstOrFail();

        $order->status = $request->get('status');
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
    public function showOrderDetail($id)
    {
        $sellerId = auth()->id();

        $order = Penjualan::with(['produk', 'user', 'pembayaran'])
            ->where('id', $id)
            ->whereHas('produk', function ($query) use ($sellerId) {
                $query->where('user_id', $sellerId);
            })
            ->firstOrFail();

        return view('contents.seller.order_detail', [
            'title' => 'Detail Pesanan',
            'order' => $order,
        ]);
    }

    public function exportSalesReport()
    {
        $sellerId = auth()->user()->id;
        // Fetch the sales data filtered by the logged-in seller
        $penjualans = Penjualan::whereHas('produk', function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        })->with(['produk', 'produk.kategori'])->get();

        // Load the view and pass the data
        $pdf = PDF::loadView('contents.seller.pdf_sales_report', compact('penjualans'));

        // Download the PDF file
        return $pdf->download('laporan_penjualan.pdf');
    }

    public function ratingReview(Request $request)
    {
        $sellerId = auth()->user()->id;

        // Get reviews for seller's products by buyers with pagination
        $productIds = \App\Models\Produk::where('user_id', $sellerId)->pluck('id');
        $reviews = \App\Models\Review::with(['produk', 'user'])
            ->whereIn('produk_id', $productIds)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $kategori = Kategori::all();

        return view('contents.seller.rating_review', [
            'title' => 'Rating & Review',
            'reviews' => $reviews,
            'kategori' => $kategori,
        ]);
    }
    public function markSingleRead(Request $request)
    {
        $notification = Notification::find($request->id);
        if ($notification && !$notification->is_read) {
            $notification->is_read = true;
            $notification->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

}