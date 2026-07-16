// =======================================
// GLOBAL
// =======================================
let daftarProduk = [];

// ambil base url dari blade (WAJIB ADA di view)
const BASE_URL = window.BASE_URL || '';

// =======================================
// FORMAT RUPIAH
// =======================================
function formatRupiah(angka) {
    if (isNaN(angka)) return 'Rp 0,-';
    return 'Rp ' + Number(angka).toLocaleString('id-ID') + ',-';
}

// =======================================
// UPDATE TABEL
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
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    $("#totalBayar").text(formatRupiah(total));
}

// =======================================
// HAPUS ITEM
// =======================================
function hapusItem(index) {
    daftarProduk.splice(index, 1);
    updateTabel();
}

// =======================================
// READY
// =======================================
$(document).ready(function () {

    console.log("pembelian.js loaded");

    // ===================================
    // AUTO HARGA
    // ===================================
    $("#kode_produk").on("change", function () {
        const harga = $(this).find(':selected').data('harga');
        $("#harga_beli").val(harga || 0);
    });

    // ===================================
    // SUPPLIER CHANGE (INI FIX UTAMA)
    // ===================================
    $(document).on("change", "#supplier", function () {

        let id_supplier = $(this).val();

        console.log("SUPPLIER CHANGE:", id_supplier);

        // reset
        $("#kode_produk").html('<option>Loading...</option>');
        $("#harga_beli").val("");
        daftarProduk = [];
        updateTabel();

        if (!id_supplier) {
            $("#kode_produk").html('<option value="">-- Pilih Produk --</option>');
            return;
        }

        $.ajax({
            url: BASE_URL + '/pembelian/produk-supplier/' + id_supplier,
            type: 'GET',

            success: function (response) {

                console.log("PRODUK RESPONSE:", response);

                let option = '<option value="">-- Pilih Produk --</option>';

                response.forEach(item => {
                    option += `
                        <option value="${item.kode_produk}"
                            data-harga="${item.harga_beli}">
                            ${item.nama_produk}
                        </option>
                    `;
                });

                $("#kode_produk").html(option);
            },

            error: function (xhr) {
                console.log("ERROR AJAX:", xhr.responseText);
                alert("Gagal ambil produk supplier");
            }
        });
    });

    // ===================================
    // TAMBAH PRODUK
    // ===================================
    $("#formTambahProduk").on("submit", function (e) {
        e.preventDefault();

        const kode = $("#kode_produk").val();
        const nama = $("#kode_produk option:selected").text();
        const jumlah = parseInt($("#jumlah").val());
        const harga = parseFloat($("#harga_beli").val());

        if (!kode) return alert("Pilih produk!");
        if (!jumlah || jumlah < 1) return alert("Jumlah tidak valid!");
        if (isNaN(harga)) return alert("Harga tidak valid!");

        const index = daftarProduk.findIndex(i => i.kode === kode);

        if (index !== -1) {
            daftarProduk[index].jumlah += jumlah;
        } else {
            daftarProduk.push({ kode, nama, jumlah, harga });
        }

        updateTabel();
        this.reset();
    });

    

    // ===================================
    // SIMPAN
    // ===================================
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
        produk: daftarProduk.map(i => ({
            kode: i.kode,
            jumlah: i.jumlah,
            harga_beli: i.harga
        }))
    };
    

    $.ajax({
        url: STORE_URL,
        type: "POST",
        dataType: "json",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: payload,

        success: function (res) {
            console.log("SUCCESS:", res);
            alert("Berhasil simpan!");
            location.reload();
        },

        error: function (xhr) {
            console.log("ERROR STATUS:", xhr.status);
            console.log("ERROR RESPONSE:", xhr.responseText);

            let msg = "Gagal simpan transaksi";

            try {
                const res = JSON.parse(xhr.responseText);
                msg = res.message || msg;
            } catch (e) {}

            alert(msg);
        }
    });
});
});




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

                        <td>
                            ${item.nama_produk}
                        </td>

                        <td>
                            ${item.jumlah}
                        </td>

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
                    <td colspan="5"
                        class="text-center text-muted">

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
        let htmlRetur = '';

        if (res.retur && res.retur.length > 0) {

            res.retur.forEach(item => {

                let badge = '';

                switch (item.status) {

                    case 'menunggu':
                        badge =
                            '<span class="badge badge-warning">Menunggu</span>';
                        break;

                    case 'diganti':
                        badge =
                            '<span class="badge badge-success">Diganti</span>';
                        break;

                    case 'refund':
                        badge =
                            '<span class="badge badge-info">Refund</span>';
                        break;

                    case 'ditolak':
                        badge =
                            '<span class="badge badge-danger">Ditolak</span>';
                        break;

                    default:
                        badge = '-';
                }

                const disableSelect =
                    item.status !== 'menunggu'
                    ? 'disabled'
                    : '';

                htmlRetur += `
                    <tr>

                        <td>
                            RTR-${item.id_retur}
                        </td>

                        <td>
                            ${item.tanggal_retur}
                        </td>

                        <td>
                            Rp ${Number(item.total_retur)
                                .toLocaleString('id-ID')}
                        </td>

                        <td>
                            ${badge}
                        </td>

                        <td>
                            ${item.keterangan ?? '-'}
                        </td>

                        <td>

                            <select
                                class="form-control form-control-sm status-retur"
                                data-id="${item.id_retur}"
                                ${disableSelect}>

                                <option value="menunggu"
                                    ${item.status === 'menunggu'
                                        ? 'selected'
                                        : ''}>
                                    Menunggu
                                </option>

                                <option value="diganti"
                                    ${item.status === 'diganti'
                                        ? 'selected'
                                        : ''}>
                                    Diganti Barang
                                </option>

                                <option value="refund"
                                    ${item.status === 'refund'
                                        ? 'selected'
                                        : ''}>
                                    Refund
                                </option>

                                <option value="ditolak"
                                    ${item.status === 'ditolak'
                                        ? 'selected'
                                        : ''}>
                                    Ditolak
                                </option>
                            </select>

                        </td>

                    </tr>
                `;
            });

        } else {

            htmlRetur = `
                <tr>
                    <td colspan="6"
                        class="text-center text-muted">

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
// UPDATE STATUS RETUR
// =======================================
$(document).on(
    'change',
    '.status-retur',
    function () {

        let idRetur = $(this).data('id');
        let status  = $(this).val();

        if (!confirm(
            'Ubah status retur menjadi ' +
            status +
            ' ?'
        )) {
            return;
        }

        $.ajax({

            url:
                '/superadmin/pembelian/retur/' +
                idRetur +
                '/status',

            type: 'POST',

            data: {
                _token:
                    $('meta[name="csrf-token"]')
                    .attr('content'),

                status: status
            },

            success: function () {

                alert(
                    'Status retur berhasil diperbarui'
                );

                location.reload();
            },

            error: function (xhr) {

                console.log(
                    xhr.responseText
                );

                alert(
                    'Gagal update status'
                );
            }
        });

    }
);








// =====================================================================================================================
// =====================================================================================================================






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
        let produk = [];

        $('#tabelEditPembelian tbody tr').each(function () {
            produk.push({
                kode_produk: $(this).find('td:eq(0)').text(),
                jumlah: parseInt($(this).find('.qty').val()),
                harga_beli: parseInt($(this).find('.qty').data('harga')) // 🔥 WAJIB
            });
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


// =======================================
// RETURN BUTTON (AMBIL DATA REAL)
// =======================================
$(document).on('click', '.btn-return', function (e) {
    e.preventDefault();

    let id = $(this).data('id');

    $("#return_id_pembelian").val(id);

    $.ajax({
        url: BASE_URL + '/' + id,
        type: "GET",
        success: function (res) {

            console.log("DETAIL RESPONSE:", res.detail);
            document.activeElement.blur(); 

            $("#return_kode_pembelian").val(res.kode_transaksi);
            $("#return_tgl_pembelian").val(res.tgl_pembelian);
            $("#return_supplier").val(res.supplier);

            let html = '';

            res.detail.forEach(item => {

                let maxReturn = parseInt(item.jumlah) - parseInt(item.returned ?? 0);

                html += `
                <tr data-id="${parseInt(item.id_produk)}">
                    <td>
                        <input type="checkbox" class="pilih-return">
                    </td>
                    <td>${item.kode_produk}</td>
                    <td>${item.nama_produk}</td>
                    <td>${item.jumlah}</td>
                    <td>${item.returned ?? 0}</td>
                    <td>
                        <input type="number"
                            class="form-control qty-return"
                            min="0"
                            max="${maxReturn}"
                            value="0"
                            data-harga="${parseFloat(item.harga)}">
                    </td>
                    <td>Rp ${Number(item.harga).toLocaleString('id-ID')}</td>
                    <td class="subtotal-return">Rp 0</td>
                </tr>
                `;
            });

            $("#tabelReturnPembelian tbody").html(html);
            $("#totalReturnPembelian").text("Rp 0");

            $("#modalReturnPembelian").modal('show');
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            Swal.fire('Error', 'Gagal ambil data pembelian', 'error');
        }
    });
});


// =======================================
// HITUNG SUBTOTAL + VALIDASI MAX
// =======================================
$(document).on('input', '.qty-return', function () {

    let row = $(this).closest('tr');

    let qty = parseInt($(this).val()) || 0;
    let harga = parseInt($(this).data('harga'));
    let max = parseInt($(this).attr('max'));

    // 🔥 limit max
    if (qty > max) {
        qty = max;
        $(this).val(max);
    }

    // 🔥 auto checkbox
    if (qty > 0) {
        row.find('.pilih-return').prop('checked', true);
    } else {
        row.find('.pilih-return').prop('checked', false);
    }

    // subtotal
    let subtotal = qty * harga;

    row.find('.subtotal-return')
        .text("Rp " + subtotal.toLocaleString('id-ID'));

    // total
    let total = 0;

    $('#tabelReturnPembelian tbody tr').each(function () {

        let sub = $(this)
            .find('.subtotal-return')
            .text()
            .replace(/[^0-9]/g, '');

        total += parseInt(sub) || 0;
    });

    $("#totalReturnPembelian")
        .text("Rp " + total.toLocaleString('id-ID'));
});


// =======================================
// SIMPAN RETURN BUTTON 
// =======================================


$(document).on('click', '#btnSimpanReturnPembelian', function () {

    let id_pembelian = $("#return_id_pembelian").val();
    let tanggal = new Date().toISOString().slice(0, 10);
    let keterangan = $("#return_alasan").val();

    let produk = [];

    $("#tabelReturnPembelian tbody tr").each(function () {

        let row = $(this);

        let checkbox = row.find('.pilih-return');
        let qty = parseInt(row.find('.qty-return').val()) || 0;

        // ambil id_produk dari TR (INI FIX UTAMA)
        let id_produk_raw = row.attr('data-id');
        let id_produk = parseInt(id_produk_raw);

        // ambil harga
        let harga = parseFloat(row.find('.qty-return').data('harga'));

        // DEBUG (hapus nanti kalau sudah stabil)
        console.log("ROW ID:", id_produk_raw, "PARSED:", id_produk);

        // validasi aman
        if (!checkbox.is(':checked')) return;
        if (!qty || qty <= 0) return;
        if (isNaN(id_produk)) {
            console.log("❌ ID PRODUK INVALID DI ROW:", row);
            return;
        }

        produk.push({
            id_produk: id_produk,
            jumlah: qty,
            harga: harga
        });
    });

    console.log("📦 DATA KIRIM:", produk);

    if (produk.length === 0) {
        Swal.fire('Error', 'Tidak ada produk dipilih', 'error');
        return;
    }

    $.ajax({
        url: URL_RETURN_STORE,
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            id_pembelian: id_pembelian,
            tanggal_retur: tanggal,
            keterangan: keterangan,
            produk: produk
        },
        success: function (res) {
            Swal.fire('Sukses', res.message, 'success');
            $("#modalReturnPembelian").modal('hide');
            location.reload();
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            Swal.fire(
                'Error',
                xhr.responseJSON?.message ?? 'Gagal simpan return',
                'error'
            );
        }
    });
});