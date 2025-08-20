<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        // Ambil data kategori usaha untuk seller
        $kategori = \App\Models\Kategori::all();
        return view('auth.register', compact('kategori'));
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:admin,customer,seller'],

            // Validasi khusus seller
            'nama_usaha' => ['nullable', 'required_if:role,seller', 'string', 'max:255'],
            'kategori_usaha' => ['nullable', 'required_if:role,seller', 'exists:kategori,id'],
            'izin_usaha' => ['nullable', 'required_if:role,seller', 'string', 'max:255'],
            'no_hp' => ['nullable', 'required_if:role,seller', 'string', 'max:25'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],

            'nama_usaha' => $data['role'] === 'seller' ? $data['nama_usaha'] ?? null : null,
            'kategori_usaha' => $data['role'] === 'seller' ? $data['kategori_usaha'] ?? null : null,
            'izin_usaha' => $data['role'] === 'seller' ? $data['izin_usaha'] ?? null : null,
            'no_hp' => $data['role'] === 'seller' ? $data['no_hp'] ?? null : null,
        ]);
    }

    protected function registered(Request $request, $user)
    {
        if ($user->role === 'customer') {
            return redirect()->route('customer.home');
        } elseif ($user->role === 'seller') {
            return redirect()->route('seller.home');
        }

        return redirect()->route('admin.home');
    }
}
