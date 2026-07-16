document.addEventListener("DOMContentLoaded", function () {

    // =========================================
    // LINE CHART
    // =========================================

    const lineCanvas = document.getElementById('chartPenjualan');

    if (lineCanvas) {

        const ctxLine = lineCanvas.getContext('2d');

        new Chart(ctxLine, {
            type: 'line',

            data: {
                labels: labelBulan,

                datasets: [{
                    label: 'Total Penjualan (Rp)',

                    data: dataPenjualan,

                    tension: 0.35,
                    borderWidth: 3,

                    borderColor: '#609966',

                    pointRadius: 4,
                    pointBackgroundColor: '#609966',
                    pointBorderColor: '#609966',

                    fill: false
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
                        text: 'Grafik Penjualan',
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
    }


    // =========================================
    // DOUGHNUT CHART
    // =========================================

    const pieCanvas = document.getElementById('chartKategori');

    if (pieCanvas) {

        const ctxPie = pieCanvas.getContext('2d');

        new Chart(ctxPie, {
            type: 'doughnut',

            data: {
                labels: labelKategori,

                datasets: [{
                    data: dataKategori,

                    backgroundColor: [
                        '#609966',
                        '#88B788',
                        '#A3C9A8',
                        '#C1E1C1',
                        '#D9EED9'
                    ],

                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },

            options: {
                responsive: true,

                cutout: '58%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            color: '#609966'
                        }
                    },

                    title: {
                        display: true,
                        text: 'Kategori Penjualan',
                        color: '#609966',

                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    }
                }
            }
        });
    }

});