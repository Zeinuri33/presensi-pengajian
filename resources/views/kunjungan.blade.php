<!DOCTYPE html>
<html lang="id">
<head>
<base href="../../../" />
<title>PP. Salafiyah Syafi'iyah Sukorejo</title>
<meta charset="utf-8" />
<meta name="description" content="Pendataan Kunjungan Wali Santri - PP.Salafiyah Syafi'iyah Sukorejo" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="shortcut icon" href="{{ asset('assets/media/logos/logo.png') }}" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
<style>
.sosmed-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: 8px;
    background: rgba(255,255,255,0.15);
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.2s;
    backdrop-filter: blur(4px);
    width: 100%;
}
.sosmed-icon {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    opacity: 0.7;
}
.sosmed-link:hover {
    background: rgba(255,255,255,0.25);
    color: #fff;
    transform: translateY(-1px);
}
.sosmed-link .sosmed-name {
    font-weight: 600;
    line-height: 1.2;
}
.sosmed-link .sosmed-user {
    font-size: 0.78rem;
    opacity: 0.8;
    font-weight: 400;
}
.sosmed-section {
    width: 250px;
}
.sosmed-section h5 {
    color: rgba(255,255,255,0.7);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
    font-weight: 600;
    text-align: center;
}
.sosmed-grid {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 8px;
}
@media (max-width: 991.98px) {
    .mobile-header {
        background: linear-gradient(135deg, rgba(0,0,0,0.5), rgba(0,0,0,0.3));
        padding: 40px 15px 20px 15px;
        margin: -40px -10px 20px -10px;
        border-radius: 0 0 20px 20px;
    }
}
</style>
</head>
<body id="kt_body" class="app-blank">
<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>

<div class="d-flex flex-column flex-root" id="kt_app_root">
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">

        <!--begin::Body - Form Kunjungan Wali Santri-->
        <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
            <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                <div class="w-lg-550px p-10">
                    <form class="form w-100" method="POST" action="{{ route('kunjungan.store') }}">
                        @csrf
                        <div class="text-center mb-11">
                            <img alt="Logo" src="{{ asset('assets/media/logos/logo-p2s3.png') }}" class="h-60px mb-7 d-none d-lg-block d-block mx-auto" />
                            <h1 class="text-gray-900 fw-bolder mb-3">Kunjungan Wali Santri</h1>
                            <div class="text-gray-500 fw-semibold fs-6">Silakan isi data kunjungan wali santri di bawah ini</div>
                        </div>
                        <div class="separator separator-content my-10">
                            <span class="w-125px text-gray-500 fw-semibold fs-7">Isi Formulir</span>
                        </div>
                        <div class="fv-row mb-8">
                            <label class="form-label fw-bold text-gray-700 fs-6">Nama Wali Santri <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama') }}" class="form-control form-control-lg @error('nama') is-invalid @enderror" placeholder="Masukkan nama wali santri" required />
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="row mb-8">
                            <div class="col-md-6 fv-row">
                                <label class="form-label fw-bold text-gray-700 fs-6">Wali Santri Dari Ananda <span class="text-danger">*</span></label>
                                <input type="text" name="wali_santri" value="{{ old('wali_santri') }}" class="form-control form-control-lg @error('wali_santri') is-invalid @enderror" placeholder="Contoh: Saudara Aldy" required />
                                @error('wali_santri')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 fv-row">
                                <label class="form-label fw-bold text-gray-700 fs-6">Asrama <span class="text-danger">*</span></label>
                                <select name="asrama" class="form-select form-select-lg @error('asrama') is-invalid @enderror" data-control="select2" data-placeholder="-- Pilih Asrama --" required>
                                    <option value=""></option>
                                    @foreach ($asramas as $a)
                                        <option value="{{ $a->asrama }}" {{ old('asrama') == $a->asrama ? 'selected' : '' }}>{{ $a->kode }} - {{ $a->asrama }}</option>
                                    @endforeach
                                </select>
                                @error('asrama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="fv-row mb-8">
                            <label class="form-label fw-bold text-gray-700 fs-6">Tujuan Saran <span class="text-danger">*</span></label>
                            <select name="tujuan" class="form-select form-select-lg @error('tujuan') is-invalid @enderror" data-control="select2" data-placeholder="-- Pilih Tujuan Saran --" required>
                                <option value=""></option>
                                <option value="kepesantrenan" {{ old('tujuan') == 'kepesantrenan' ? 'selected' : '' }}>Bidang Kepesantrenan</option>
                                <option value="pendidikan_dasar" {{ old('tujuan') == 'pendidikan_dasar' ? 'selected' : '' }}>Bidang Pendidikan Dasar Menengah</option>
                                <option value="pendidikan_tinggi" {{ old('tujuan') == 'pendidikan_tinggi' ? 'selected' : '' }}>Bidang Pendidikan Tinggi</option>
                                <option value="usaha" {{ old('tujuan') == 'usaha' ? 'selected' : '' }}>Bidang Usaha</option>
                                <option value="pekerjaan_umum" {{ old('tujuan') == 'pekerjaan_umum' ? 'selected' : '' }}>Bidang Pekerjaan Umum</option>
                                <option value="keamanan" {{ old('tujuan') == 'keamanan' ? 'selected' : '' }}>Bidang Keamanan dan Ketertiban</option>
                                <option value="layanan_santri" {{ old('tujuan') == 'layanan_santri' ? 'selected' : '' }}>Layanan Santri</option>
                            </select>
                            @error('tujuan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="fv-row mb-8">
                            <label class="form-label fw-bold text-gray-700 fs-6">Isi Saran</label>
                            <textarea name="isi_saran" class="form-control form-control-lg @error('isi_saran') is-invalid @enderror" rows="6" placeholder="Tuliskan saran atau masukan Anda di sini (opsional)...">{{ old('isi_saran') }}</textarea>
                            @error('isi_saran')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="ki-outline ki-send fs-2"></i> Simpan Data Kunjungan
                            </button>
                        </div>
                    </form>
                    <div class="d-flex flex-stack mt-4">
                        <span class="text-gray-500 fw-semibold fs-7">@Zeinuri - 2025</span>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Body - Form Saran-->

        <!--begin::Aside - Sosial Media-->
        <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-2 position-relative" style="background-image: url({{ asset('assets/media/ibrahimy/akses.png') }})">
            <div class="d-flex flex-column flex-center py-7 py-lg-15 px-5 px-md-15 w-100">

                <!--begin::Mobile Header-->
                <div class="d-lg-none text-center mb-6 mobile-header">
                    <img alt="Logo" src="{{ asset('assets/media/logos/logo-p2s3.png') }}" class="h-50px mb-3" />
                    <h2 class="text-white fs-3 fw-bolder mb-2">PP. Salafiyah Syafi'iyah Sukorejo</h2>
                    <div class="text-white fs-6">Ikuti media sosial kami untuk informasi terkini</div>
                </div>
                <!--end::Mobile Header-->

                <!--begin::Desktop Title-->
                <h2 class="d-none d-lg-block text-white fs-2qx fw-bolder text-center mb-3">
                    PP. Salafiyah Syafi'iyah Sukorejo
                </h2>
                <div class="d-none d-lg-block text-white fs-base text-center mb-8">
                    Ikuti media sosial kami untuk informasi terkini
                </div>
                <!--end::Desktop Title-->

                <!--begin::Instagram-->
                <div class="sosmed-section mb-5">
                    <h5>Instagram</h5>
                    <div class="sosmed-grid">
                        <a href="https://www.instagram.com/pesantrensukorejo" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <div>
                                <div class="sosmed-name">Pesantren Sukorejo</div>
                                <div class="sosmed-user">@pesantrensukorejo</div>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/s3_televisi" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <div>
                                <div class="sosmed-name">S3 Televisi</div>
                                <div class="sosmed-user">@s3_televisi</div>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/maalysitubondo" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <div>
                                <div class="sosmed-name">Ma'had Aly Situbondo</div>
                                <div class="sosmed-user">@maalysitubondo</div>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/universitasibrahimy" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <div>
                                <div class="sosmed-name">Universitas Ibrahimy</div>
                                <div class="sosmed-user">@universitasibrahimy</div>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/ibrahimy.library" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <div>
                                <div class="sosmed-name">Perpustakaan Ibrahimy</div>
                                <div class="sosmed-user">@ibrahimy.library</div>
                            </div>
                        </a>
                    </div>
                </div>
                <!--end::Instagram-->

                <!--begin::TikTok-->
                <div class="sosmed-section mb-5">
                    <h5>TikTok</h5>
                    <div class="sosmed-grid">
                        <a href="https://www.tiktok.com/@pesantrensukorejo" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 007.04 6.3 6.34 6.34 0 005.14-6.22V9.32a8.16 8.16 0 004.79 1.53V7.4a4.85 4.85 0 01-.53-.71z"/></svg>
                            <div>
                                <div class="sosmed-name">Pesantren Sukorejo</div>
                                <div class="sosmed-user">@pesantrensukorejo</div>
                            </div>
                        </a>
                        <a href="https://www.tiktok.com/@s3_tv" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 007.04 6.3 6.34 6.34 0 005.14-6.22V9.32a8.16 8.16 0 004.79 1.53V7.4a4.85 4.85 0 01-.53-.71z"/></svg>
                            <div>
                                <div class="sosmed-name">S3 TV</div>
                                <div class="sosmed-user">@s3_tv</div>
                            </div>
                        </a>
                    </div>
                </div>
                <!--end::TikTok-->

                <!--begin::YouTube-->
                <div class="sosmed-section mb-5">
                    <h5>YouTube</h5>
                    <div class="sosmed-grid">
                        <a href="https://www.youtube.com/@pesantrensukorejo" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            <div>
                                <div class="sosmed-name">Pesantren Sukorejo</div>
                                <div class="sosmed-user">@pesantrensukorejo</div>
                            </div>
                        </a>
                        <a href="https://www.youtube.com/@s3tvsukorejo" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            <div>
                                <div class="sosmed-name">S3 TV Sukorejo</div>
                                <div class="sosmed-user">@s3tvsukorejo</div>
                            </div>
                        </a>
                    </div>
                </div>
                <!--end::YouTube-->

                <!--begin::WhatsApp-->
                <div class="sosmed-section mb-5">
                    <h5>WhatsApp</h5>
                    <div class="sosmed-grid">
                        <a href="https://api.whatsapp.com/send/?phone=6285183271914" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <div>
                                <div class="sosmed-name">Humas Pesantren</div>
                                <div class="sosmed-user">+62 851-8327-1914</div>
                            </div>
                        </a>
                        <a href="https://www.whatsapp.com/channel/0029VasSWq9Likg6UY4dYp0u" target="_blank" class="sosmed-link">
                            <svg class="sosmed-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <div>
                                <div class="sosmed-name">Saluran WhatsApp Pesantren</div>
                                <div class="sosmed-user">Ikuti saluran resmi kami</div>
                            </div>
                        </a>
                    </div>
                </div>
                <!--end::WhatsApp-->

            </div>
            <img class="d-none d-lg-block position-absolute" style="right: 0px; bottom: 0px; width: 240px;" src="{{ asset('assets/media/ibrahimy/wisma.png') }}" alt="" />
        </div>
        <!--end::Aside - Sosial Media-->

    </div>
</div>

<script>var hostUrl = "assets/";</script>
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

@if (session('success'))
<script>
    Swal.fire({
        title: 'Alhamdulillah!',
        text: '{{ session("success") }}',
        icon: 'success',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    }).then(function() {
        window.location.reload();
    });
</script>
@endif
@if (session('error'))
<script>
    Swal.fire({
        title: 'Astaghfirullah!',
        text: '{{ session("error") }}',
        icon: 'error',
        confirmButtonText: 'OK',
        customClass: { confirmButton: 'btn btn-danger' },
        buttonsStyling: false
    });
</script>
@endif

</body>
</html>
