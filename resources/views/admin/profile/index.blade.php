@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Profile Saya')

@section('content')

@php
    $user = auth()->user();
@endphp

<!-- HEADER -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Profile Saya</h1>
        <div class="small text-muted">Informasi akun administrator (read only)</div>
    </div>

    <div class="d-flex align-items-center">
        <div class="text-muted small mr-3">
            <i class="fas fa-calendar-alt mr-1"></i>
            {{ date('d F Y') }}
        </div>
    </div>
</div>

<!-- PROFILE CARD -->
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">

        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius:28px;">

            <div style="
                height:160px;
                background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
                position: relative;
                border-bottom-left-radius: 40px;
                border-bottom-right-radius: 40px;
            "></div>

            <div class="card-body px-lg-5 px-4 pb-5">
                <div class="row">

                    <!-- LEFT -->
                    <div class="col-lg-4 text-center">
                        <div style="margin-top:-90px;">
                            <div class="rounded-circle bg-white shadow-lg mx-auto d-flex align-items-center justify-content-center"
                                style="width:190px;height:190px;border:8px solid #fff;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:160px;height:160px;background:#5F8D4E;">
                                    <div class="text-white font-weight-bold" style="font-size:64px;">
                                        {{ strtoupper(substr($user->nama_lengkap ?? 'U', 0, 1)) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2 class="font-weight-bold text-gray-800 mt-4">{{ $user->nama_lengkap }}</h2>
                        <div class="text-muted">{{ $user->username }}</div>

                        <span class="badge px-4 py-2 mt-3"
                            style="background:#5F8D4E;color:white;border-radius:30px;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-8 mt-5 mt-lg-0">
                        <h4 class="font-weight-bold text-gray-800 mb-4">Informasi Akun (Read Only)</h4>

                        <div class="p-4 mb-3 shadow-sm" style="border-radius:18px;border:1px solid #F0F2EF;">
                            <div class="text-muted small">Nama Lengkap</div>
                            <div class="font-weight-bold">{{ $user->nama_lengkap }}</div>
                        </div>

                        <div class="p-4 mb-3 shadow-sm" style="border-radius:18px;border:1px solid #F0F2EF;">
                            <div class="text-muted small">Username</div>
                            <div class="font-weight-bold">{{ $user->username }}</div>
                        </div>

                        <div class="p-4 mb-3 shadow-sm" style="border-radius:18px;border:1px solid #F0F2EF;">
                            <div class="text-muted small">Email</div>
                            <div class="font-weight-bold">{{ $user->email ?? '-' }}</div>
                        </div>

                        <div class="p-4 mb-3 shadow-sm" style="border-radius:18px;border:1px solid #F0F2EF;">
                            <div class="text-muted small">Password</div>
                            <div class="font-weight-bold">••••••••••</div>
                        </div>

                        <div class="p-4 shadow-sm" style="border-radius:18px;border:1px solid #F0F2EF;">
                            <div class="text-muted small">Role</div>
                            <div class="font-weight-bold">{{ ucfirst($user->role) }}</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection