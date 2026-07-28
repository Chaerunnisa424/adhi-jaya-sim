@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Edit Pengeluaran')

@section('content')

    <!-- PAGE HEADER -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Edit Pengeluaran
        </h1>

        <a href="{{ route('superadmin.pengeluaran.index') }}"
           class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <!-- FORM CARD -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Edit Pengeluaran
            </h6>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route(auth()->user()->role === 'Super Admin' ? 'superadmin.pengeluaran.update' : 'admin.pengeluaran.update', $pengeluaran->id_pengeluaran) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- TANGGAL -->
                    <div class="form-group col-md-6">
                        <label>Tanggal</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="date"
                                   name="tgl_pengeluaran"
                                   class="form-control"
                                   value="{{ old('tgl_pengeluaran', $pengeluaran->tgl_pengeluaran) }}"
                                   required>
                        </div>
                    </div>

                    <!-- KATEGORI -->
                    <div class="form-group col-md-6">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="operasional" {{ old('kategori', $pengeluaran->kategori) == 'operasional' ? 'selected' : '' }}>Operasional</option>
                            <option value="gaji" {{ old('kategori', $pengeluaran->kategori) == 'gaji' ? 'selected' : '' }}>Gaji</option>
                            <option value="listrik" {{ old('kategori', $pengeluaran->kategori) == 'listrik' ? 'selected' : '' }}>Listrik / Internet</option>
                            <option value="pembelian" {{ old('kategori', $pengeluaran->kategori) == 'pembelian' ? 'selected' : '' }}>Pembelian Barang</option>
                            <option value="atk" {{ old('kategori', $pengeluaran->kategori) == 'atk' ? 'selected' : '' }}>ATK</option>
                            <option value="uang_makan" {{ old('kategori', $pengeluaran->kategori) == 'uang_makan' ? 'selected' : '' }}>Uang Makan</option>
                            <option value="transport" {{ old('kategori', $pengeluaran->kategori) == 'transport' ? 'selected' : '' }}>Transport</option>
                            <option value="lainnya" {{ old('kategori', $pengeluaran->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                </div>

                <div class="row">

                    <!-- NOMINAL -->
                    <div class="form-group col-md-6">
                        <label>Nominal</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number"
                                   name="nominal"
                                   class="form-control"
                                   value="{{ old('nominal', $pengeluaran->nominal) }}"
                                   required>
                        </div>
                    </div>

                    @if(auth()->user()->role === 'Super Admin')
                    <!-- CABANG (INFO SAJA, TIDAK DIUBAH) -->
                    <div class="form-group col-md-6">
                        <label>Cabang</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pengeluaran->cabang->nama_cabang ?? '-' }}"
                               disabled>
                    </div>
                    @endif

                </div>

                <!-- KETERANGAN -->
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="4"
                              required>{{ old('keterangan', $pengeluaran->keterangan) }}</textarea>
                </div>

                <hr>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Update
                </button>

                <a href="{{ route(auth()->user()->role === 'Super Admin' ? 'superadmin.pengeluaran.index' : 'admin.pengeluaran.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>

            </form>

        </div>
    </div>

@endsection