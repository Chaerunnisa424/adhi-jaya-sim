@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Notifikasi')

@section('content')

<!-- HEADER -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-bell mr-2 text-primary"></i>
        Notifikasi
    </h1>

    <div class="text-muted small">
        <i class="fas fa-calendar-alt mr-1"></i>
        {{ date('d F Y') }}
    </div>
</div>

<!-- SUMMARY -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card shadow border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Notifikasi
                    </div>
                    <div class="h5 font-weight-bold text-gray-800">
                        {{ $dataNotifikasi->total() }}
                    </div>
                </div>
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                     style="width:50px; height:50px;">
                    <i class="fas fa-bell text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LIST -->
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex align-items-center">
        <i class="fas fa-list text-primary mr-2"></i>
        <h6 class="m-0 font-weight-bold text-primary">Daftar Notifikasi</h6>
    </div>

    <div class="card-body p-0">

        @forelse($dataNotifikasi as $notif)

            <a href="{{ route('notifikasi.read', $notif->id_notifikasi) }}"
               class="d-flex px-4 py-3 border-bottom text-decoration-none
               {{ $notif->status == 'unread' ? 'bg-success-soft' : 'bg-white' }}"
               style="transition: 0.2s;">

                <div class="mr-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center
                        {{ $notif->status == 'unread' ? 'bg-success' : 'bg-secondary' }}"
                         style="width:40px; height:40px;">
                        <i class="fas fa-bell text-white"></i>
                    </div>
                </div>

                <div class="flex-grow-1">

                    <div class="{{ $notif->status == 'unread' ? 'font-weight-bold text-dark' : 'text-gray-700' }}">
                        {{ $notif->pesan }}
                    </div>

                    <div class="small mt-1 d-flex flex-wrap">
                        @if(!empty($notif->nama_cabang))
                            <span class="mr-3 text-primary">
                                <i class="fas fa-store mr-1"></i>
                                {{ $notif->nama_cabang }}
                            </span>
                        @endif

                        @if(!empty($notif->nama_produk))
                            <span class="mr-3 text-dark">
                                <i class="fas fa-box mr-1"></i>
                                {{ $notif->nama_produk }}
                            </span>
                        @endif

                        @if(isset($notif->stok) && isset($notif->stok_minimum))
                            <span class="text-warning">
                                Stok: {{ $notif->stok }} / Min: {{ $notif->stok_minimum }}
                            </span>
                        @endif
                    </div>

                    <div class="small text-muted mt-1">
                        <i class="fas fa-clock mr-1"></i>
                        {{ \Carbon\Carbon::parse($notif->created_at)->format('d M Y H:i') }}
                    </div>

                </div>

            </a>

        @empty

            <div class="text-center py-5 text-muted">
                <i class="fas fa-bell-slash fa-3x mb-3"></i>
                <h5>Tidak ada notifikasi</h5>
            </div>

        @endforelse

    </div>

    @if($dataNotifikasi->hasPages())
        <div class="card-footer bg-white d-flex justify-content-center">
            {{ $dataNotifikasi->links() }}
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
@endpush