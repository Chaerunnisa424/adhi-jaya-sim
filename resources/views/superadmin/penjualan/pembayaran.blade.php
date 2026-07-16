<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran QRIS</title>

<link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

<!-- LIBRARY QR GENERATOR -->
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>

<style>

body{
    margin:0;
    height:100vh;
    background:linear-gradient(135deg,#1cc88a 0%,#13855c 100%);
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Nunito',sans-serif;
}

.qris-modal{
    width:420px;
    background:#fff;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,0.25);
    overflow:hidden;
}

/* HEADER */
.qris-header{
    background:linear-gradient(135deg,#1cc88a,#13855c);
    color:#fff;
    padding:16px 22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.qris-title{
    font-weight:bold;
}

/* MERCHANT */
.qris-merchant{
    background:#f0faf5;
    padding:12px 22px;
    border-bottom:1px solid #c3e6cb;
    display:flex;
    gap:10px;
    align-items:center;
}

.m-icon{
    width:36px;
    height:36px;
    border-radius:8px;
    background:linear-gradient(135deg,#1cc88a,#13855c);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
}

.m-name{
    font-weight:bold;
}

.m-sub{
    font-size:12px;
    color:#2d8653;
}

/* BODY */
.qris-body{
    padding:20px;
    text-align:center;
}

.qris-label{
    font-size:12px;
    color:#888;
}

.qris-amount{
    font-size:28px;
    font-weight:800;
    color:#13855c;
    margin-bottom:15px;
}

/* FRAME */
.qris-frame{
    border:3px solid #1cc88a;
    border-radius:12px;
    padding:10px;
    display:inline-block;
}

/* QR IMAGE */
#qrcode img{
    width:220px;
    height:220px;
}

/* BADGE */
.qris-logo-row{
    margin-top:10px;
}

.qris-badge-red{
    background:linear-gradient(135deg,#e63946,#c1121f);
    color:white;
    font-weight:bold;
    font-size:11px;
    padding:3px 10px;
    border-radius:20px;
}

/* STATUS */
.qris-status{
    margin-top:15px;
    font-weight:bold;
    color:#1cc88a;
}

.dot-blink{
    animation:blink 1s infinite;
}

@keyframes blink{
    0%,100%{opacity:1;}
    50%{opacity:0;}
}

.qris-footer{
    padding:15px;
    background:#f0faf5;
}

.btn-selesai{
    width:100%;
}

</style>

</head>
<body>

<div class="qris-modal">

    <div class="qris-header">
        <div class="qris-title">
            QRIS Pembayaran
        </div>
        <i class="fas fa-qrcode"></i>
    </div>

    <div class="qris-merchant">

        <div class="m-icon">
            <i class="fas fa-store"></i>
        </div>

        <div>
            <div class="m-name">
                Toko Adhi Rekso
            </div>

            <div class="m-sub">
                Pembayaran Digital QRIS
            </div>
        </div>

    </div>

    <div class="qris-body">

        <div class="qris-label">
            TOTAL BAYAR
        </div>

        <div class="qris-amount" id="amount">
            Rp {{ number_format($penjualan->total_bayar ?? 150000,0,',','.') }}
        </div>

        <!-- QR FRAME -->
        <div class="qris-frame">
            <div id="qrcode"></div>
        </div>

        <div class="qris-logo-row">
            <span class="qris-badge-red">QRIS</span>
        </div>

        <div class="qris-status">
            <span class="dot-blink">●</span>
            Menunggu pembayaran...
        </div>

    </div>

    <div class="qris-footer">

        <button onclick="selesai()" class="btn btn-success btn-selesai">
            <i class="fas fa-check"></i>
            Selesai
        </button>

    </div>

</div>


<script>

function generateQRIS(){

    const total = {{ $penjualan->total_bayar ?? 150000 }};
    const trx = "{{ $penjualan->kode_transaksi ?? 'TRX001' }}";

    const qrisString =
        "000201010212" +
        "54" + total +
        "58ID" +
        "59TOKO ADHI REKSO" +
        "60KETANGGUNGAN" +
        "62" + trx;

    const qr = qrcode(0, 'M');

    qr.addData(qrisString);

    qr.make();

    document.getElementById('qrcode').innerHTML =
        qr.createImgTag(6);

}

generateQRIS();

function selesai(){

    window.location.href="/superadmin/penjualan";

}

</script>

</body>
</html>