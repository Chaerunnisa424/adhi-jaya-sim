console.log("JS PENJUALAN AKTIF");

/* ======================================================
   GLOBAL STATE
====================================================== */
let daftarProduk = [];
let daftarProdukEdit = [];

/* ======================================================
   HELPER
====================================================== */
function formatRupiah(angka) {
    return "Rp " + (Number(angka) || 0).toLocaleString("id-ID") + ",-";
}

function parseRupiah(text) {
    return parseInt(
        (text || "")
            .replace("Rp", "")
            .replace(/\./g, "")
            .replace(",", "")
            .replace(/-/g, "")
            .trim()
    ) || 0;
}

function getTotalBayar() {
    return parseRupiah($("#totalBayar").text());
}

/* ======================================================
   KEMBALIAN
====================================================== */
function hitungKembalian() {
    const total = getTotalBayar();
    const uang = parseInt($("#uangDiterima").val()) || 0;

    let kembali = uang - total;
    if (kembali < 0) kembali = 0;

    $("#kembalianDisplay").text("Rp " + kembali.toLocaleString("id-ID"));
}

$(document).on("input", "#uangDiterima", hitungKembalian);

/* ======================================================
   TRANSAKSI BARU
====================================================== */
function updateTabel() {
    const tbody = $("#tabelTransaksi tbody");
    if (!tbody.length) return;

    tbody.empty();
    let total = 0;

    daftarProduk.forEach((item, index) => {
        const subtotal = item.harga * item.qty;
        total += subtotal;

        tbody.append(`
            <tr>
                <td>${item.kode_produk}</td>
                <td>${item.nama_produk}</td>
                <td>${item.qty}</td>
                <td>${formatRupiah(item.harga)}</td>
                <td>${formatRupiah(subtotal)}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="hapusItem(${index})">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `);
    });

    $("#totalBayar").text(formatRupiah(total));
    hitungKembalian();
}

function hapusItem(index) {
    daftarProduk.splice(index, 1);
    updateTabel();
}

/* ======================================================
   TAMBAH PRODUK (FIX FINAL)
====================================================== */
$(document).on("click", "#btnTambah", function () {

    const kode = $("#kode_produk").val();
    const selected = $("#kode_produk option:selected");

    // 🔥 FIX: ambil dari data-*
    const nama = selected.data("nama");
    const harga = Number(selected.data("harga"));
    const stok = Number(selected.data("stok"));
    const stokMinimum = Number(selected.data("stokminimum"));
    const qty = parseInt($("#jumlah").val());

    // ================= VALIDASI =================
    if (!kode) {
        alert("Pilih produk terlebih dahulu!");
        return;
    }

    if (!qty || qty <= 0) {
        alert("Jumlah tidak valid!");
        return;
    }

    if (qty > stok) {
        alert(`Stok tidak cukup! Sisa stok: ${stok}`);
        return;
    }

    // ================= WARNING STOK MENIPIS =================
if (stok <= stokMinimum) {

    alert(`⚠ Stok produk menipis!
Sisa stok: ${stok}
Stok minimum: ${stokMinimum}`);

}

    // ================= PUSH DATA =================
    const index = daftarProduk.findIndex(p => p.kode_produk === kode);

    if (index !== -1) {
        daftarProduk[index].qty += qty;
    } else {
        daftarProduk.push({
            kode_produk: kode,
            nama_produk: nama, // 🔥 FIX WAJIB
            harga: harga,
            qty: qty
        });
    }

    updateTabel();

    // ================= RESET INPUT =================
    $('#kode_produk').val(null).trigger('change'); // 🔥 JANGAN re-init select2
    $("#jumlah").val("");
});


/* ======================================================
   SIMPAN TRANSAKSI (FIX FINAL)
====================================================== */
$(document).on("click", "#btnSimpan", function () {

    if (!daftarProduk.length) {
        alert("Belum ada produk!");
        return;
    }

    const total = getTotalBayar();
    const metode = $("#metode_pembayaran").val();
    const cabang = $("#id_cabang").val();

    if (!cabang) {
        alert("Pilih cabang!");
        return;
    }

    if (!metode) {
        alert("Pilih metode pembayaran!");
        return;
    }

    if (metode === "cash") {
        const uang = parseInt($("#uangDiterima").val()) || 0;

        if (uang < total) {
            alert("Uang tidak cukup!");
            return;
        }
    }

    const payload = {
        kode_transaksi: $("#kode_transaksi").val(),
        tgl_penjualan: $("#tgl_transaksi").val(),
        id_cabang: cabang,
        total_harga: total,
        metode_pembayaran: metode,
        catatan: $("#catatan_transaksi").val(),
        items: JSON.stringify(daftarProduk)
    };

    console.log("KIRIM:", payload);

    $.ajax({
        url: `${BASE_URL}/${ROLE_PREFIX}/penjualan`,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            ...payload
        },

        success: function (res) {
            console.log(res);

            if (res.status === 'success') {

                alert("Transaksi berhasil!");

                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 500);

            } else {
                alert(res.message);
            }
        },

        error: function (xhr) {
            console.error("ERROR:", xhr.responseText);

            let msg = "Gagal simpan!";
            try {
                let res = JSON.parse(xhr.responseText);
                msg = res.message;
            } catch (e) {}

            alert(msg);
        }
    });

});


/* ======================================================
   UI METODE PEMBAYARAN (DIGABUNG & CLEAN)
====================================================== */
document.addEventListener('DOMContentLoaded', function () {

    const el = {
        metode: document.getElementById('metode_pembayaran'),
        formCash: document.getElementById('formCash'),
        formTransfer: document.getElementById('formTransfer'),
        uang: document.getElementById('uangDiterima'),
        totalBayar: document.getElementById('totalBayar'),
        totalRingkasan: document.getElementById('totalRingkasan'),
        totalCash: document.getElementById('totalDisplayCash'),
        kembalian: document.getElementById('kembalianDisplay'),
    };

    if (!el.metode) return;

    function getTotal() {
        return parseRupiah(el.totalBayar?.innerText);
    }

    function updateTotalUI() {
        const total = getTotal();
        const format = "Rp " + total.toLocaleString("id-ID");

        if (el.totalRingkasan) el.totalRingkasan.innerText = format;
        if (el.totalCash) el.totalCash.innerText = format;
    }

    function toggleMetode(value) {
        if (el.formCash) el.formCash.style.display = "none";
        if (el.formTransfer) el.formTransfer.style.display = "none";

        if (value === "cash" && el.formCash) el.formCash.style.display = "block";
        if (value === "transfer" && el.formTransfer) el.formTransfer.style.display = "block";
    }

    // init
    updateTotalUI();
    toggleMetode(el.metode.value);

    // observer total
    if (el.totalBayar) {
        new MutationObserver(updateTotalUI).observe(el.totalBayar, {
            childList: true,
            subtree: true,
            characterData: true
        });
    }

    // event
    el.metode.addEventListener('change', e => toggleMetode(e.target.value));

    if (el.uang) {
        el.uang.addEventListener('input', function () {
            const kembali = Math.max(0, (parseInt(this.value) || 0) - getTotal());
            if (el.kembalian) {
                el.kembalian.innerText = "Rp " + kembali.toLocaleString("id-ID");
            }
        });
    }
});





$(document).ready(function () {

    $("#id_cabang").on("change", function () {

        let cabangId = $(this).val();

        if (!cabangId) return;

        console.log("LOAD PRODUK CABANG:", cabangId);

        $.get(`${BASE_URL}/${ROLE_PREFIX}/get-produk-by-cabang/${cabangId}`, function (data) {

            let options = `<option></option>`;

            data.forEach(p => {
                options += `
                    <option value="${p.kode_produk}"
                        data-nama="${p.nama_produk}"
                        data-harga="${p.harga_jual}"
                        data-stok="${p.stok}"
                        data-stokminimum="${p.stok_minimum}"
                        data-barcode="${p.barcode ?? ''}">
                        ${p.kode_produk} - ${p.nama_produk}
                    </option>
                `;
            });
            $("#kode_produk").html(options).trigger('change');
        });
    });

});



/* ======================================================
   DETAIL PENJUALAN
====================================================== */
$(document).on("click", ".btn-detail", function (e) {
    e.preventDefault();

    const id = $(this).data("id");
    if (!id) return alert("ID tidak ditemukan.");
    if (typeof URL_DETAIL_PENJUALAN === "undefined") {
        return alert("URL belum diset.");
    }

    $.get(URL_DETAIL_PENJUALAN.replace(":id", id), function (res) {

        $("#d_kode").text(res.kode_transaksi || "-");
        $("#d_tanggal").text(res.tgl_penjualan || "-");
        $("#d_user").text(res.nama_user || "-");
        $("#d_total").text(formatRupiah(res.total_bayar));

        let rows = (res.detail || []).map(item => `
            <tr>
                <td>${item.kode_produk || '-'}</td>
                <td>${item.nama_produk || '-'}</td>
                <td>${item.jumlah || 0}</td>
                <td>${formatRupiah(item.subtotal)}</td>
            </tr>
        `).join("");

        if (!rows) {
            rows = `<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>`;
        }

        $("#tabelDetailProduk").html(rows);
        $("#modalDetail").modal("show");
    });
});

/* ======================================================
   EDIT PENJUALAN
====================================================== */
function updateTabelEdit() {
    const tbody = $("#tabelEditTransaksi tbody");
    if (!tbody.length) return;

    let total = 0;

    const rows = daftarProdukEdit.map((item, i) => {
        const subtotal = item.harga * item.qty;
        total += subtotal;

        return `
            <tr>
                <td>${item.kode_produk}</td>
                <td>${item.nama_produk}</td>
                <td>
                    <input type="number" min="1"
                        class="form-control form-control-sm"
                        value="${item.qty}"
                        onchange="ubahQtyEdit(${i}, this.value)">
                </td>
                <td>${formatRupiah(item.harga)}</td>
                <td>${formatRupiah(subtotal)}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="hapusItemEdit(${i})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.html(rows.join(""));
    $("#editTotalBayar").text(formatRupiah(total));
}

function ubahQtyEdit(index, qty) {
    daftarProdukEdit[index].qty = Math.max(1, parseInt(qty) || 1);
    updateTabelEdit();
}

function hapusItemEdit(index) {
    daftarProdukEdit.splice(index, 1);
    updateTabelEdit();
}