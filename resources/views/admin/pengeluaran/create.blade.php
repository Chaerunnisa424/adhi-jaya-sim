@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Tambah Pengeluaran')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-money-check-alt mr-2"></i> Tambah Pengeluaran
    </h1>

    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">

        <form action="{{ route('admin.pengeluaran.store') }}" method="POST">
            @csrf

            <div class="form-row">

                <div class="form-group col-md-3">
                    <label for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                    <input type="text" class="form-control bg-light" value="{{ date('Y-m-d') }}" disabled>
                    <input type="hidden" name="tgl_pengeluaran" value="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group col-md-6 col-lg-4">
                    <label><strong>Kategori</strong></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-list"></i></span>
                        </div>
                        <select name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @if(auth()->user()->role === 'Super Admin')
                                <option value="gaji">Gaji Karyawan</option>
                                <option value="listrik">Listrik / Internet</option>
                                <option value="sewa">Sewa</option>
                                <option value="operasional">Operasional</option>
                                <option value="lainnya">Lainnya</option>
                            @else
                                <option value="operasional">Operasional</option>
                                <option value="atk">ATK</option>
                                <option value="uang_makan">Uang Makan</option>
                                <option value="transport">Transport</option>
                                <option value="lainnya">Lainnya</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-4">
                    <label><strong>Nominal (Rp)</strong></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                        </div>
                        <input type="text" name="nominal_display" id="nominal" class="form-control"
                            placeholder="0" autocomplete="off">
                        <input type="hidden" name="nominal" id="nominal_raw">
                    </div>
                </div>

            </div>

            @if(auth()->user()->role === 'Super Admin')
            <div class="form-row">
                <div class="form-group col-md-6 col-lg-4">
                    <label><strong>Cabang</strong></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                        </div>
                        <select name="id_cabang" class="form-control">
                            <option value="">Pilih Cabang</option>
                            @foreach($cabang as $c)
                                <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif

            <div class="form-group">
                <label><strong>Keterangan</strong></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                    </div>
                    <textarea name="keterangan" class="form-control" rows="3"
                        placeholder="Tuliskan keterangan pengeluaran..." required></textarea>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-primary shadow-sm px-4">
                    <i class="fas fa-save mr-1"></i> Simpan Data
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('nominal').addEventListener('input', function (e) {
    let value = this.value.replace(/\D/g, '');

    if (!value) {
        document.getElementById('nominal_raw').value = '';
        this.value = '';
        return;
    }

    document.getElementById('nominal_raw').value = value;
    this.value = new Intl.NumberFormat('id-ID').format(value);
});
</script>
@endpush