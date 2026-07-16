document.addEventListener("DOMContentLoaded", function () {

    // ======================================================
    // LINE CHART - TREN PENGELUARAN BULANAN
    // ======================================================

    const chartPengeluaran = document.getElementById('chartPengeluaran');

    if (chartPengeluaran) {

        const ctxLine = chartPengeluaran.getContext('2d');

        new Chart(ctxLine, {

            type: 'line',

            data: {
                labels: labelBulan,

                datasets: [{
                    label: 'Total Pengeluaran',

                    data: dataPengeluaran,

                    borderColor: '#609966',
                    backgroundColor: 'rgba(96,153,102,0.15)',

                    pointBackgroundColor: '#609966',
                    pointBorderColor: '#ffffff',

                    pointRadius: 4,
                    pointHoverRadius: 6,

                    borderWidth: 3,

                    tension: 0.35,

                    fill: true
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        labels: {
                            color: '#609966'
                        }
                    }

                },

                scales: {

                    x: {
                        ticks: {
                            color: '#609966'
                        },

                        grid: {
                            color: '#e7e7e7'
                        }
                    },

                    y: {

                        beginAtZero: true,

                        ticks: {

                            color: '#609966',

                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },

                        grid: {
                            color: '#e7e7e7'
                        }
                    }
                }
            }
        });
    }


    // ======================================================
    // BAR CHART - PENGELUARAN BERDASARKAN KATEGORI
    // ======================================================

    const chartKategori = document.getElementById('chartPengeluaranKategori');

    if (chartKategori) {

        const ctxBar = chartKategori.getContext('2d');

        new Chart(ctxBar, {

            type: 'bar',

            data: {

                labels: labelKategori,

                datasets: [{
                    label: 'Nominal Pengeluaran',

                    data: dataKategori,

                    backgroundColor: '#609966',
                    borderColor: '#4d7a52',

                    borderWidth: 1,

                    borderRadius: 6
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: '#609966'
                        },

                        grid: {
                            display: false
                        }
                    },

                    y: {

                        beginAtZero: true,

                        ticks: {

                            color: '#609966',

                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },

                        grid: {
                            color: '#e7e7e7'
                        }
                    }
                }
            }
        });
    }


    // ======================================================
    // SHOW ENTRIES TABLE
    // ======================================================

    const showEntries = document.getElementById('showEntries');

    if (showEntries) {

        function updateTableRows() {

            const value = parseInt(showEntries.value);

            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach((row, index) => {

                if (index < value) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }

            });
        }

        showEntries.addEventListener('change', updateTableRows);

        updateTableRows();
    }

});