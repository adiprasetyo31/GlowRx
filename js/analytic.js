function getData() {
    // Inisialisasi chart untuk gender
    $.ajax({
        type: 'GET',
        url: '../php/get_analytic.php',
        data: {
            functionName: 'getDataGender',
        },
        success: function(response) {
            let data = JSON.parse(response);
            let counts = {
                'Laki-Laki': 0,
                'Perempuan': 0,
            };

            // Warna untuk setiap label
            let colors = {
                'Laki-Laki': 'rgba(150, 100, 232, 0.6)',
                'Perempuan': 'rgba(255, 99, 132, 0.6)'
            };

            // Menghitung jumlah jenis kelamin
            data.forEach(function(pengguna) {
                if (pengguna.jenis_kelamin in counts) {
                    counts[pengguna.jenis_kelamin]++;
                }
            });

            const ctx = document.getElementById('genderChart').getContext('2d');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: Object.keys(counts),
                    datasets: [{
                        label: 'Jumlah Pengguna berdasarkan Jenis Kelamin',
                        backgroundColor: Object.values(colors),
                        borderColor: Object.values(colors),
                        data: Object.values(counts),
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        datalabels: {
                            formatter: (value, context) => {
                                let sum = 0;
                                let dataArr = context.chart.data.datasets[0].data;
                                dataArr.map(data => {
                                    sum += data;
                                });
                                let percentage = (value * 100 / sum).toFixed(2) + "%";
                                return percentage;
                            },
                            color: '#fff',
                            display: 'auto'
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error fetching data: ", error);
        }
    });

    // Inisialisasi chart untuk jenis kulit
    $.ajax({
        type: 'GET',
        url: '../php/get_analytic.php',
        data: {
            functionName: 'getDataSkin',
        },
        success: function(response) {
            let data = JSON.parse(response);
            let counts = {
                'Normal': 0,
                'Kering': 0,
                'Berminyak': 0,
                'Kombinasi': 0
            };

            // Warna untuk setiap label
            let colors = {
                'Normal': 'rgba(150, 100, 232, 0.6)',
                'Kering': 'rgba(255, 99, 132, 0.6)',
                'Berminyak': 'rgba(250, 170, 232, 0.6)',
                'Kombinasi': 'rgba(180, 180, 132, 0.6)'
            };

            data.forEach(function(tipekulit) {
                if (tipekulit.tipe in counts) {
                    counts[tipekulit.tipe]++;
                }
            });

            const ctx = document.getElementById('skinTypeChart').getContext('2d');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: Object.keys(counts),
                    datasets: [{
                        label: 'Jenis Kulit',
                        backgroundColor: Object.values(colors),
                        borderColor: Object.values(colors),
                        data: Object.values(counts),
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        datalabels: {
                            formatter: (value, context) => {
                                let sum = 0;
                                let dataArr = context.chart.data.datasets[0].data;
                                dataArr.map(data => {
                                    sum += data;
                                });
                                let percentage = (value * 100 / sum).toFixed(2) + "%";
                                return percentage;
                            },
                            color: '#fff',
                            display: 'auto'
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error fetching data: ", error);
        }
    });

    // 
    // $.ajax({
    //     type: 'GET',
    //     url: '../php/get_analytic.php',
    //     data: {
    //         functionName: 'getSalesData',
    //     },
    //     success: function(response) {
    //         let salesData = JSON.parse(response);
    //         let salesLabels = salesData.map(item => item.nama_kampanye + ' (' + item.tanggal_kampanye + ')');
    //         let salesValues = salesData.map(item => item.total_penjualan);
    
    //         const ctxSales = document.getElementById('chartSales').getContext('2d');
    //         new Chart(ctxSales, {
    //             type: 'pie',
    //             data: {
    //                 labels: salesLabels,
    //                 datasets: [{
    //                     label: 'Total Penjualan',
    //                     data: salesValues,
    //                     backgroundColor: [
    //                         '#1877f2', // Facebook biru muda
    //                         '#ff0000', // YouTube merah muda
    //                         '#00acee', // Twitter biru muda
    //                         '#3b5998', // Facebook biru tua
    //                         '#c4302b', // YouTube merah tua
    //                         '#1da1f2'  // Twitter biru tua
    //                     ],
    //                     borderColor: '#ffffff', // Warna border putih
    //                     borderWidth: 2
    //                 }]
    //             },
    //             options: {
    //                 plugins: {
    //                     datalabels: {
    //                         formatter: (value, context) => {
    //                             let sum = context.dataset.data.reduce((a, b) => a + b, 0);
    //                             let percentage = (value * 100 / sum).toFixed(2) + "%";
    //                             return percentage;
    //                         },
    //                         color: '#fff',
    //                         display: function(context) {
    //                             return context.chart.isDatasetVisible(context.datasetIndex);
    //                         }
    //                     }
    //                 }
    //             }
    //         });
    //     },
    //     error: function(xhr, status, error) {
    //         console.error("Error fetching data: ", error);
    //     }
    // });
    
    
    
    

    // Ambil data bahan kecantikan dari PHP dan inisialisasi chart
    $.ajax({
        type: 'GET',
        url: '../php/get_analytic.php',
        data: {
            functionName: 'getBeautyIngredientsData',
        },
        success: function(response) {
            var data = JSON.parse(response);
            var labels = [];
            var jumlah_produk = [];
            var color = '#FFC0CB'; // Warna solid yang akan digunakan untuk seluruh pie chart

            data.forEach(function(item) {
                labels.push(item.nama_bahan);
                jumlah_produk.push(item.jumlah_produk);
            });

            // Menyiapkan konfigurasi pie chart
            var config = {
                type: 'bar',
                data: {
                    datasets: [{
                        data: jumlah_produk,
                        backgroundColor: color, // Menggunakan satu warna untuk semua bagian
                        label: 'Jumlah Produk'
                    }],
                    labels: labels
                },
                options: {
                    responsive: true,
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Persentase Jumlah Produk Berdasarkan Bahan Kecantikan'
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            };

            // Menggambar pie chart
            var ctx = document.getElementById('BahanChart').getContext('2d');
            var BahanChart = new Chart(ctx, config);
        },
        error: function(xhr, status, error) {
            console.error("Error fetching data: ", error);
        }
    });

    // masalh_kulit
    $.ajax({
        type: 'GET',
        url: '../php/get_analytic.php',
        data: {
            functionName: 'getDataSkinProblems',
        },
        success: function(response) {
            let data = JSON.parse(response);
            console.log("Data received:", data); // Debug: Log data yang diterima
            let labels = data.map(item => item.nama_masalah);
            let values = data.map(item => item.jumlah_pengguna);
            console.log("Labels:", labels); // Debug: Log labels yang dihasilkan
            console.log("Values:", values); // Debug: Log values yang dihasilkan
            let backgroundColors = [
                'rgba(255, 99, 132, 0.6)',
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(153, 102, 255, 0.6)',
                'rgba(255, 159, 64, 0.6)',
                'rgba(199, 199, 199, 0.6)',
                'rgba(83, 102, 255, 0.6)',
                'rgba(255, 99, 255, 0.6)',
                'rgba(99, 199, 64, 0.6)',
            ];
            let borderColors = [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(199, 199, 199, 1)',
                'rgba(83, 102, 255, 1)',
                'rgba(255, 99, 255, 1)',
                'rgba(99, 199, 64, 1)',
            ];
    
            // Mendefinisikan chart untuk masalah kulit
            var ctxProblems = document.getElementById('problemSkinChart').getContext('2d');
            var dataProblems = {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pengguna',
                    data: values,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            };
    
            var problemSkinChart = new Chart(ctxProblems, {
                type: 'bar',
                data: dataProblems,
                options: {
                    plugins: {
                        datalabels: {
                            formatter: (value, context) => {
                                let sum = context.dataset.data.reduce((a, b) => a + b, 0);
                                console.log("Sum of data:", sum); // Debug: Log sum of data
                                let percentage = (value * 100 / sum).toFixed(2) + "%";
                                console.log("Value:", value, "Percentage:", percentage); // Debug: Log each value and its percentage
                                return percentage;
                            },
                            color: '#fff',
                            display: 'auto' // Display always
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error fetching data for skin problems chart: ", error);
        }
    });
    
    

}

$(document).ready(function() {
    getData();
});
