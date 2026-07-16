$(document).ready(function () {

    const idPembelian = $("#id_pembelian").val();

    loadProdukRetur(idPembelian);

    // =========================
    // KONFIGURASI STATUS RETUR
    // (satu sumber data, dipakai untuk dropdown & badge)
    // =========================
    const STATUS_RETUR = {
        menunggu: { label: "Menunggu", badge: "warning" },
        diganti:  { label: "Diganti Barang", badge: "success" },
        refund:   { label: "Refund", badge: "info" },
        ditolak:  { label: "Ditolak", badge: "danger" }
    };

    function getStatusInfo(status) {
        return STATUS_RETUR[status] ?? { label: status ?? "-", badge: "secondary" };
    }

    function buildStatusOptions(currentStatus) {
        let html = "";
        $.each(STATUS_RETUR, function (value, info) {
            const selected = value === currentStatus ? "selected" : "";
            html += `<option value="${value}" ${selected}>${info.label}</option>`;
        });
        return html;
    }

    function buildStatusBadge(status) {
        const info = getStatusInfo(status);
        return `<span class="badge badge-${info.badge}">${info.label}</span>`;
    }

    // =========================
    // LOAD PRODUK
    // =========================
    function loadProdukRetur(id) {

        $.ajax({
            url: "/admin/retur-pembelian/" + id + "/pembelian",
            type: "GET",
            success: function (res) {

                let html = "";

                res.detail.forEach(function (item) {

                    if (item.maks_retur <= 0) {
                        return;
                    }

                    html += `
                        <tr>

                            <td class="text-center">
                                <input
                                    type="checkbox"
                                    class="pilih-retur"
                                    data-id="${item.id_produk}">
                            </td>

                            <td>
                                ${item.kode_produk ?? '-'}
                            </td>

                            <td>
                                ${item.nama_produk}
                            </td>

                            <td class="text-center">
                                ${item.jumlah}
                            </td>

                            <td class="text-center">
                                ${item.sudah_retur}
                            </td>

                            <td class="text-center">
                                ${item.maks_retur}
                            </td>

                            <td>
                                <input
                                    type="number"
                                    class="form-control qty-retur"
                                    data-id="${item.id_produk}"
                                    data-harga="${item.harga_beli}"
                                    data-max="${item.maks_retur}"
                                    min="1"
                                    max="${item.maks_retur}"
                                    value="1"
                                    disabled>
                            </td>

                            <td class="text-right">
                                Rp ${formatRupiah(item.harga_beli)}
                            </td>

                            <td class="text-right subtotal">
                                Rp ${formatRupiah(item.harga_beli)}
                            </td>

                        </tr>
                    `;
                });

                $("#tabelProdukRetur").html(html);

                hitungTotal();
            }
        });
    }

    // =========================
    // CHECKBOX
    // =========================
    $(document).on("change", ".pilih-retur", function () {

        const row = $(this).closest("tr");
        const qtyInput = row.find(".qty-retur");

        if ($(this).is(":checked")) {
            qtyInput.prop("disabled", false);
        } else {
            qtyInput.prop("disabled", true);
            qtyInput.val(1);
            updateSubtotal(row);
        }

        hitungTotal();
    });

    // =========================
    // QTY RETUR
    // =========================
    $(document).on("input", ".qty-retur", function () {

        let qty = parseInt($(this).val()) || 1;
        const max = parseInt($(this).data("max"));

        if (qty > max) {
            qty = max;
            $(this).val(max);
        }

        if (qty < 1) {
            qty = 1;
            $(this).val(1);
        }

        updateSubtotal($(this).closest("tr"));
        hitungTotal();
    });

    // =========================
    // SUBTOTAL
    // =========================
    function updateSubtotal(row) {

        const qty = parseInt(row.find(".qty-retur").val()) || 0;
        const harga = parseFloat(row.find(".qty-retur").data("harga"));
        const subtotal = qty * harga;

        row.find(".subtotal").html("Rp " + formatRupiah(subtotal));
    }

    // =========================
    // TOTAL
    // =========================
    function hitungTotal() {

        let total = 0;
        let item = 0;

        $("#tabelProdukRetur tr").each(function () {

            const checked = $(this).find(".pilih-retur").is(":checked");

            if (!checked) return;

            const qty = parseInt($(this).find(".qty-retur").val()) || 0;
            const harga = parseFloat($(this).find(".qty-retur").data("harga"));

            total += qty * harga;
            item += qty;
        });

        $("#jumlahItem").text(item);
        $("#totalRetur").text("Rp " + formatRupiah(total));
    }

    // =========================
    // SIMPAN RETUR
    // =========================
    $("#btnSimpanRetur").click(function () {

        let produk = [];

        $("#tabelProdukRetur tr").each(function () {

            const checked = $(this).find(".pilih-retur").is(":checked");

            if (!checked) return;

            produk.push({
                id_produk: $(this).find(".qty-retur").data("id"),
                jumlah: parseInt($(this).find(".qty-retur").val())
            });
        });

        if (produk.length === 0) {
            alert("Pilih minimal satu produk");
            return;
        }

        $.ajax({
            url: "/admin/retur-pembelian/store",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                id_pembelian: idPembelian,
                tanggal_retur: $("#tanggal_retur").val(),
                keterangan: $("#keterangan").val(),
                produk: produk
            },
            success: function (res) {
                alert(res.message);
                window.location.href = "/admin/pembelian";
            },
            error: function (xhr) {
                alert(xhr.responseJSON?.message ?? "Gagal menyimpan retur");
            }
        });
    });

    // =========================
    // FORMAT RUPIAH
    // =========================
    function formatRupiah(angka) {
        return Number(angka).toLocaleString("id-ID");
    }

    // =========================
    // DETAIL PEMBELIAN
    // =========================
    $(document).on("click", ".btn-detail", function () {

        let id = $(this).data("id");

        $.ajax({
            url: URL_DETAIL_PEMBELIAN.replace("__ID__", id),
            type: "GET",
            dataType: "json",

            success: function (res) {

                // =========================
                // HEADER
                // =========================
                $("#d_kode_pembelian").text(res.kode_transaksi ?? "-");
                $("#d_tanggal_pembelian").text(res.tgl_pembelian ?? "-");
                $("#d_supplier").text(res.supplier ?? "-");

                $("#d_total_pembelian").text(
                    Number(res.total ?? 0).toLocaleString("id-ID")
                );

                // =========================
                // DETAIL PRODUK
                // =========================
                let htmlProduk = "";

                if (res.detail && res.detail.length > 0) {

                    res.detail.forEach(function (item) {

                        htmlProduk += `
                            <tr>
                                <td>${item.kode_produk ?? "-"}</td>
                                <td>${item.nama_produk ?? "-"}</td>
                                <td class="text-center">
                                    ${item.jumlah ?? 0}
                                </td>
                                <td class="text-right">
                                    Rp ${Number(item.harga_beli ?? item.harga ?? 0)
                                        .toLocaleString("id-ID")}
                                </td>
                                <td class="text-right">
                                    Rp ${Number(
                                        item.subtotal ??
                                        ((item.jumlah ?? 0) * (item.harga_beli ?? item.harga ?? 0))
                                    ).toLocaleString("id-ID")}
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

                $("#tabelDetailPembelian").html(htmlProduk);

                // =========================
                // RIWAYAT RETUR (dropdown & badge sudah dibenerin)
                // =========================
                let retur = "";

                if (res.retur && res.retur.length > 0) {

                    res.retur.forEach(function (item) {

                        const disableSelect = item.status !== "menunggu" ? "disabled" : "";

                        retur += `
                            <tr>
                                <td>${item.id_retur}</td>
                                <td>${item.tanggal_retur}</td>
                                <td class="text-right">
                                    Rp ${Number(item.total_retur).toLocaleString("id-ID")}
                                </td>
                                <td>
                                    ${buildStatusBadge(item.status)}
                                </td>
                                <td>${item.keterangan ?? "-"}</td>
                                <td>
                                    <select
                                        class="form-control form-control-sm status-retur"
                                        data-id="${item.id_retur}"
                                        ${disableSelect}>
                                        ${buildStatusOptions(item.status)}
                                    </select>
                                </td>
                            </tr>
                        `;
                    });

                } else {

                    retur = `
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada retur
                            </td>
                        </tr>
                    `;
                }

                $("#tabelReturPembelian").html(retur);

                // =========================
                // TAMPILKAN MODAL
                // =========================
                $("#modalDetailPembelian").modal("show");
            },

            error: function (xhr) {

                console.log(xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Data pembelian tidak dapat dimuat."
                });
            }
        });
    });

    // =========================
    // UBAH STATUS RETUR
    // =========================
    $(document).on("change", ".status-retur", function () {

        const select = $(this);
        const idRetur = select.data("id");
        const status = select.val();
        const row = select.closest("tr");
        const info = getStatusInfo(status);

        $.ajax({
            url: "/admin/pembelian/retur/" + idRetur + "/status",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                status: status
            },
            success: function () {

                row.find(".badge")
                    .removeClass("badge-secondary badge-warning badge-success badge-info badge-danger")
                    .addClass("badge-" + info.badge)
                    .text(info.label);

                // kalau status bukan "menunggu" lagi, kunci dropdown biar gak diubah-ubah terus
                if (status !== "menunggu") {
                    select.prop("disabled", true);
                }

                Swal.fire("Berhasil", "Status berhasil diperbarui", "success");
            },
            error: function () {
                Swal.fire("Gagal", "Status gagal diperbarui", "error");
            }
        });
    });

});