@extends('layouts.superadmin')

@section('title', 'Edit Profile - Adhi Jaya Tani')

@php
    $user = auth()->user();
@endphp

@section('content')

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">

                @if($type == 'nama')
                    Edit Nama
                @elseif($type == 'username')
                    Edit Username
                @elseif($type == 'email')
                    Edit Email
                @elseif($type == 'no_telp')
                    Edit No. Telp
                @elseif($type == 'password')
                    Edit Password
                @endif

            </h1>

            <div class="small text-muted">

                @if($type == 'nama')
                    Perbarui nama akun administrator
                @elseif($type == 'username')
                    Perbarui username akun administrator
                @elseif($type == 'email')
                    Perbarui email akun administrator
                @elseif($type == 'no_telp')
                    Perbarui nomor WhatsApp untuk menerima notifikasi sistem
                @elseif($type == 'password')
                    Perbarui password akun administrator
                @endif

            </div>

        </div>

        <!-- BUTTON KEMBALI -->
        <a href="{{ route('superadmin.profile.index') }}"
            class="btn btn-light shadow-sm border-0">

            <i class="fas fa-arrow-left mr-2"></i>
            Kembali

        </a>

    </div>


    <!-- ALERT SUCCESS -->
    @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0"
        role="alert"
        style="border-radius:14px;">

        <i class="fas fa-check-circle mr-2"></i>

        {{ session('success') }}

        <button type="button"
            class="close"
            data-dismiss="alert">

            <span>&times;</span>

        </button>

    </div>

    @endif


    <!-- CARD -->
    <div class="row justify-content-center">

        <div class="col-xl-7 col-lg-8">

            <div class="card border-0 shadow overflow-hidden"
                style="border-radius:22px;">

                <!-- HEADER -->
                <div class="py-4 px-4"
                    style="
                        background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
                    ">

                    <h5 class="font-weight-bold text-white mb-1">

                        @if($type == 'nama')
                            Form Edit Nama
                        @elseif($type == 'username')
                            Form Edit Username
                        @elseif($type == 'email')
                            Form Edit Email
                        @elseif($type == 'no_telp')
                            Form Edit No. Telp
                        @elseif($type == 'password')
                            Form Edit Password
                        @endif

                    </h5>

                    <div class="small text-white-50">

                        Pastikan data yang dimasukkan sudah benar

                    </div>

                </div>

                <!-- BODY -->
                <div class="card-body p-lg-5 p-4">

                    <form action="{{ route('superadmin.profile.update', $type) }}"
                        method="POST"
                        {{ $type == 'no_telp' ? 'onsubmit="return gabungNoTelpProfile(this)"' : '' }}>

                        @csrf
                        @method('PUT')


                        {{-- =========================
                            EDIT NAMA
                        ========================== --}}
                        @if($type == 'nama')

                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Nama
                            </label>

                            <input type="text"
                                name="nama_lengkap"
                                class="form-control @error('nama_lengkap') is-invalid @enderror"
                                value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                                placeholder="Masukkan nama"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                            @error('nama_lengkap')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                        @endif



                        {{-- =========================
                            EDIT USERNAME
                        ========================== --}}
                        @if($type == 'username')

                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Username
                            </label>

                            <input type="text"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username', $user->username) }}"
                                placeholder="Masukkan username baru"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                            @error('username')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                        @endif



                        {{-- =========================
                            EDIT EMAIL
                        ========================== --}}
                        @if($type == 'email')

                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Email
                            </label>

                            <input type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Masukkan email"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                            @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                        @endif



                        {{-- =========================
                            EDIT NO. TELP (+62)
                        ========================== --}}
                        @if($type == 'no_telp')

                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                No. Telp (WhatsApp)
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        style="
                                            border-radius:14px 0 0 14px;
                                            background:#F7FAF5;
                                            border-color:#ced4da;
                                        ">
                                        <i class="fas fa-phone mr-1"></i> +62
                                    </span>
                                </div>
                                <input type="tel"
                                    class="form-control no_telp_local_profile @error('no_telp') is-invalid @enderror"
                                    placeholder="85xxxxxxxxxx"
                                    pattern="8[0-9]{8,12}"
                                    maxlength="13"
                                    title="Masukkan nomor tanpa 0 di depan, contoh: 85123456789"
                                    value="{{ old('no_telp', preg_replace('/^(\+62|62|0)/', '', $user->no_telp ?? '')) }}"
                                    style="
                                        height:52px;
                                        border-radius:0 14px 14px 0;
                                    ">
                                <input type="hidden" name="no_telp" class="no_telp_hidden_profile">
                            </div>

                            @error('no_telp')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="form-text text-muted">
                                Dipakai untuk menerima notifikasi WhatsApp (misal saat PO ditolak supplier).
                                Contoh: 85123456789 (tanpa angka 0 di depan)
                            </small>

                        </div>

                        @endif



                        {{-- =========================
                            EDIT PASSWORD
                        ========================== --}}
                        @if($type == 'password')

                        <!-- PASSWORD LAMA -->
                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Password Lama
                            </label>

                            <input type="password"
                                name="password_lama"
                                class="form-control @error('password_lama') is-invalid @enderror"
                                placeholder="Masukkan password lama"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                            @error('password_lama')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                        <!-- PASSWORD BARU -->
                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Password Baru
                            </label>

                            <input type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password baru"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                            @error('password')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                        <!-- KONFIRMASI -->
                        <div class="form-group mb-4">

                            <label class="font-weight-bold text-gray-700">
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                style="
                                    height:52px;
                                    border-radius:14px;
                                ">

                        </div>

                        @endif


                        <!-- BUTTON -->
                        <div class="modal-footer border-0 px-0 pt-4">

                            <button type="submit" class="btn btn-primary ml-auto shadow-sm px-4">

                                <i class="fas fa-save mr-2"></i>
                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection

@if(isset($type) && $type == 'no_telp')
@push('scripts')
<script>
function gabungNoTelpProfile(form) {
    var localInput  = form.querySelector('.no_telp_local_profile');
    var hiddenInput = form.querySelector('.no_telp_hidden_profile');

    if (!localInput || !hiddenInput) return true;

    var angka = localInput.value.replace(/[^0-9]/g, '');
    hiddenInput.value = angka ? ('+62' + angka) : '';

    return true;
}
</script>
@endpush
@endif