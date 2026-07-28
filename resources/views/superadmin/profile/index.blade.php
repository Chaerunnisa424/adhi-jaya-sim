@extends('layouts.superadmin')

@section('title', 'Profile Superadmin - Adhi Jaya Tani')

@php
    $user = auth()->user();
@endphp

@section('content')

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
                Profile Saya
            </h1>

            <div class="small text-muted">
                Kelola informasi akun administrator sistem
            </div>

        </div>

        <div class="d-flex align-items-center">

            <!-- TANGGAL -->
            <div class="text-muted small mr-3">

                <i class="fas fa-calendar-alt mr-1"></i>
                {{ date('d F Y') }}

            </div>

            <!-- BUTTON KEMBALI -->
            <a href="{{ url()->previous() }}"
                class="btn btn-light shadow-sm border-0 px-4"
                style="border-radius:12px;">

                <i class="fas fa-arrow-left mr-2"></i>
                Kembali

            </a>

        </div>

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


    <!-- PROFILE CARD -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-11">

            <div class="card border-0 shadow-lg overflow-hidden"
                style="
                    border-radius:28px;
                    background:#ffffff;
                ">

                <!-- TOP HEADER -->
                <div style="
    height:160px;
    background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
    position: relative;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
">

                    <!-- DECORATION -->
                    <div style="
                        position:absolute;
                        right:-40px;
                        top:-40px;
                        width:180px;
                        height:180px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.08);
                    "></div>

                    <div style="
                        position:absolute;
                        right:80px;
                        bottom:-50px;
                        width:120px;
                        height:120px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.05);
                    "></div>

                </div>


                <!-- BODY -->
                <div class="card-body px-lg-5 px-4 pb-5">

                    <div class="row">

                        <!-- LEFT SIDE -->
                        <div class="col-lg-4 text-center">

                            <!-- AVATAR -->
                            <div style="margin-top:-90px;">

                                <div class="rounded-circle bg-white shadow-lg mx-auto d-flex align-items-center justify-content-center"
                                    style="
                                        width:190px;
                                        height:190px;
                                        border:8px solid #fff;
                                    ">

                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="
                                            width:160px;
                                            height:160px;
                                            background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
                                        ">

                                        <div class="text-white font-weight-bold"
                                            style="
                                                font-size:64px;
                                                letter-spacing:2px;
                                            ">

                                            {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- NAME -->
                            <h2 class="font-weight-bold text-gray-800 mt-4 mb-2">

                                {{ $user->nama_lengkap }}

                            </h2>

                            <!-- USERNAME -->
                            <div class="text-muted mb-3">

                                @ {{ $user->username }}

                            </div>

                            <!-- ROLE -->
                            <span class="badge px-4 py-2 shadow-sm"
                                style="
                                    background:#5F8D4E;
                                    color:white;
                                    border-radius:30px;
                                    font-size:13px;
                                    letter-spacing:0.5px;
                                ">

                                <i class="fas fa-user-shield mr-2"></i>

                                {{ ucfirst($user->role) }}

                            </span>


                            <!-- DESCRIPTION -->
                            <div class="mt-4 px-3">

                                <div class="small text-muted"
                                    style="line-height:1.8;">

                                    Akun administrator memiliki akses penuh
                                    terhadap pengelolaan data, laporan,
                                    analisis, serta pengaturan sistem aplikasi.

                                </div>

                            </div>


                            <!-- STATUS -->
                            <div class="mt-4">

                                <span class="badge px-4 py-2"
                                    style="
                                        background:#EEF5EB;
                                        color:#5F8D4E;
                                        border-radius:14px;
                                        font-size:12px;
                                    ">

                                    <i class="fas fa-check-circle mr-1"></i>
                                    Akun Aktif

                                </span>

                            </div>

                        </div>



                        <!-- RIGHT SIDE -->
                        <div class="col-lg-8 mt-5 mt-lg-0">

                            <!-- TITLE -->
                            <div class="mb-4">

                                <h4 class="font-weight-bold text-gray-800 mb-1">
                                    Informasi Akun
                                </h4>

                                <div class="small text-muted">
                                    Detail informasi akun administrator sistem
                                </div>

                            </div>


                            <!-- INFO CARD -->
                            <div class="bg-white">

                                <!-- ITEM -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-id-card"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Nama Lengkap
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->nama_lengkap }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'nama') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- USERNAME -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-user"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Username
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->username }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'username') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- EMAIL -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-envelope"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Email
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->email ?? '-' }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'email') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- NO. TELP -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-phone"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                No. Telp (WhatsApp)
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->no_telp ?? '-' }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'no_telp') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- PASSWORD -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-lock"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Password
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                Password Terenkripsi

                                            </div>


                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'password') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- ROLE -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-user-shield"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Role Akun
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ ucfirst($user->role) }}

                                            </div>

                                        </div>

                                    </div>

                                    <span class="badge px-3 py-2"
                                        style="
                                            background:#EEF5EB;
                                            color:#5F8D4E;
                                            border-radius:12px;
                                            font-size:12px;
                                        ">

                                        Administrator

                                    </span>

                                </div>



                                <!-- CREATED -->
                                <div class="d-flex align-items-center justify-content-between p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-clock"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Bergabung Sejak
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->created_at->format('d F Y') }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection