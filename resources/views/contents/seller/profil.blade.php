@extends('layouts.apps')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{ alertbs_form($errors) }}

            <div class="card card-rounded">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title pt-2"> <i class="fas fa-edit me-1"></i> Edit Profile</h5>
                </div>
                <div class="card-body">
<form method="POST" action="{{ route('seller.update_profil') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3 row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>
                            <div class="col-md-8">
                                <input id="name" type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    name="name" value="{{ old('name', $edit->name) }}" required autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3 row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-mail Address') }}</label>
                            <div class="col-md-8">
                                <input id="email" type="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    name="email" value="{{ old('email', $edit->email) }}" required>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3 row">
                            <label for="phone" class="col-md-4 col-form-label text-md-right">{{ __('Phone / WA') }}</label>
                            <div class="col-md-8">
                                <input id="phone" type="text" 
                                    class="form-control @error('phone') is-invalid @enderror" 
                                    name="phone" value="{{ old('phone', $edit->phone) }}">
                                @error('phone')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Role --}}
                        <div class="mb-3 row">
                            <label for="role" class="col-md-4 col-form-label text-md-right">{{ __('Role') }}</label>
                            <div class="col-md-8">
                                <select id="role" 
                                    class="form-control @error('role') is-invalid @enderror" 
                                    name="role" required onchange="toggleSellerFields(this.value)">
                                    <option value="user" {{ old('role', $edit->role) == 'user' ? 'selected' : '' }}>User</option>
                                    <option value="seller" {{ old('role', $edit->role) == 'seller' ? 'selected' : '' }}>Seller</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Profile Image --}}
                        <div class="mb-3 row">
                            <label for="profile_image" class="col-md-4 col-form-label text-md-right">{{ __('Store Profile Image') }}</label>
                            <div class="col-md-8">
                                @if($edit->profile_image)
                                    <img src="{{ asset('storage/profile_images/' . $edit->profile_image) }}" alt="Profile Image" class="img-thumbnail mb-2" style="max-width: 150px;">
                                @endif
                                <input id="profile_image" type="file" 
                                    class="form-control @error('profile_image') is-invalid @enderror" 
                                    name="profile_image" accept="image/*">
                                @error('profile_image')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Seller Fields --}}
                        <div id="sellerFields" style="display: none;">

                            <div class="mb-3 row">
                                <label for="nama_usaha" class="col-md-4 col-form-label text-md-right">{{ __('Store Name') }}</label>
                                <div class="col-md-8">
                                    <input id="nama_usaha" type="text" 
                                        class="form-control @error('nama_usaha') is-invalid @enderror" 
                                        name="nama_usaha" value="{{ old('nama_usaha', $edit->nama_usaha) }}">
                                    @error('nama_usaha')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="kategori_usaha" class="col-md-4 col-form-label text-md-right">{{ __('Store Category') }}</label>
                                <div class="col-md-8">
                                    <input id="kategori_usaha" type="text" 
                                        class="form-control @error('kategori_usaha') is-invalid @enderror" 
                                        name="kategori_usaha" value="{{ old('kategori_usaha', $edit->kategori_usaha) }}">
                                    @error('kategori_usaha')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="izin_usaha" class="col-md-4 col-form-label text-md-right">{{ __('Business License') }}</label>
                                <div class="col-md-8">
                                    <input id="izin_usaha" type="text" 
                                        class="form-control @error('izin_usaha') is-invalid @enderror" 
                                        name="izin_usaha" value="{{ old('izin_usaha', $edit->izin_usaha) }}">
                                    @error('izin_usaha')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="no_hp" class="col-md-4 col-form-label text-md-right">{{ __('Store Phone Number') }}</label>
                                <div class="col-md-8">
                                    <input id="no_hp" type="text" 
                                        class="form-control @error('no_hp') is-invalid @enderror" 
                                        name="no_hp" value="{{ old('no_hp', $edit->no_hp) }}">
                                    @error('no_hp')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="address" class="col-md-4 col-form-label text-md-right">{{ __('Address') }}</label>
                                <div class="col-md-8">
                                    <textarea id="address" 
                                        class="form-control @error('address') is-invalid @enderror" 
                                        name="address" rows="3">{{ old('address', $edit->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="mb-3 row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('New Password') }}</label>
                            <div class="col-md-8">
                                <input id="password" type="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    name="password" autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Password Confirmation --}}
                        <div class="mb-3 row">
                            <label for="password_confirmation" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>
                            <div class="col-md-8">
                                <input id="password_confirmation" type="password" 
                                    class="form-control @error('password_confirmation') is-invalid @enderror" 
                                    name="password_confirmation" autocomplete="new-password">
                                @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0 row">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Update Profile') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSellerFields(role) {
        const sellerFields = document.getElementById('sellerFields');
        if(role === 'seller') {
            sellerFields.style.display = 'block';
            // optionally make fields required if needed
        } else {
            sellerFields.style.display = 'none';
        }
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function () {
        toggleSellerFields(@json(old('role', $edit->role)));
    });
</script>
@endsection
