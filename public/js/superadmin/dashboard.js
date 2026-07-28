let chartPenjualan;

const data = window.dashboardData;

// =========================
// LABEL HELPERS
// =========================
function shortLabels(arr) {
    return arr.map(i => {
        const name = i.nama_produk;
        return name.length > 12 ? name.substring(0, 12) + '...' : name;
    });
}

function rawLabels(arr) {
    return arr.map(i => i.nama_produk);
}

// =========================
// CHART KIRI
// =========================
function createChart(canvasId, dataset, labelText, titleText) {

    const ctx = document.getElementById(canvasId);

    const labelsShort = dataset.map(i => {
        const name = i.nama_produk;
        return name.length > 12 ? name.substring(0, 12) + '...' : name;
    });

    const labelsRaw = dataset.map(i => i.nama_produk);

    const values = dataset.map(i =>
        i.total_terjual ?? i.total_laba
    );

    // 🔥 palet warna sama seperti chart kanan biar konsisten
    const warna = ['#40513B', '#506649', '#558049', '#9DC08B', '#B0CE88'];

    // bikin gradient per-bar biar ga flat
    const canvasCtx = ctx.getContext('2d');
    const backgroundColors = values.map((_, index) => {
        const baseColor = warna[index % warna.length];
        const gradient = canvasCtx.createLinearGradient(0, 0, 0, 380);
        gradient.addColorStop(0, baseColor);
        gradient.addColorStop(1, hexToRgba(baseColor, 0.55));
        return gradient;
    });

    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labelsShort,
            datasets: [{
                label: labelText,
                data: values,
                backgroundColor: backgroundColors,
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 42,
                hoverBackgroundColor: warna.map(c => c) // solid saat hover
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            animation: {
                duration: 800,
                easing: 'easeOutQuart'
            },

            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#40513B',
                        usePointStyle: true,
                        pointStyle: 'rectRounded'
                    }
                },

                title: {
                    display: true,
                    text: titleText,
                    color: '#2f3e2f',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 16 }
                },

                tooltip: {
                    backgroundColor: '#2f3e2f',
                    padding: 10,
                    cornerRadius: 8,
                    titleFont: { weight: 'bold' },
                    callbacks: {
                        title: function (context) {
                            return labelsRaw[context[0].dataIndex];
                        },
                        label: function (context) {
                            return 'Total: ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#5a6b5a', font: { size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f4f0' },
                    ticks: { color: '#5a6b5a' }
                }
            }
        }
    });
}

// helper konversi hex ke rgba (untuk gradient)
function hexToRgba(hex, alpha) {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

// =========================
// INIT
// =========================
function init() {

chartPenjualan = createChart(
    'myAreaChart',
    data.produkTerlaris,
    'Jumlah Terjual',
    'Top 10 Produk Terlaris'
);

    renderLaba(data.labaTinggi); // default kanan
}

// =========================
// RENDER LABA (KANAN) - FIX DROPDOWN
// =========================
function renderLaba(dataset) {

    const container = document.getElementById('labaContainer');

    const max = Math.max(...dataset.map(i => i.total_laba)) || 1;

    const warna = ['#40513B','#506649','#558049','#9DC08B','#B0CE88'];

    container.innerHTML = '';

    dataset.forEach((item, index) => {

        const width = (item.total_laba / max) * 100;

        container.innerHTML += `
            <div class="mb-3">

                <div class="d-flex justify-content-between align-items-center mb-1">

                    <span style="
                        font-size: 13px;
                        font-weight: 600;
                        color: #2f3e2f;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        max-width: 65%;
                    ">
                        ${item.nama_produk}
                    </span>

                    <span style="
                        font-size: 12px;
                        font-weight: 600;
                        color: #4b5e4b;
                    ">
                        Rp ${new Intl.NumberFormat('id-ID').format(item.total_laba)}
                    </span>

                </div>

                <div style="
                    height: 10px;
                    width: 100%;
                    background: #edf2ed;
                    border-radius: 20px;
                    overflow: hidden;
                ">
                    <div style="
                        width: ${width}%;
                        height: 100%;
                        background: ${warna[index % warna.length]};
                        border-radius: 20px;
                        transition: width 0.4s ease;
                    "></div>
                </div>

            </div>
        `;
    });
}

// =========================
// EVENTS
// =========================
document.addEventListener('DOMContentLoaded', function () {

    init();

    // LEFT CHART
document.getElementById('modeChart').addEventListener('change', function () {

    let dataset;
    let title;

    if (this.value === 'terlaris') {
        dataset = data.produkTerlaris;
        title = 'Top 10 Produk Terlaris';
    } else {
        dataset = data.produkTerendah;
        title = 'Top 10 Produk Terendah';
    }

    chartPenjualan.destroy();

    chartPenjualan = createChart(
        'myAreaChart',
        dataset,
        'Jumlah Terjual',
        title
    );
});

    // RIGHT LABA
document.getElementById('modeLaba').addEventListener('change', function () {

    let dataset;
    let title;

    if (this.value === 'tinggi') {
        dataset = window.dashboardData.labaTinggi;
        title = 'Top 10 Produk Penyumbang Laba - Tertinggi';
    } else {
        dataset = window.dashboardData.labaRendah;
        title = 'Top 10 Produk Penyumbang Laba - Terendah';
    }

    renderLaba(dataset);

    document.getElementById('titleLaba').innerText = title;
});

});