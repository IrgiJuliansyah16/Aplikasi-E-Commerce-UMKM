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

use App\Models\Review;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensure only authenticated users can access these routes
    }

    // Fetch unread notifications for admin
    public function notifications()
    {
        $adminId = auth()->user()->id;
        $notifications = \App\Models\Notification::where('admin_id', $adminId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('contents.admin.notifications', [
            'title' => 'Notifikasi Admin',
            'notifications' => $notifications,
        ]);
    }

    // Show form for admin to reset a user's password
    public function showResetPasswordForm($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('contents.admin.reset_user_password', [
            'title' => 'Reset Password User',
            'user' => $user,
        ]);
    }

    // Handle password reset by admin
    public function resetUserPassword(\Illuminate\Http\Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Use the provided password
        $newPassword = $request->password;
        $user->password = bcrypt($newPassword);
        $user->save();

        try {
            // Send email notification
            \Mail::to($user->email)->send(new \App\Mail\PasswordResetByAdmin($user, $newPassword));
            
            return redirect()->route('admin.users', ['role' => $user->role])
                ->with('success', 'Password user berhasil direset. Email notifikasi telah dikirim.');
        } catch (\Exception $e) {
            \Log::error('Password reset email failed: ' . $e->getMessage());
            return redirect()->route('admin.users', ['role' => $user->role])
                ->with('warning', 'Password berhasil direset, tetapi email notifikasi gagal dikirim. Error: ' . $e->getMessage());
        }
    }

    /**
     * Generate a secure random password
     *
     * @return string
     */
    private function generateSecurePassword()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $password = '';
        $max = strlen($characters) - 1;
        
        for ($i = 0; $i < 12; $i++) {
            $password .= $characters[random_int(0, $max)];
        }
        
        return $password;
    }

    // Mark a notification as read
    public function markNotificationRead($id)
    {
        $notification = \App\Models\Notification::where('admin_id', auth()->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $notification->is_read = true;
        $notification->save();

        return redirect()->back()->with('success', 'Notifikasi telah dibaca.');
    }

    // Add the missing readNotification method for route admin.notifications.read
    public function readNotification($id)
    {
        return $this->markNotificationRead($id);
    }

    public function profil()
    {
        $user = auth()->user();
        return view('contents.admin.profil', [
            'title' => 'Profil Admin',
            'edit' => $user,
        ]);
    }

    public function update_profil(Request $request)
    {
        $user = auth()->user();

        $validator = \Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with('failed', 'Gagal memperbarui profil.');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function users(Request $request, $role)
    {
        $users = User::where('role', $role)->paginate(10);

        return view('contents.admin.users', [
            'title' => 'Data ' . ucfirst($role),
            'users' => $users,
            'role' => $role,
            'request' => $request,
        ]);
    }

    public function salesReport()
    {
        $penjualans = \App\Models\Penjualan::with(['produk', 'produk.kategori'])->paginate(10);

        return view('contents.admin.sales_report', [
            'title' => 'Laporan Penjualan',
            'penjualans' => $penjualans,
        ]);
    }

    public function exportSalesReport()
    {
        // Contoh export PDF sederhana
        $penjualans = \App\Models\Penjualan::with(['produk', 'produk.kategori'])->get();

        $pdf = PDF::loadView('contents.admin.sales_report_pdf', compact('penjualans'));
        return $pdf->download('laporan_penjualan.pdf');
    }


    public function index()
    {
        $sellerCount = User::where('role', 'seller')->count();
        $customerCount = User::where('role', 'customer')->count();
        $adminCount = User::where('role', 'admin')->count();
        $productCount = Produk::count();

        $totalSales = Penjualan::count();
        $totalPurchases = $productCount;

        $salesPercentage = $totalPurchases > 0 ? ($totalSales / $totalPurchases) * 100 : 0;
        $purchasePercentage = 100 - $salesPercentage;

        $reviewCount = Review::count();
        $averageRating = Review::avg('rating');

        $data = [
            'title' => 'Admin Toko',
            'sellerCount' => $sellerCount,
            'customerCount' => $customerCount,
            'adminCount' => $adminCount,
            'productCount' => $productCount,
            'salesPercentage' => round($salesPercentage, 2),
            'purchasePercentage' => round($purchasePercentage, 2),
            'reviewCount' => $reviewCount,
            'averageRating' => round($averageRating, 2),
        ];

        return view('contents.admin.home', $data);
    }

    public function produk(Request $request)
    {
        $reqsearch = $request->get('search');

        $produkdb = Produk::leftJoin('kategori', 'produk.id_kategori', '=', 'kategori.id')
            ->leftJoin('users', 'produk.user_id', '=', 'users.id')
            ->select('kategori.nama_kategori', 'produk.*', 'users.nama_usaha as toko_name')
            ->when($reqsearch, function ($query, $reqsearch) {
                $search = '%' . $reqsearch . '%';
                return $query->where(function ($q) use ($search) {
                    $q->where('kategori.nama_kategori', 'like', $search)
                        ->orWhere('produk.nama_produk', 'like', $search);
                });
            });

        $data = [
            'title' => 'Data Produk',
            'kategori' => Kategori::all(),
            'produk' => $produkdb->latest()->paginate(5),
            'request' => $request
        ];

        return view('contents.admin.produk', $data);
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

        return view('components.admin.produk.edit', $data);
    }

    public function create_produk(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->back()->with("failed", "Admin tidak diperbolehkan menambah produk.");
        }

        $validator = \Validator::make($request->all(), [
            "id_kategori" => "required",
            "gambar" => "required",
            "nama_produk" => "required",
            "deskripsi" => "required",
            "harga_jual" => "required",
        ]);

        if ($validator->passes()) {
            $image = $request->file('gambar');
            $imageName = 'produk_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('fotoproduk'), $imageName);

            Produk::create([
                'id_kategori' => $request->id_kategori,
                'user_id' => auth()->user()->id,
                'gambar' => $imageName,
                'nama_produk' => $request->nama_produk,
                'deskripsi' => $request->deskripsi,
                'harga_jual' => $request->harga_jual,
            ]);

            return redirect()->back()->with("success", "Berhasil Insert Data!");
        }

        return redirect()->back()->withErrors($validator)->with("failed", "Gagal Insert Data!");
    }

    public function update_produk(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "id" => "required",
            "id_kategori" => "required",
            "nama_produk" => "required",
            "deskripsi" => "required",
            "harga_jual" => "required",
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
        }

        $produk = Produk::where('id', $request->id)
            ->where('user_id', auth()->user()->id)
            ->firstOrFail();

        $gambar = $produk->gambar;

        if ($request->hasFile('gambar')) {
            $validatorGambar = \Validator::make($request->all(), [
                "gambar" => "image|max:1024",
            ]);

            if ($validatorGambar->fails()) {
                return redirect()->back()->withErrors($validatorGambar)->with("failed", "Gagal Upload Gambar!");
            }

            $image = $request->file('gambar');
            $imageName = 'produk_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('fotoproduk'), $imageName);
            $gambar = $imageName;
        }

        $produk->update([
            'id_kategori' => $request->id_kategori,
            'gambar' => $gambar,
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga_jual' => $request->harga_jual,
        ]);

        return redirect()->back()->with("success", "Berhasil Update Data Produk {$request->nama_produk}!");
    }

    public function delete_produk(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->back()->with("success", "Berhasil Delete Data Produk!");
    }

    public function kategori(Request $request)
    {
        $edit = $request->get('id') ? Kategori::findOrFail($request->get('id')) : null;

        $data = [
            'title' => 'Data Kategori',
            'kategori' => Kategori::paginate(5),
            'edit' => $edit,
            'request' => $request,
        ];

        return view('contents.admin.kategori', $data);
    }

    // New methods for review management
    public function reviews(Request $request)
    {
        $reviews = Review::with(['user', 'produk'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $kategori = Kategori::all();

        return view('contents.admin.reviews', [
            'title' => 'Manage Reviews',
            'reviews' => $reviews,
            'kategori' => $kategori,
        ]);
    }

    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->status = 'approved';
        $review->save();

        return redirect()->back()->with('success', 'The review has been approved');
    }

    public function deleteReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'Review berhasil dihapus.');
    }

    public function create_kategori(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "nama_kategori" => "required",
        ]);

        if ($validator->passes()) {
            Kategori::create([
                'nama_kategori' => $request->nama_kategori,
            ]);
            return redirect()->back()->with("success", "Berhasil Insert Data!");
        }

        return redirect()->back()->withErrors($validator)->with("failed", "Gagal Insert Data!");
    }

    public function update_kategori(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            "id" => "required",
            "nama_kategori" => "required",
        ]);

        if ($validator->passes()) {
            $kategori = Kategori::findOrFail($request->id);
            $kategori->update([
                'nama_kategori' => $request->nama_kategori,
            ]);
            return redirect()->back()->with("success", "Berhasil Update Data!");
        }

        return redirect()->back()->withErrors($validator)->with("failed", "Gagal Update Data!");
    }

    // User management methods for admin
    public function create_user(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,seller,customer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with('failed', 'Gagal membuat pengguna.');
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;

        if ($request->role === 'seller') {
            $user->nama_usaha = $request->nama_usaha;
            $user->kategori_usaha = $request->kategori_usaha;
            $user->izin_usaha = $request->izin_usaha;
            $user->no_hp = $request->no_hp;
        }

        $user->save();

        return redirect()->route('admin.users', ['role' => $user->role])->with('success', 'Pengguna berhasil dibuat.');
    }

    public function create_user_form($role)
    {
        $kategori_usaha = \App\Models\Kategori::all();

        return view('contents.admin.create_user', [
            'title' => 'Tambah Pengguna',
            'role' => $role,
            'kategori_usaha' => $kategori_usaha,
        ]);
    }

    public function edit_user_form($id)
    {
        $user = User::findOrFail($id);
        $kategori_usaha = \App\Models\Kategori::all();

        return view('contents.admin.create_user', [
            'title' => 'Edit Pengguna',
            'user' => $user,
            'role' => $user->role,
            'kategori_usaha' => $kategori_usaha,
        ]);
    }

    public function view_user($id)
    {
        $user = User::findOrFail($id);

        return view('contents.admin.show_user', [
            'title' => 'Detail Pengguna',
            'user' => $user,
        ]);
    }

    public function edit_user($id)
    {
        $user = User::findOrFail($id);

        return view('contents.admin.create_user', [
            'title' => 'Edit Pengguna',
            'user' => $user,
            'role' => $user->role,
            'kategori_usaha' => \App\Models\Kategori::all(),
        ]);
    }

    public function update_user(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,seller,customer',
        ];

        // Add password validation rules if password is provided
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6|confirmed';
        }

        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with('failed', 'Gagal memperbarui pengguna.');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->role === 'seller') {
            $user->nama_usaha = $request->nama_usaha;
            $user->kategori_usaha = $request->kategori_usaha;
            $user->izin_usaha = $request->izin_usaha;
            $user->no_hp = $request->no_hp;
        }

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('admin.users', ['role' => $user->role])->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete_user($id)
    {
        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();

        return redirect()->route('admin.users', ['role' => $role])->with('success', 'Pengguna berhasil dihapus.');
    }

    public function show_user($id)
    {
        $user = User::findOrFail($id);

        return view('contents.admin.show_user', [
            'title' => 'Detail Pengguna',
            'user' => $user,
        ]);
    }
}
