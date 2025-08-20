@extends('layouts.app')

@section('content')
    <style>
        body {
            background: #ffffff;
        }

        .card-register {
            border: none;
            border-radius: 1rem;
            background: #ffffffcc;
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background-color: #007bff;
            color: #fff;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            text-align: center;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .form-control {
            border-radius: 0.5rem;
        }

        .btn-primary {
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: bold;
        }

        .invalid-feedback {
            font-size: 0.875rem;
        }

        .form-label {
            font-weight: 500;
        }

        /* Footer color override to match navbar */
        .footer {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
        }

        .footer h4 {
            color: #faf4f4 !important;
        }

        .copyright {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card card-register">
                    <div class="card-header">{{ __('Register Account') }}</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}" required autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('E-Mail Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control"
                                    name="password_confirmation" required>
                            </div>

                            <!-- Role -->
                            <div class="mb-3">
                                <label for="role" class="form-label">{{ __('Role') }}</label>
                                <select id="role" class="form-control @error('role') is-invalid @enderror" name="role"
                                    required>
                                    <option value="">-- Select Role --</option>
                                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                                    <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Seller</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Seller Fields -->
                            <div id="seller-fields" style="display: none;">
                                <div class="mb-3">
                                    <label for="nama_usaha" class="form-label">{{ __('Business Name') }}</label>
                                    <input id="nama_usaha" type="text"
                                        class="form-control @error('nama_usaha') is-invalid @enderror" name="nama_usaha"
                                        value="{{ old('nama_usaha') }}">
                                    @error('nama_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="kategori_usaha" class="form-label">{{ __('Business Category') }}</label>
                                    <select id="kategori_usaha"
                                        class="form-control @error('kategori_usaha') is-invalid @enderror"
                                        name="kategori_usaha">
                                        <option value="">-- Select Category --</option>
                                        @foreach ($kategori as $k)
                                            <option value="{{ $k->id }}" {{ old('kategori_usaha') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="izin_usaha" class="form-label">{{ __('Business License') }}</label>
                                    <input id="izin_usaha" type="text"
                                        class="form-control @error('izin_usaha') is-invalid @enderror" name="izin_usaha"
                                        value="{{ old('izin_usaha') }}">
                                    @error('izin_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">{{ __('Phone Number') }}</label>
                                    <input id="no_hp" type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                        name="no_hp" value="{{ old('no_hp') }}">
                                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('role');
        const sellerFields = document.getElementById('seller-fields');

        function toggleSellerFields() {
            if (roleSelect.value === 'seller') {
                sellerFields.style.display = 'block';
            } else {
                sellerFields.style.display = 'none';
                ['nama_usaha', 'kategori_usaha', 'izin_usaha', 'no_hp'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
            }
        }

        roleSelect.addEventListener('change', toggleSellerFields);
        window.onload = toggleSellerFields;
    </script>
@endsection