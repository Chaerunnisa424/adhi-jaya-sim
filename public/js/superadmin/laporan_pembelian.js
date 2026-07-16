// =============================
// CHART PEMBELIAN DARI DATABASE
// =============================

new Chart(document.getElementById('chartPembelian'), {

    type: 'line',

    data: {

        labels: window.chartLabels,

        datasets: [{

            label: 'Pembelian',

            data: window.chartData,

            fill: false,

            borderColor: '#609966',

            pointBackgroundColor: '#609966',

            pointBorderColor: '#609966',

            pointRadius: 4,

            pointHoverRadius: 6,

            tension: 0.3

        }]
    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                labels: {
                    color: '#609966'
                }
            },

            title: {

                display: true,

                text: 'Grafik Pembelian',

                color: '#609966',

                font: {
                    size: 16,
                    weight: 'bold'
                }
            }
        },

        scales: {

            x: {

                ticks: {
                    color: '#609966'
                },

                grid: {
                    color: '#e0e0e0'
                }
            },

            y: {

                beginAtZero: true,

                ticks: {

                    color: '#609966',

                    callback: function(value) {

                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },

                grid: {
                    color: '#e0e0e0'
                }
            }
        }
    }
});