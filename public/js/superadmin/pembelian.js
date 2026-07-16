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
        );

        if (!id_supplier) {

            $("#kode_produk").html(
                '<option value="">-- Pilih Produk --</option>'
            );

            return;
        }

        $.ajax({
            url: '/superadmin/pembelian/produk-supplier/' + id_supplier,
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

            },

            error: function () {

                alert("Gagal mengambil data produk");

                $("#kode_produk").html(
                    '<option value="">-- Pilih Produk --</option>'
                );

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
                produk: payload.produk
            },

            success: function (res) {
                console.log(res);
                alert('Berhasil simpan!');
                location.reload();
            },

            error: function (xhr) {
                console.error("ERROR:", xhr.responseText);

                let msg = "Gagal simpan";
                try {
                    let res = JSON.parse(xhr.responseText);
                    msg = res.message || msg;
                } catch(e){}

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







// // =======================================
// // RETURN BUTTON (AMBIL DATA REAL)
// // =======================================
// $(document).on('click', '.btn-return', function (e) {
//     e.preventDefault();

//     let id = $(this).data('id');

//     $("#return_id_pembelian").val(id);
    

//     $.get(`/superadmin/pembelian/${id}`, function (res) {

//         console.log("DETAIL:", res.detail); // optional, lihat semua data

//         $("#return_kode_pembelian").val(res.kode_transaksi ?? '-');
//         $("#return_tgl_pembelian").val(res.tgl_pembelian ?? '-');
//         $("#return_supplier").val(res.supplier ?? '-');

//         let html = "";

//         res.detail.forEach(item => {

//             console.log("ITEM FULL:", JSON.stringify(item, null, 2));

//             let sudahReturn = parseInt(item.sudah_return ?? 0);
// let sisa = parseInt(item.jumlah) - sudahReturn;

// html += `
// <tr data-id="${item.id_produk}">

//     <td class="text-center">
//         <input type="checkbox" class="pilih-return">
//     </td>

//     <td>${item.kode_produk}</td>

//     <td>${item.nama_produk}</td>

//     <td class="text-center">
//         ${item.jumlah}
//     </td>

//     <td class="text-center">
//         ${sudahReturn}
//     </td>

//     <td class="text-center text-primary font-weight-bold">
//         ${sisa}
//     </td>

//     <td>
//         <input type="number"
//             class="form-control qty-return"
//             min="0"
//             max="${sisa}"
//             value="0"
//             data-harga="${item.harga}">
//     </td>

//     <td>
//         Rp ${Number(item.harga).toLocaleString('id-ID')}
//     </td>

//     <td class="subtotal-return">
//         Rp 0
//     </td>

// </tr>
// `;
//         });

//         $("#tabelReturnPembelian tbody").html(html);
//         $("#totalReturnPembelian").text("Rp 0");

//         $("#return_alasan").val('');
//         $("#jumlahItemReturn").text('0');
//         $("#totalReturnPembelian").text('Rp 0');
//         $("#modalReturnPembelian").modal('show');
//     });
// });

// // =======================================
// // HITUNG SUBTOTAL + VALIDASI MAX
// // =======================================
// $(document).on('input', '.qty-return', function () {

//     let row = $(this).closest('tr');

//     let qty = parseInt($(this).val()) || 0;
//     let harga = parseFloat($(this).data('harga')) || 0;
//     let max = parseInt($(this).attr('max')) || 0;

//     if (qty > max) {
//         qty = max;
//         $(this).val(max);
//     }

//     if (qty < 0) {
//         qty = 0;
//         $(this).val(0);
//     }

//     row.find('.pilih-return').prop('checked', qty > 0);

//     let subtotal = qty * harga;

//     row.find('.subtotal-return')
//         .text("Rp " + subtotal.toLocaleString('id-ID'));

//     let total = 0;
//     let jumlahItem = 0;

//     $("#tabelReturnPembelian tbody tr").each(function () {

//         let qtyRow =
//             parseInt($(this).find('.qty-return').val()) || 0;

//         jumlahItem += qtyRow;

//         let sub =
//             $(this)
//                 .find('.subtotal-return')
//                 .text()
//                 .replace(/[^0-9]/g, '');

//         total += parseInt(sub) || 0;

//     });

//     $("#jumlahItemReturn").text(
//         jumlahItem.toLocaleString('id-ID')
//     );

//     $("#totalReturnPembelian").text(
//         "Rp " + total.toLocaleString('id-ID')
//     );

// });

// // =======================================
// // SIMPAN RETURN BUTTON 
// // =======================================

// $(document).on('click', '#btnSimpanReturnPembelian', function () {

//     let produk = [];

//     $("#tabelReturnPembelian tbody tr").each(function () {

//         let row = $(this);

//         let id_produk = parseInt(row.attr('data-id')) || 0;

//         let qtyInput = row.find('.qty-return')[0];
//         let qty = qtyInput ? parseInt(qtyInput.value) : 0;

//         let checked = row.find('.pilih-return').prop('checked');

//         let harga = parseFloat(row.find('.qty-return').attr('data-harga')) || 0;

//         console.log({ id_produk, qty, checked });

//         if (isNaN(id_produk)) return;
//         if (qty <= 0) return;
//         if (!checked) return;

//         produk.push({
//             id_produk: id_produk,
//             jumlah: qty,
//             harga: harga
//         });
//     });

//     console.log("FINAL PRODUK:", produk);

//     if (produk.length === 0) {
//         Swal.fire('Error', 'Tidak ada produk dipilih / QTY masih 0', 'error');
//         return;
//     }

//     // =======================================
//     // 🔥 PINDAHIN AJAX KE SINI
//     // =======================================
//     $.ajax({
//         url: '/superadmin/retur-pembelian/store',
//         method: 'POST',
//         data: {
//             id_pembelian: $("#return_id_pembelian").val(),
//             tanggal_retur: $("#return_tanggal").val(),
//             keterangan: $("#return_alasan").val(),
//             produk: produk,
//             _token: $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function (res) {
//             console.log("RESPONSE:", res);

//             Swal.fire('Sukses', 'Retur berhasil disimpan', 'success');

//             $("#modalReturnPembelian").modal('hide');

//             location.reload();
//         },
//         error: function (err) {
//             console.log("ERROR:", err);

//             Swal.fire('Error', 'Gagal menyimpan retur', 'error');
//         }
//     });

// });

// // =======================================
// // KIRIM KE BACKEND (INI YANG KURANG)
// // =======================================
// $.ajax({
//     url: '/superadmin/retur-pembelian/store', // 🔥 sesuaikan route kamu
//     method: 'POST',
//     data: {
//         id_pembelian: $("#return_id_pembelian").val(),
//         produk: produk,
//         _token: $('meta[name="csrf-token"]').attr('content')
//     },
//     success: function (res) {
//         console.log("RESPONSE:", res);

//         Swal.fire('Sukses', 'Retur berhasil disimpan', 'success');

//         $("#modalReturnPembelian").modal('hide');

//         // reload biar data update
//         location.reload();
//     },
//     error: function (err) {
//     console.log("FULL ERROR:", err);
//     console.log("RESPONSE TEXT:", err.responseText);

//     Swal.fire('Error', 'Gagal menyimpan retur', 'error');
// }
// });