// =======================================
// GLOBAL
// =======================================
let daftarProduk = [];
let daftarProdukEdit = [];

// =======================================
// FORMAT RUPIAH
// =======================================
function formatRupiah(angka) {
    if (isNaN(angka)) return 'Rp 0,-';
    return 'Rp ' + Number(angka).toLocaleString('id-ID') + ',-';
}

// =======================================
// UPDATE TABEL TAMBAH
// =======================================
function updateTabel() {
    const tbody = document.querySelector("#tabelTransaksi tbody");
    if (!tbody) return;

    tbody.innerHTML = "";
    let total = 0;

    daftarProduk.forEach((item, index) => {
        const subtotal = item.jumlah * item.harga;
        total += subtotal;

        tbody.innerHTML += `
            <tr>
                <td>${item.kode}</td>
                <td>${item.nama}</td>
                <td>${item.jumlah}</td>
                <td>${formatRupiah(item.harga)}</td>
                <td>${formatRupiah(subtotal)}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="hapusItem(${index})">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    $("#totalBayar").text(formatRupiah(total));
}

function hapusItem(index) {
    daftarProduk.splice(index, 1);
    updateTabel();
}

// =======================================
// RESET FORM SETELAH SIMPAN
// Dipanggil setelah simpan sukses.
// Tujuannya: TETAP di halaman create (tidak reload / redirect),
// tapi form dikosongkan lagi supaya siap untuk transaksi berikutnya
// dan tidak terjadi duplikat input (khususnya id_po dari PO).
// =======================================
function resetFormPembelian() {

    // kosongkan daftar produk & tabel tambah
    daftarProduk = [];
    updateTabel();

    // reset input header transaksi
    $("#tgl_transaksi").val("");
    $("#supplier").val("").trigger("change");
    $("#catatan_transaksi").val("");
    $("#kode_produk").html('<option value="">-- Pilih Produk --</option>').trigger('change');
    $("#harga_beli").val("");
    $("#jumlah").val("");

    // PENTING: kosongkan id_po supaya submit berikutnya
    // tidak ikut mengirim id_po yang sudah tercatat sebelumnya
    if ($("#id_po").length) {
        $("#id_po").val("");
    }

    // kalau ada blok info "Pembelian ini dari PO ..." di halaman, sembunyikan
    if ($("#infoPrefillPO").length) {
        $("#infoPrefillPO").addClass("d-none");
    }

    // minta kode transaksi preview yang baru dari server (GET halaman create),
    // supaya nomor urut yang tampil tidak sama dengan kode yang barusan tersimpan.
    // Kalau CREATE_URL belum didefinisikan di blade, baris ini otomatis di-skip.
    if (typeof CREATE_URL !== "undefined") {
        $.get(CREATE_URL)
            .done(function (html) {
                const kodeBaru = $(html).find("#kode_transaksi").val();
                if (kodeBaru) {
                    $("#kode_transaksi").val(kodeBaru);
                }
            })
            .fail(function () {
                // silent fail, tidak mempengaruhi validitas simpan berikutnya
            });
    }
}

// =======================================
// READY
// =======================================
$(document).ready(function () {

    // =========================
    // FILTER PRODUK BERDASARKAN SUPPLIER
    // =========================
    $("#supplier").on("change", function () {

        let id_supplier = $(this).val();

        $("#kode_produk").html(
            '<option value="">Loading...</option>'
        ).trigger('change');

        if (!id_supplier) {

            $("#kode_produk").html(
                '<option value="">-- Pilih Produk --</option>'
            ).trigger('change');

            return;
        }

        // PENTING: pakai BASE_URL (didefinisikan per-role di blade:
        // "/admin" untuk Admin, "/superadmin" untuk Super Admin),
        // BUKAN di-hardcode ke satu role saja. Kalau di-hardcode,
        // request dari role lain akan salah target route dan gagal,
        // sehingga dropdown produk tidak pernah terisi.
        $.ajax({
            url: BASE_URL + '/pembelian/produk-supplier/' + id_supplier,
            type: 'GET',

            success: function (response) {

                let option =
                    '<option value="">-- Pilih Produk --</option>';

                $.each(response, function (i, item) {

                    option += `
                        <option
                            value="${item.kode_produk}"
                            data-harga="${item.harga_beli}">
                            ${item.kode_produk} - ${item.nama_produk}
                        </option>
                    `;
                });

                $("#kode_produk").html(option);

                // PENTING: #kode_produk sudah di-init sebagai select2.
                // Select2 membungkus <select> asli dan menyimpan cache
                // tampilannya sendiri saat pertama kali di-init. Mengubah
                // isi <select> asli lewat .html() TIDAK otomatis membuat
                // select2 membaca ulang optionnya — makanya select2 tetap
                // menampilkan "No results found" walau AJAX & <select>
                // aslinya sudah berhasil terisi. .trigger('change') di
                // sini memaksa select2 membaca ulang daftar option barunya.
                $("#kode_produk").trigger('change');

            },

            error: function () {

                alert("Gagal mengambil data produk");

                $("#kode_produk").html(
                    '<option value="">-- Pilih Produk --</option>'
                ).trigger('change');

            }
        });

    });

    // =========================
    // AUTO HARGA
    // =========================
    $("#kode_produk").on("change", function () {

        const harga =
            $(this)
            .find(":selected")
            .data("harga");

        $("#harga_beli").val(harga || 0);

    });

    // =========================
    // TAMBAH PRODUK
    // =========================
    $("#formTambahProduk").on("submit", function (e) {

        e.preventDefault();

        const kode =
            $("#kode_produk").val();

        const nama =
            $("#kode_produk option:selected")
            .text()
            .split(" - ")[1];

        const jumlah =
            parseInt($("#jumlah").val());

        const harga =
            parseFloat($("#harga_beli").val());

        if (!kode)
            return alert("Pilih produk!");

        if (!jumlah || jumlah < 1)
            return alert("Jumlah tidak valid!");

        if (isNaN(harga) || harga < 0)
            return alert("Harga tidak valid!");

        const index =
            daftarProduk.findIndex(
                item => item.kode === kode
            );

        if (index !== -1) {

            daftarProduk[index].jumlah += jumlah;

        } else {

            daftarProduk.push({
                kode,
                nama,
                jumlah,
                harga
            });

        }

        updateTabel();

        this.reset();

        $("#harga_beli").val("");

    });


    // =========================
    // SIMPAN TRANSAKSI
    // =========================
    $("#btnSimpan").on("click", function () {

        if (daftarProduk.length === 0) {
            return alert("Tambahkan produk dulu!");
        }

        const payload = {
            kode_transaksi: $("#kode_transaksi").val(),
            tgl_transaksi: $("#tgl_transaksi").val(),
            supplier: $("#supplier").val(),
            catatan_transaksi: $("#catatan_transaksi").val(),
            id_cabang: $("#id_cabang").val(),
            id_po: $("#id_po").val() || null,   // pastikan ada input hidden #id_po di form
            produk: daftarProduk.map(item => ({
                kode: item.kode,
                jumlah: item.jumlah,
                harga_beli: item.harga
            }))
        };

        $.ajax({
            url: STORE_URL,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                kode_transaksi: payload.kode_transaksi,
                tgl_transaksi: payload.tgl_transaksi,
                supplier: payload.supplier,
                id_cabang: payload.id_cabang,
                id_po: payload.id_po,
                produk: payload.produk
            },

            success: function (res) {
                console.log(res);

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pembelian ' + (res.kode_transaksi ?? '') + ' berhasil disimpan.',
                    timer: 2000,
                    showConfirmButton: false
                });

                resetFormPembelian();
            },

            error: function (xhr) {
                console.error("ERROR:", xhr.responseText);

                let msg = "Gagal simpan";
                try {
                    let res = JSON.parse(xhr.responseText);
                    msg = res.message || msg;
                } catch (e) {}

                Swal.fire('Gagal', msg, 'error');
            }
        });
    });

}); // <-- PENUTUP $(document).ready() — sebelumnya hilang


// =======================================
// DETAIL BUTTON
// =======================================
$(document).on('click', '.btn-detail', function () {

    let id = $(this).data('id');

    // simpan untuk refresh nanti
    $("#modalDetailPembelian").attr(
        'data-pembelian',
        id
    );

    let url = BASE_URL + '/' + id;

    $.get(url)

    .done(function (res) {

        // =========================
        // INFO PEMBELIAN
        // =========================
        $("#d_kode_pembelian").text(
            res.kode_transaksi
        );

        $("#d_tanggal_pembelian").text(
            res.tgl_pembelian
        );

        $("#d_supplier").text(
            res.supplier ?? '-'
        );

        $("#d_total_pembelian").text(
            Number(res.total)
            .toLocaleString('id-ID')
        );

        // =========================
        // DETAIL PRODUK
        // =========================
        let htmlProduk = '';

        if (res.detail && res.detail.length > 0) {

            res.detail.forEach(item => {

                htmlProduk += `
                    <tr>
                        <td>${item.kode_produk}</td>
                        <td>${item.nama_produk}</td>
                        <td>${item.jumlah}</td>
                        <td>
                            Rp ${Number(item.harga)
                                .toLocaleString('id-ID')}
                        </td>
                        <td>
                            Rp ${Number(item.subtotal)
                                .toLocaleString('id-ID')}
                        </td>
                    </tr>
                `;
            });

        } else {

            htmlProduk = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Tidak ada detail produk
                    </td>
                </tr>
            `;
        }

        $("#tabelDetailPembelian")
            .html(htmlProduk);

        // =========================
        // RIWAYAT RETUR
        // =========================
        // NOTE: disamakan dengan alur di ReturPembelianController:
        //   menunggu   -> menunggu keputusan supplier (tidak ada aksi admin)
        //   disetujui  -> supplier sudah setuju kirim pengganti,
        //                 admin bisa konfirmasi "Barang Sampai" (diganti)
        //                 atau "Batalkan" (ditolak)
        //   diganti    -> selesai, stok sudah masuk lagi
        //   ditolak    -> retur batal / ditolak, stok sudah dikembalikan
        let htmlRetur = '';

        if (res.retur && res.retur.length > 0) {

            res.retur.forEach(item => {

                let badge = '';

                switch (item.status) {

                    case 'menunggu':
                        badge =
                            '<span class="badge badge-warning">Menunggu Supplier</span>';
                        break;

                    case 'disetujui':
                        badge =
                            '<span class="badge badge-primary">Disetujui, Tunggu Barang</span>';
                        break;

                    case 'diganti':
                        badge =
                            '<span class="badge badge-success">Selesai (Diganti)</span>';
                        break;

                    case 'ditolak':
                        badge =
                            '<span class="badge badge-danger">Ditolak</span>';
                        break;

                    default:
                        badge = '-';
                }

                let aksiRetur = '<span class="text-muted">-</span>';

                if (item.status === 'disetujui') {
                    aksiRetur = `
                        <button class="btn btn-success btn-sm btn-konfirmasi-retur" data-id="${item.id_retur}">
                            <i class="fas fa-check"></i> Barang Sampai
                        </button>
                        <button class="btn btn-outline-danger btn-sm btn-batal-retur" data-id="${item.id_retur}">
                            Batalkan
                        </button>
                    `;
                } else if (item.status === 'menunggu') {
                    aksiRetur = '<span class="text-muted small">Menunggu respons supplier</span>';
                }

                htmlRetur += `
                    <tr>
                        <td>RTR-${item.id_retur}</td>
                        <td>${item.tanggal_retur}</td>
                        <td>
                            Rp ${Number(item.total_retur)
                                .toLocaleString('id-ID')}
                        </td>
                        <td>${badge}</td>
                        <td>${item.keterangan ?? '-'}</td>
                        <td>${aksiRetur}</td>
                    </tr>
                `;
            });

        } else {

            htmlRetur = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada retur
                    </td>
                </tr>
            `;
        }

        $("#tabelReturPembelian")
            .html(htmlRetur);

        // =========================
        // SHOW MODAL
        // =========================
        $("#modalDetailPembelian")
            .modal('show');

    })

    .fail(function (xhr) {

        console.log(xhr.responseText);

        alert(
            "Gagal mengambil detail pembelian"
        );

    });

});


// =======================================
// UPDATE STATUS RETUR (tombol, bukan dropdown)
// Cocok dengan ReturPembelianController@updateStatus
// yang hanya menerima status: diganti | ditolak,
// dan hanya boleh dari status 'disetujui'.
// =======================================
$(document).on('click', '.btn-konfirmasi-retur', function () {

    let idRetur = $(this).data('id');

    if (!confirm('Konfirmasi barang pengganti sudah sampai fisik di cabang? Stok akan otomatis nambah.')) {
        return;
    }

    ubahStatusRetur(idRetur, 'diganti');
});

$(document).on('click', '.btn-batal-retur', function () {

    let idRetur = $(this).data('id');

    if (!confirm('Batalkan retur ini? Stok akan dikembalikan seperti retur ditolak.')) {
        return;
    }

    ubahStatusRetur(idRetur, 'ditolak');
});

function ubahStatusRetur(idRetur, status) {

    // PENTING: pakai BASE_URL dinamis (bukan hardcode "/superadmin"),
    // supaya tombol konfirmasi/batal retur ini juga berfungsi
    // saat dibuka dari halaman Admin.
    $.ajax({

        url: BASE_URL + '/retur/' + idRetur + '/status',

        type: 'POST',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            status: status
        },

        success: function (res) {

            alert(res.message ?? 'Status retur berhasil diperbarui');

            location.reload();
        },

        error: function (xhr) {

            console.log(xhr.responseText);

            let msg = 'Gagal update status';

            try {
                const res = JSON.parse(xhr.responseText);
                msg = res.message || msg;
            } catch (e) {}

            alert(msg);
        }
    });
}


// =======================================
// UPDATE TOTAL EDIT
// =======================================
$(document).on('input', '.qty', function () {

    let row = $(this).closest('tr');
    let qty = parseInt($(this).val()) || 0;
    let harga = parseInt($(this).data('harga'));

    let subtotal = qty * harga;
    row.find('.subtotal').text("Rp " + subtotal.toLocaleString('id-ID'));

    let total = 0;

    $('#tabelEditPembelian tbody tr').each(function () {
        let sub = $(this).find('.subtotal').text().replace(/[^0-9]/g, '');
        total += parseInt(sub) || 0;
    });

    $("#editTotalPembelian").text("Rp " + total.toLocaleString('id-ID'));
});


// =======================================
// HAPUS ROW EDIT
// =======================================
$(document).on('click', '.hapusRow', function () {
    $(this).closest('tr').remove();

    let total = 0;

    $('#tabelEditPembelian tbody tr').each(function () {
        let sub = $(this).find('.subtotal').text().replace(/[^0-9]/g, '');
        total += parseInt(sub) || 0;
    });

    $("#editTotalPembelian").text("Rp " + total.toLocaleString('id-ID'));
});


// =======================================
// UPDATE DATA
// =======================================
$('#btnUpdatePembelian').on('click', function () {

    let id = $("#edit_id_pembelian").val();
    let url = URL_UPDATE_PEMBELIAN.replace(':id', id);

    let detail = [];

    $('#tabelEditPembelian tbody tr').each(function () {
        detail.push({
            kode_produk: $(this).find('td:eq(0)').text(),
            jumlah: parseInt($(this).find('.qty').val()),
            harga_beli: parseInt($(this).find('.qty').data('harga'))
        });
    });

    $.ajax({
        url: url,
        type: 'PUT',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tgl_pembelian: $("#edit_tgl_pembelian").val(),
            supplier_id: $("#edit_supplier_id").val(),
            detail: detail
        },
        success: function () {
            Swal.fire('Berhasil', 'Data berhasil diupdate', 'success')
                .then(() => location.reload());
        },
        error: function () {
            Swal.fire('Gagal', 'Update gagal', 'error');
        }
    });
});