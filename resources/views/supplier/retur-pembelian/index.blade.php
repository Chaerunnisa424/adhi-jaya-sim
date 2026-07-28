@extends('layouts.supplier')

@section('title', 'Daftar Retur Masuk - ' . (Auth::user()->nama_lengkap ?? 'Supplier'))

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari..."
                aria-label="Search">

            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Daftar Retur Masuk
        </h1>
    </div>

    <!-- Alert sukses / error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Card Tabel -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-primary m-0">
                Semua Retur Pembelian
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal Retur</th>
                            <th>Cabang Asal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returList as $retur)
                            <tr>
                                <td>{{ $retur->kode_transaksi }}</td>
                                <td>{{ \Carbon\Carbon::parse($retur->created_at)->format('d M Y H:i') }}</td>
                                <td>{{ $retur->nama_cabang }}</td>
                                <td>
                                   @if($retur->status == 'menunggu')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($retur->status == 'disetujui')
                                        <span class="badge badge-success">Disetujui</span>
                                    @elseif($retur->status == 'diganti')
                                        <span class="badge badge-primary">Selesai (Diganti)</span>
                                    @elseif($retur->status == 'ditolak')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($retur->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('supplier.retur-pembelian.show', $retur->id_retur) }}"
                                       class="btn btn-sm btn-outline-primary mb-1"
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($retur->status == 'menunggu')
                                        <form action="{{ route('supplier.retur-pembelian.setuju', $retur->id_retur) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Setujui retur untuk {{ $retur->kode_transaksi }}? Pastikan Anda siap mengirim barang pengganti.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success mb-1" title="Setuju">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('supplier.retur-pembelian.tolak', $retur->id_retur) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Tolak retur untuk {{ $retur->kode_transaksi }}? Stok akan dikembalikan ke cabang.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger mb-1" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada retur pembelian masuk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing
                    {{ $returList->firstItem() ?? 0 }}
                    to
                    {{ $returList->lastItem() ?? 0 }}
                    of
                    {{ $returList->total() ?? 0 }}
                    entries
                </div>

                <nav>
                    {{ $returList->appends(request()->query())->links() }}
                </nav>
            </div>
        </div>
    </div>

@endsection