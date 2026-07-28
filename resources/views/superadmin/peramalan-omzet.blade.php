{{--
    resources/views/superadmin/peramalan-omzet.blade.php

    Sesuaikan lagi 2 hal ini dengan project kamu:
    1. Nama layout di @extends() di bawah -- saya asumsikan
       resources/views/layouts/superadmin.blade.php
    2. Nama route di route('...') -- saya asumsikan:
         - superadmin.peramalan-omzet.index   (GET halaman ini)
         - superadmin.peramalan-omzet.predict (POST prediksi baru)
       Controller cukup kirim variable $forecast (koleksi riwayat
       hasil peramalan, urut terbaru dulu).
--}}

@extends('layouts.superadmin')

@section('title', 'Peramalan Omzet - Adhi Jaya Tani')

@section('content')

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
                Peramalan Omzet
            </h1>
            <p class="mb-0 text-gray-600">
                Peramalan omzet mingguan berdasarkan tanggal mulai minggu,
                menggunakan model regresi linear (tren waktu + dummy periode).
            </p>
        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- FILTER -->
    <div class="card shadow mb-4 border-0 card-header-transaksi">

        <div class="card-body">

            <h5 class="font-weight-bold text-primary mb-4">
                <i class="fas fa-filter mr-1"></i>
                Filter Peramalan
            </h5>

            <form id="formPeramalanOmzet">

                @csrf

                <div class="form-row align-items-start">

                    <!-- TANGGAL MULAI MINGGU -->
                    <div class="form-group col-md-4">
                        <label class="font-weight-bold">
                            Minggu yang Diramalkan (Tanggal Mulai)
                        </label>
                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               class="form-control shadow-sm"
                               required>
                        <small class="text-muted d-block mt-1" id="previewRentangMinggu">
                            Hasil adalah perkiraan omzet untuk 1 minggu (7 hari) sejak tanggal ini.
                        </small>
                    </div>

                    <!-- BUTTON -->
                    <div class="form-group col-md-2">
                        <label class="text-white d-block">.</label>
                        <button type="submit"
                                id="btnPeramalan"
                                class="btn btn-primary btn-block shadow-sm">
                            <i class="fas fa-chart-line mr-1"></i>
                            Ramalkan
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- HASIL -->
    <div class="card shadow mb-4 border-0">

        <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-chart-bar mr-1"></i>
                Hasil Peramalan Omzet
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Minggu yang Diramalkan</th>
                            <th>Tahun Periode</th>
                            <th>Prediksi Omzet (1 Minggu)</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($forecast as $i => $f)
                            @php
                                $mulai = \Carbon\Carbon::parse($f->tanggal_mulai);
                                $selesai = $mulai->copy()->addDays(6);
                            @endphp
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>
                                    {{ $mulai->format('d M Y') }} &ndash; {{ $selesai->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    @if($f->periode == 1)
                                        <span class="badge badge-info p-2">2026</span>
                                    @else
                                        <span class="badge badge-secondary p-2">2025</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-success p-2">
                                        Rp {{ number_format($f->hasil_prediksi, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($f->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada hasil peramalan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>

function formatTanggalID(date) {
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

function updatePreviewRentangMinggu() {
    let val = $('#tanggal_mulai').val();
    if (!val) return;
    let mulai = new Date(val + 'T00:00:00');
    let selesai = new Date(mulai);
    selesai.setDate(mulai.getDate() + 6);
    $('#previewRentangMinggu').text(
        'Akan meramalkan omzet untuk minggu ' + formatTanggalID(mulai) + ' – ' + formatTanggalID(selesai)
    );
}

$(document).ready(function () {

    // Default tanggal mulai = Senin minggu depan (opsional, boleh dihapus)
    let today = new Date();
    let day = today.getDay();
    let diffToNextMonday = (8 - day) % 7 || 7;
    let nextMonday = new Date(today);
    nextMonday.setDate(today.getDate() + diffToNextMonday);
    $('#tanggal_mulai').val(nextMonday.toISOString().split('T')[0]);
    updatePreviewRentangMinggu();

});

$('#tanggal_mulai').on('change', updatePreviewRentangMinggu);

$('#formPeramalanOmzet').submit(function (e) {

    e.preventDefault();

    $.ajax({

        url: "{{ route('superadmin.peramalan-omzet.predict') }}",
        type: "POST",
        data: $(this).serialize(),

        beforeSend: function () {
            $('#btnPeramalan')
                .prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
        },

        success: function (response) {
            let formatted = 'Rp ' + Number(response.prediksi_omzet).toLocaleString('id-ID');
            let tanggalMulai = new Date($('#tanggal_mulai').val() + 'T00:00:00');
            let tanggalSelesai = new Date(tanggalMulai);
            tanggalSelesai.setDate(tanggalMulai.getDate() + 6);
            alert(
                'Peramalan berhasil\n\n' +
                'Minggu: ' + formatTanggalID(tanggalMulai) + ' – ' + formatTanggalID(tanggalSelesai) + '\n' +
                'Prediksi Omzet (1 minggu): ' + formatted
            );
            location.reload();
        },

        error: function (xhr) {
            console.log(xhr.responseText);
            let pesan = 'Gagal melakukan peramalan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                pesan += '\n\n' + xhr.responseJSON.message;
            }
            alert(pesan);
        },

        complete: function () {
            $('#btnPeramalan')
                .prop('disabled', false)
                .html('<i class="fas fa-chart-line mr-1"></i> Ramalkan');
        }

    });

});

</script>
@endpush