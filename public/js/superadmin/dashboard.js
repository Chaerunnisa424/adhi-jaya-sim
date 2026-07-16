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

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: labelsShort,
            datasets: [{
                label: labelText, // 🔥 ini muncul di legend
                data: values,
                tension: 0.35,
                borderWidth: 3,
                borderColor: '#609966', // hijau garis
                backgroundColor: 'rgba(96,153,102,0.12)',
                pointRadius: 4,
                fill: true
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true, // 🔥 tampilkan "Jumlah Terjual"
                    labels: {
                        color: '#609966'
                    }
                },

                title: {
                    display: true, // 🔥 JUDUL DI TENGAH ATAS CHART
                    text: titleText,
                    color: '#2f3e2f',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                },

                tooltip: {
                    callbacks: {
                        title: function (context) {
                            return labelsRaw[context[0].dataIndex];
                        },
                        label: function (context) {
                            return 'Total: ' + context.parsed.y;
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true
                }
            }
        }
    });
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