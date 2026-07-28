@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Data Supplier')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari supplier..."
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

<!-- HEADER -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-truck-loading mr-2 text-primary"></i>
        Data Supplier
    </h1>

    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus fa-sm mr-2"></i> Tambah Supplier
    </button>

</div>

<!-- CARD -->
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-2"></i> Daftar Supplier
        </h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered text-left" id="dataTable">

                <thead class="thead-light">
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama Supplier</th>
                        <th>PIC</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Bank</th>
                        <th>No. Rekening</th>
                        <th class="text-center" style="width:100px;">Status</th>
                        <th class="text-center" style="width:110px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($supplier as $i => $item)
                    <tr class="{{ $item->deleted_at ? 'table-secondary text-muted' : '' }}">

                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->nama_supplier }}</td>
                        <td>{{ $item->nama_pic ?? '-' }}</td>
                        <td>{{ $item->no_telp }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->nama_bank ?? '-' }}</td>
                        <td>{{ $item->no_rekening ?? '-' }}</td>

                        <td class="text-center">
                            @if ($item->deleted_at)
                                <span class="badge badge-secondary">Nonaktif</span>
                            @else
                                <span class="badge badge-success">Aktif</span>
                            @endif
                        </td>

                        <td class="text-center">

                            @if (!$item->deleted_at)
                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#modalEdit{{ $item->id_supplier }}"
                                    title="Edit Supplier">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('superadmin.supplier.destroy', $item->id_supplier) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Nonaktifkan Supplier"
                                            onclick="return confirm('Yakin ingin menonaktifkan supplier ini?')">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('superadmin.supplier.restore', $item->id_supplier) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="btn btn-success btn-sm"
                                            title="Aktifkan Supplier"
                                            onclick="return confirm('Yakin ingin mengaktifkan supplier ini?')">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                </form>
                            @endif

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="fas fa-truck-loading mr-2"></i>
                            Belum ada data supplier.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>


<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('superadmin.supplier.store') }}"
              method="POST"
              onsubmit="return gabungNoTelp(this) && gabungBankLainnya(this)">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Supplier</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Gagal menyimpan:</strong>
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Nama Supplier -->
                    <div class="form-group">
                        <label>Nama Supplier</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-truck"></i></span>
                            </div>
                            <input type="text" name="nama_supplier" class="form-control"
                                   placeholder="Masukkan nama supplier" required>
                        </div>
                    </div>

                    <!-- Nama PIC -->
                    <div class="form-group">
                        <label>Nama PIC (Contact Person)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" name="nama_pic" class="form-control"
                                   placeholder="Nama staf/kontak yang bisa dihubungi">
                        </div>
                    </div>

                    <!-- Kontak (+62) -->
                    <div class="form-group">
                        <label>Kontak</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone mr-1"></i> +62</span>
                            </div>
                            <input type="tel"
                                   class="form-control no_telp_local"
                                   placeholder="85xxxxxxxxxx"
                                   pattern="8[0-9]{8,12}"
                                   maxlength="13"
                                   title="Masukkan nomor tanpa 0 di depan, contoh: 85123456789"
                                   required>
                            <input type="hidden" name="no_telp" class="no_telp_hidden">
                        </div>
                        <small class="form-text text-muted">Contoh: 85123456789 (tanpa angka 0 di depan)</small>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group">
                        <label>Alamat</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                            <textarea name="alamat" class="form-control" rows="3"
                                      placeholder="Masukkan alamat supplier" required></textarea>
                        </div>
                    </div>

                    <!-- Nama Bank -->
                    <div class="form-group">
                        <label>Nama Bank</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-university"></i></span>
                            </div>
                            <select name="nama_bank" class="form-control bank-select" required>
                                <option value="">-- Pilih Bank --</option>
                                <option value="BCA">BCA</option>
                                <option value="BRI">BRI</option>
                                <option value="BNI">BNI</option>
                                <option value="Mandiri">Mandiri</option>
                                <option value="BTN">BTN</option>
                                <option value="CIMB Niaga">CIMB Niaga</option>
                                <option value="Danamon">Danamon</option>
                                <option value="Permata">Permata Bank</option>
                                <option value="OCBC NISP">OCBC NISP</option>
                                <option value="Panin">Panin Bank</option>
                                <option value="Maybank">Maybank Indonesia</option>
                                <option value="BSI">BSI (Bank Syariah Indonesia)</option>
                                <option value="Mega">Bank Mega</option>
                                <option value="BJB">Bank BJB</option>
                                <option value="Sinarmas">Bank Sinarmas</option>
                                <option value="Bukopin">Bank Bukopin</option>
                                <option value="DBS">DBS Indonesia</option>
                                <option value="HSBC">HSBC Indonesia</option>
                                <option value="Jago">Bank Jago</option>
                                <option value="SeaBank">SeaBank</option>
                                <option value="__lainnya__">Lainnya...</option>
                            </select>
                        </div>

                        <div class="input-group mt-2 bank-lainnya-field" style="display:none;">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-pen"></i></span>
                            </div>
                            <input type="text" class="form-control bank-lainnya-input"
                                   placeholder="Tulis nama bank lainnya">
                        </div>
                    </div>

                    <!-- No Rekening -->
                    <div class="form-group">
                        <label>No. Rekening</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                            </div>
                            <input type="text" name="no_rekening" class="form-control"
                                   placeholder="Masukkan nomor rekening" required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


{{-- MODAL EDIT --}}
@php
    $daftarBankTetap = ['BCA','BRI','BNI','Mandiri','BTN','CIMB Niaga','Danamon','Permata','OCBC NISP','Panin','Maybank','BSI','Mega','BJB','Sinarmas','Bukopin','DBS','HSBC','Jago','SeaBank'];
@endphp

@foreach ($supplier as $item)

    @php
        $isLainnya = $item->nama_bank && !in_array($item->nama_bank, $daftarBankTetap);
    @endphp

    <div class="modal fade" id="modalEdit{{ $item->id_supplier }}" tabindex="-1">
        <div class="modal-dialog">

            <form action="{{ route('superadmin.supplier.update', $item->id_supplier) }}"
                  method="POST"
                  onsubmit="return gabungNoTelp(this) && gabungBankLainnya(this)">

                @csrf

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Supplier</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Gagal menyimpan:</strong>
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Nama Supplier -->
                        <div class="form-group">
                            <label>Nama Supplier</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-truck"></i></span>
                                </div>
                                <input type="text" name="nama_supplier"
                                       class="form-control @error('nama_supplier') is-invalid @enderror"
                                       value="{{ old('nama_supplier', $item->nama_supplier) }}" required>
                                @error('nama_supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Nama PIC -->
                        <div class="form-group">
                            <label>Nama PIC (Contact Person)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="nama_pic"
                                       class="form-control @error('nama_pic') is-invalid @enderror"
                                       value="{{ old('nama_pic', $item->nama_pic) }}"
                                       placeholder="Nama staf/kontak yang bisa dihubungi">
                                @error('nama_pic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kontak (+62) -->
                        <div class="form-group">
                            <label>Kontak</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone mr-1"></i> +62</span>
                                </div>
                                <input type="tel"
                                       class="form-control no_telp_local @error('no_telp') is-invalid @enderror"
                                       placeholder="85xxxxxxxxxx"
                                       pattern="8[0-9]{8,12}"
                                       maxlength="13"
                                       title="Masukkan nomor tanpa 0 di depan, contoh: 85123456789"
                                       value="{{ old('no_telp', preg_replace('/^(\+62|62|0)/', '', $item->no_telp)) }}"
                                       required>
                                <input type="hidden" name="no_telp" class="no_telp_hidden">
                                @error('no_telp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">Contoh: 85123456789 (tanpa angka 0 di depan)</small>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label>Alamat</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                </div>
                                <textarea name="alamat"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          rows="3" required>{{ old('alamat', $item->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Nama Bank -->
                        <div class="form-group">
                            <label>Nama Bank</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                </div>
                                <select name="nama_bank" class="form-control bank-select @error('nama_bank') is-invalid @enderror" required>
                                    <option value="">-- Pilih Bank --</option>
                                    @foreach($daftarBankTetap as $bank)
                                        <option value="{{ $bank }}" {{ old('nama_bank', $item->nama_bank) == $bank ? 'selected' : '' }}>
                                            {{ $bank }}
                                        </option>
                                    @endforeach
                                    <option value="__lainnya__" {{ $isLainnya ? 'selected' : '' }}>Lainnya...</option>
                                </select>
                                @error('nama_bank')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="input-group mt-2 bank-lainnya-field" style="{{ $isLainnya ? 'display:flex;' : 'display:none;' }}">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-pen"></i></span>
                                </div>
                                <input type="text" class="form-control bank-lainnya-input"
                                       value="{{ $isLainnya ? old('nama_bank', $item->nama_bank) : '' }}"
                                       placeholder="Tulis nama bank lainnya">
                            </div>
                        </div>

                        <!-- No Rekening -->
                        <div class="form-group">
                            <label>No. Rekening</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" name="no_rekening"
                                       class="form-control @error('no_rekening') is-invalid @enderror"
                                       value="{{ old('no_rekening', $item->no_rekening) }}" required>
                                @error('no_rekening')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary ml-auto">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

@endforeach

@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    $('#topbarSearch').on('keyup', function () {
        var value = $(this).val().toLowerCase();
        $('#dataTable tbody tr').each(function () {
            var namaSupplier = $(this).find('td:eq(1)').text().toLowerCase();
            if (namaSupplier.indexOf(value) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});
</script>

<script>
function hapusSupplier(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus supplier ini?',
        text: 'Data yang dihapus tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-primary mx-2 swal-btn',
            cancelButton: 'btn btn-primary mx-2 swal-btn'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Terhapus!',
                text: 'Supplier telah dihapus.',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: { confirmButton: 'btn btn-primary swal-btn' },
                buttonsStyling: false
            }).then(() => {
                document.getElementById('formHapus-' + id).submit();
            });
        }
    });
}
</script>

<script>
function gabungNoTelp(form) {
    var localInput  = form.querySelector('.no_telp_local');
    var hiddenInput = form.querySelector('.no_telp_hidden');

    if (!localInput || !hiddenInput) return true;

    var angka = localInput.value.replace(/[^0-9]/g, '');
    hiddenInput.value = '+62' + angka;

    return true;
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function initBankToggle(select) {
        var wrapper = select.closest('.form-group');
        var lainnyaField = wrapper.querySelector('.bank-lainnya-field');
        var lainnyaInput = wrapper.querySelector('.bank-lainnya-input');
        if (!lainnyaField || !lainnyaInput) return;

        function toggle() {
            if (select.value === '__lainnya__') {
                lainnyaField.style.display = 'flex';
                lainnyaInput.required = true;
            } else {
                lainnyaField.style.display = 'none';
                lainnyaInput.required = false;
                lainnyaInput.value = '';
            }
        }

        toggle();
        select.addEventListener('change', toggle);
    }

    document.querySelectorAll('.bank-select').forEach(initBankToggle);

});

function gabungBankLainnya(form) {
    var select = form.querySelector('.bank-select');
    if (!select) return true;

    if (select.value === '__lainnya__') {
        var input = form.querySelector('.bank-lainnya-input');
        var teks = input ? input.value.trim() : '';

        if (!teks) {
            alert('Silakan isi nama bank lainnya.');
            return false;
        }

        var opt = document.createElement('option');
        opt.value = teks;
        opt.selected = true;
        select.appendChild(opt);
    }

    return true;
}
</script>
@endpush