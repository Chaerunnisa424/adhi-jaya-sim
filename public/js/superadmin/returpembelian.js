$(document).ready(function () {

    const idPembelian = $("#id_pembelian").val();

    loadProdukRetur(idPembelian);

    // =========================
    // LOAD PRODUK
    // =========================
    function loadProdukRetur(id) {

        $.ajax({
            url: "/superadmin/retur-pembelian/" + id + "/pembelian",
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

        const qty = parseInt(
            row.find(".qty-retur").val()
        ) || 0;

        const harga = parseFloat(
            row.find(".qty-retur").data("harga")
        );

        const subtotal = qty * harga;

        row.find(".subtotal").html(
            "Rp " + formatRupiah(subtotal)
        );
    }

    // =========================
    // TOTAL
    // =========================
    function hitungTotal() {

        let total = 0;

        let item = 0;

        $("#tabelProdukRetur tr").each(function () {

            const checked =
                $(this).find(".pilih-retur").is(":checked");

            if (!checked) return;

            const qty = parseInt(
                $(this).find(".qty-retur").val()
            ) || 0;

            const harga = parseFloat(
                $(this).find(".qty-retur").data("harga")
            );

            total += qty * harga;

            item += qty;
        });

        $("#jumlahItem").text(item);

        $("#totalRetur").text(
            "Rp " + formatRupiah(total)
        );
    }

    // =========================
    // SIMPAN RETUR
    // =========================
    $("#btnSimpanRetur").click(function () {

        let produk = [];

        $("#tabelProdukRetur tr").each(function () {

            const checked =
                $(this).find(".pilih-retur").is(":checked");

            if (!checked) return;

            produk.push({

                id_produk:
                    $(this)
                    .find(".qty-retur")
                    .data("id"),

                jumlah:
                    parseInt(
                        $(this)
                        .find(".qty-retur")
                        .val()
                    )
            });
        });

        if (produk.length === 0) {

            alert("Pilih minimal satu produk");

            return;
        }

        $.ajax({

            url: "/superadmin/retur-pembelian/store",

            type: "POST",

            data: {

                _token:
                    $('meta[name="csrf-token"]')
                    .attr("content"),

                id_pembelian: idPembelian,

                tanggal_retur:
                    $("#tanggal_retur").val(),

                keterangan:
                    $("#keterangan").val(),

                produk: produk
            },

            success: function (res) {

                alert(res.message);

                window.location.href =
                    "/superadmin/pembelian";
            },

            error: function (xhr) {

                alert(
                    xhr.responseJSON?.message ??
                    "Gagal menyimpan retur"
                );
            }
        });
    });

    // =========================
    // FORMAT RUPIAH
    // =========================
    function formatRupiah(angka) {

        return Number(angka)
            .toLocaleString("id-ID");
    }

});