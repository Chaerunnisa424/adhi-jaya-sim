/*
|--------------------------------------------------------------------------
| CHART LABA BERSIH
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('chartLabaBersih'), {
    type: 'line',
    data: {
        labels: [
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Ags','Sep','Okt','Nov','Des'
        ],
        datasets: [{
            label: 'Laba Bersih',
            data: chartBulanan,
            borderWidth: 3,
            tension: 0.4,
            fill: false
        }]
    }
});

/*
|--------------------------------------------------------------------------
| CHART KATEGORI
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: labelKategori,
        datasets: [{
            data: dataKategori
        }]
    }
});

/*
|--------------------------------------------------------------------------
| CHART PERBANDINGAN
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('chartPerbandingan'), {
    type: 'bar',
    data: {
        labels: ['Penjualan', 'Pembelian', 'Pengeluaran'],
        datasets: [{
            data: dataPerbandingan
        }]
    }
});