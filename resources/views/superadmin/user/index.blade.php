@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Data User')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari user..."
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

<!-- Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-users mr-2 text-primary"></i>
        Data User
    </h1>

    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#tambahUserModal">
        <i class="fas fa-plus mr-1"></i> Tambah User
    </button>

</div>

<!-- Card -->
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex align-items-center">
        <i class="fas fa-list-ul text-primary mr-2"></i>
        <h6 class="m-0 font-weight-bold text-primary">
            Daftar User
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Role</th>
                        <th>Cabang / Supplier</th>
                        <th>Status</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->nama_lengkap }}</td>
                        <td>{{ $item->username }}</td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>{{ $item->no_telp ?? '-' }}</td>
                        <td>{{ $item->role }}</td>

                        <td>
                            @if($item->role == 'Admin')
                                {{ optional($item->cabang)->nama_cabang ?? '-' }}
                            @elseif($item->role == 'Supplier')
                                {{ optional($item->supplierData)->nama_supplier ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'Aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <!-- Edit -->
                            <a href="javascript:void(0)"
                               class="btn btn-warning btn-sm text-white"
                               data-toggle="modal"
                               data-target="#editUser{{ $item->id_user }}"
                               title="Edit Data User">
                                <i class="fas fa-edit"></i>
                            </a>

                            <!-- NONAKTIF DAN AKTIF -->
                            @if($item->status == 'Aktif')
                            <form action="{{ route('superadmin.user.status', $item->id_user) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Nonaktifkan User"
                                        onclick="return confirm('Yakin ingin menonaktifkan user ini?')">
                                    <i class="fas fa-user-slash"></i>
                                </button>
                            </form>
                            @else
                            <form action="{{ route('superadmin.user.status', $item->id_user) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                        class="btn btn-success btn-sm"
                                        title="Aktifkan User"
                                        onclick="return confirm('Yakin ingin mengaktifkan user ini?')">
                                    <i class="fas fa-user-check"></i>
                                </button>
                            </form>
                            @endif

                            <!-- Delete -->
                            <form id="hapus-{{ $item->id_user }}"
                                  action="{{ route('superadmin.user.destroy', $item->id_user) }}"
                                  method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>

                    <!-- ================= EDIT MODAL ================= -->
                    <div class="modal fade" id="editUser{{ $item->id_user }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('superadmin.user.update', $item->id_user) }}"
                                  method="POST"
                                  onsubmit="return gabungNoTelpUser(this)">
                                @csrf
                                @method('PUT')

                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit User</h5>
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

                                        <!-- Nama Lengkap -->
                                        <div class="form-group">
                                            <label>Nama Lengkap</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nama_lengkap"
                                                       value="{{ $item->nama_lengkap }}" required>
                                            </div>
                                        </div>

                                        <!-- Username -->
                                        <div class="form-group">
                                            <label>Username</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="username"
                                                       value="{{ $item->username }}" required>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="form-group">
                                            <label>Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" class="form-control" name="email"
                                                       value="{{ $item->email }}" placeholder="Masukkan email">
                                            </div>
                                        </div>

                                        <!-- No. Telp (+62) — khusus Admin -->
                                        <div class="form-group noTelpEditField" style="display:none;">
                                            <label>No. Telp (WhatsApp)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone mr-1"></i> +62</span>
                                                </div>
                                                <input type="tel" class="form-control" name="no_telp"
                                                       placeholder="85xxxxxxxxxx" maxlength="14"
                                                       value="{{ preg_replace('/^(\+62|62|0)/', '', $item->no_telp ?? '') }}">
                                            </div>
                                        </div>

                                        <!-- Password -->
                                        <div class="form-group">
                                            <label>Password (Opsional)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                </div>
                                                <input type="password" class="form-control" name="password"
                                                       placeholder="Kosongkan jika tidak diubah">
                                            </div>
                                        </div>

                                        <!-- Role -->
                                        <div class="form-group">
                                            <label>Role</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                                </div>
                                                <select class="form-control roleEdit" name="role" required>
                                                    <option value="Admin" {{ $item->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="Supplier" {{ $item->role == 'Supplier' ? 'selected' : '' }}>Supplier</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Cabang (khusus Admin) -->
                                        <div class="form-group cabangEditField" style="display:none;">
                                            <label>Cabang</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                </div>
                                                <select class="form-control" name="id_cabang">
                                                    <option value="">-- Pilih Cabang --</option>
                                                    @foreach($cabang as $c)
                                                        <option value="{{ $c->id_cabang }}"
                                                            {{ $item->id_cabang == $c->id_cabang ? 'selected' : '' }}>
                                                            {{ $c->nama_cabang }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Supplier (khusus Supplier) -->
                                        <div class="form-group supplierEditField" style="display:none;">
                                            <label>Supplier</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-truck-loading"></i></span>
                                                </div>
                                                <select class="form-control" name="id_supplier">
                                                    <option value="">-- Pilih Supplier --</option>
                                                    @foreach($supplier as $s)
                                                        <option value="{{ $s->id_supplier }}"
                                                            {{ $item->id_supplier == $s->id_supplier ? 'selected' : '' }}>
                                                            {{ $s->nama_supplier }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-primary ml-auto">
                                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>


<!-- ================= TAMBAH USER ================= -->
<div class="modal fade" id="tambahUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('superadmin.user.store') }}"
              method="POST"
              onsubmit="return gabungNoTelpUser(this)">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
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

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" class="form-control" name="nama_lengkap"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label>Username</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                            </div>
                            <input type="text" class="form-control" name="username"
                                   placeholder="Masukkan username" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" class="form-control" name="email" placeholder="Masukkan email">
                        </div>
                    </div>

                    <!-- No. Telp (+62) — khusus Admin -->
                    <div class="form-group" id="noTelpFieldTambah" style="display:none;">
                        <label>No. Telp (WhatsApp)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone mr-1"></i> +62</span>
                            </div>
                            <input type="tel" class="form-control" name="no_telp"
                                   placeholder="85xxxxxxxxxx" maxlength="14">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" class="form-control" name="password"
                                   placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="form-group">
                        <label>Role</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                            </div>
                            <select class="form-control" name="role" id="roleTambah" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="Admin">Admin</option>
                                <option value="Supplier">Supplier</option>
                            </select>
                        </div>
                    </div>

                    <!-- Cabang (khusus Admin) -->
                    <div class="form-group" id="cabangFieldTambah" style="display:none;">
                        <label>Cabang</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                            </div>
                            <select class="form-control" name="id_cabang">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Supplier (khusus Supplier) -->
                    <div class="form-group" id="supplierFieldTambah" style="display:none;">
                        <label>Supplier</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-truck-loading"></i></span>
                            </div>
                            <select class="form-control" name="id_supplier">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($supplier as $s)
                                    <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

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
            var namaLengkap = $(this).find('td:eq(1)').text().toLowerCase();
            var username    = $(this).find('td:eq(2)').text().toLowerCase();
            var email       = $(this).find('td:eq(3)').text().toLowerCase();
            if (namaLengkap.indexOf(value) > -1 || username.indexOf(value) > -1 || email.indexOf(value) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});
</script>

<script>
function hapusUser(id) {
    Swal.fire({
        title: 'Hapus User?',
        text: 'Data tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('hapus-' + id).submit();
        }
    });
}
</script>

<!-- GABUNG NO TELP (SAFE VERSION - scoped ke form yang disubmit) -->
<script>
function gabungNoTelpUser(form) {
    try {
        var noTelpInput = form.querySelector('input[name="no_telp"]');
        if (!noTelpInput) return true;

        var angka = noTelpInput.value.trim();
        if (angka === '') return true;

        angka = angka.replace(/\D/g, '');
        if (angka.startsWith('62')) {
            angka = angka.substring(2);
        } else if (angka.startsWith('0')) {
            angka = angka.substring(1);
        }

        noTelpInput.value = angka;
        return true;
    } catch (err) {
        console.error('gabungNoTelpUser error:', err);
        return true;
    }
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function toggleRoleFields(roleSelect, cabangField, supplierField, noTelpField) {
        if (!roleSelect) return;
        var role = roleSelect.value;

        var cabangSelect   = cabangField ? cabangField.querySelector('select') : null;
        var supplierSelect = supplierField ? supplierField.querySelector('select') : null;

        if (cabangField) cabangField.style.display = 'none';
        if (supplierField) supplierField.style.display = 'none';
        if (noTelpField) noTelpField.style.display = 'none';

        if (cabangSelect)   { cabangSelect.disabled = true; cabangSelect.required = false; }
        if (supplierSelect) { supplierSelect.disabled = true; supplierSelect.required = false; }

        if (role === 'Admin') {
            if (cabangField) { cabangField.style.display = 'block'; if (cabangSelect) { cabangSelect.disabled = false; cabangSelect.required = true; } }
            if (noTelpField)  noTelpField.style.display = 'block';
        } else if (role === 'Supplier') {
            if (supplierField) { supplierField.style.display = 'block'; if (supplierSelect) { supplierSelect.disabled = false; supplierSelect.required = true; } }
        }
    }

    var roleTambah = document.getElementById('roleTambah');
    if (roleTambah) {
        toggleRoleFields(roleTambah, document.getElementById('cabangFieldTambah'), document.getElementById('supplierFieldTambah'), document.getElementById('noTelpFieldTambah'));
        roleTambah.addEventListener('change', function () {
            toggleRoleFields(this, document.getElementById('cabangFieldTambah'), document.getElementById('supplierFieldTambah'), document.getElementById('noTelpFieldTambah'));
        });
    }

    document.querySelectorAll('.modal').forEach(function (modal) {
        var role = modal.querySelector('.roleEdit');
        if (!role) return;
        var cabang = modal.querySelector('.cabangEditField');
        var supplier = modal.querySelector('.supplierEditField');
        var noTelp = modal.querySelector('.noTelpEditField');

        toggleRoleFields(role, cabang, supplier, noTelp);
        role.addEventListener('change', function () { toggleRoleFields(this, cabang, supplier, noTelp); });
        $(modal).on('shown.bs.modal', function () { toggleRoleFields(role, cabang, supplier, noTelp); });
    });
});
</script>
@endpush