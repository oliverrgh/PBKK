@extends('layouts.storefront')

@section('title', 'Masuk — FolkShop')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row justify-content-center align-items-stretch g-4">
        {{-- Left Warm Editorial Panel --}}
        <div class="col-lg-5 d-none d-lg-flex">
            <div class="fs-hero-slide fs-hero-slide-1 w-100 justify-content-between p-4 p-xl-5">
                <div>
                    <span class="badge bg-white bg-opacity-15 text-white px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-stars me-1"></i>Selamat Datang di FolkShop
                    </span>
                    <h2 class="font-display fw-bold display-6 mb-3">Belanja Kebutuhan Harian dalam Satu Platform</h2>
                    <p class="text-white-50 mb-4">
                        Temukan produk kurasi dari beragam toko terpercaya, nikmati voucher promo, dan lacak pesanan dengan transparan.
                    </p>
                </div>
                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 bg-white bg-opacity-15 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-shop fs-5"></i></span>
                        <div>
                            <div class="fw-bold text-white">Multi-Seller Marketplace</div>
                            <div class="text-white-50">Pembeli, Penjual, &amp; Admin terintegrasi</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 bg-white bg-opacity-15 d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-shield-check fs-5"></i></span>
                        <div>
                            <div class="fw-bold text-white">Checkout Aman &amp; Terstruktur</div>
                            <div class="text-white-50">Validasi stok otomatis &amp; banyak metode bayar</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Login Form + Demo Shortcuts --}}
        <div class="col-md-9 col-lg-6 col-xl-5">
            <div class="fs-card p-4 p-md-5 h-100">
                <div class="mb-4">
                    <h3 class="font-display fw-bold text-ink mb-1">Masuk ke Akun</h3>
                    <p class="text-warm-muted small mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar gratis di sini</a></p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label fw-semibold small">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-sand border-end-0"><i class="bi bi-envelope text-warm-muted"></i></span>
                            <input
                                type="email"
                                id="loginEmail"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control border-start-0 @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="loginPassword" class="form-label fw-semibold small">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-sand border-end-0"><i class="bi bi-lock text-warm-muted"></i></span>
                            <input
                                type="password"
                                id="loginPassword"
                                name="password"
                                class="form-control border-start-0 @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                required
                            >
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="rememberMe">Ingat saya</label>
                        </div>
                        <span class="small text-warm-muted">Password demo: <code>password123</code></span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 mb-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                    </button>
                </form>

                {{-- Quick Demo Account Buttons for Testing / Presentation --}}
                <div class="border-top pt-3">
                    <div class="small fw-bold text-warm-muted mb-2 d-flex align-items-center gap-1">
                        <i class="bi bi-lightning-charge-fill text-primary"></i>Isi Cepat Akun Demo (3 Role):
                    </div>
                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-warm-sand btn-sm w-100 py-2" data-demo-fill data-demo-email="customer@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-person d-block fs-6 text-primary"></i>
                                <span style="font-size:0.74rem;">Pembeli</span>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-warm-sand btn-sm w-100 py-2" data-demo-fill data-demo-email="seller@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-shop d-block fs-6 text-primary"></i>
                                <span style="font-size:0.74rem;">Penjual</span>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-warm-sand btn-sm w-100 py-2" data-demo-fill data-demo-email="admin@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-shield-lock d-block fs-6 text-primary"></i>
                                <span style="font-size:0.74rem;">Admin</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
