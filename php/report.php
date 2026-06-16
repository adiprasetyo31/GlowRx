<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Report</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="../img/logo.png" alt="">
            <span>GlowRX</span>
        </div>
        <nav>
            <ul>
                <li><i class='bx bxs-dashboard'></i><a href="homepage.php" >Dashboard</a></li>
                <li><i class='bx bx-bar-chart-alt-2'></i><a href="analytic.php">Analytics</a></li>
                <li><i class='bx bx-store-alt'></i><a href="produk.php">Product</a></li>
                <li><i class='bx bx-bulb'></i><a href="ai.php">Recommendation AI</a></li>
                <li><i class='bx bx-bar-chart-alt'></i><a href="report.php">Report</a></li>
                <li><i class='bx bxs-log-out'></i><a href="../index.php">Logout</a></li>
            </ul>
        </nav>
        <div class="user-info">
            <img src="../img/manager.jpg" alt="User">
            <span>Adi Prasetyo<br>Manager</span>
        </div>
    </div>

    <div class="main-content">
        <header>
            <h1>Report</h1>
        </header>
        <section class="card-product">
            <h2>Grafik Pemasukan dan Pengeluaran</h2>
            <div id="filter-container">
                <a href="?filter=bulanan" class="filter-button">Bulanan</a>
                <a href="?filter=tahunan" class="filter-button">Tahunan</a>
            </div>
            <?php $filter = isset($_GET['filter']) ? $_GET['filter'] : 'bulanan'; ?>
            <?php $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y'); ?>
            <?php if ($filter == 'bulanan') { ?>
            <div class="filter-select-container">
                <label for="year-select">Pilih Tahun:</label>
                <select id="year-select" class="filter-select" onchange="location = this.value;">
                    <option value="?filter=bulanan&year=2020" <?php if ($year == 2020) echo 'selected'; ?>>2020</option>
                    <option value="?filter=bulanan&year=2021" <?php if ($year == 2021) echo 'selected'; ?>>2021</option>
                    <option value="?filter=bulanan&year=2022" <?php if ($year == 2022) echo 'selected'; ?>>2022</option>
                    <option value="?filter=bulanan&year=2023" <?php if ($year == 2023) echo 'selected'; ?>>2023</option>
                    <option value="?filter=bulanan&year=2024" <?php if ($year == 2024) echo 'selected'; ?>>2024</option>
                </select>
            </div>
            <?php } ?>
            <canvas id="reportChart" width="400" height="200"></canvas>
        </section>
    
        <section class="card-product">
            <h2>Pemasukan dan Pengeluaran</h2>
            <div class="buttons">
                <button id="btn-all" onclick="filterTable('all')">All Data</button>
                <button id="btn-pemasukan" onclick="filterTable('pemasukan')">Pemasukan</button>
                <button id="btn-pengeluaran" onclick="filterTable('pengeluaran')">Pengeluaran</button>
            </div>
            <div class="table-responsive" id="tableWrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'koneksi.php';

                        $query = "
                            SELECT p.nama, pm.jumlah, pm.tanggal_pemasukan AS tanggal, 'pemasukan' AS tipe, pm.deskripsi 
                            FROM pemasukan pm 
                            JOIN produk p ON pm.id_produk = p.id_produk
                            UNION ALL
                            SELECT p.nama, pg.jumlah, pg.tanggal_pengeluaran AS tanggal, 'pengeluaran' AS tipe, pg.deskripsi 
                            FROM pengeluaran pg 
                            JOIN produk p ON pg.id_produk = p.id_produk
                            ORDER BY tanggal DESC
                        ";

                        $result = $conn->query($query);

                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['jumlah']}</td>
                                    <td>{$row['tanggal']}</td>
                                    <td>{$row['tipe']}</td>
                                    <td>{$row['deskripsi']}</td>
                                </tr>";
                        }

                        $conn->close();
                        ?>

                    </tbody>
                </table>
            </div>
            <div class="table-navigation">
                <button class="nav-button" id="prevButton"><i class='bx bx-chevron-left'></i>Previous</button>
                <button class="nav-button" id="nextButton">Next<i class='bx bx-chevron-right'></i></button>
            </div>
        </section>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('reportChart').getContext('2d');
            const urlParams = new URLSearchParams(window.location.search);
            const filter = urlParams.get('filter') || 'bulanan';
            const year = urlParams.get('year') || new Date().getFullYear();
            
            fetch(`get_report_data.php?filter=${filter}&year=${year}`)
                .then(response => response.json())
                .then(data => {
                    const reportChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: data.dates,
                            datasets: [
                                {
                                    label: 'Pemasukan',
                                    data: data.pemasukan,
                                    borderColor: 'rgba(75, 192, 192, 1)',
                                    borderWidth: 1,
                                    fill: false
                                },
                                {
                                    label: 'Pengeluaran',
                                    data: data.pengeluaran,
                                    borderColor: 'rgba(255, 99, 132, 1)',
                                    borderWidth: 1,
                                    fill: false
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                x: {
                                    beginAtZero: true
                                },
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
        });
        
        // tabel pemasukan pengeluaran dan pemasukan 
        function filterTable(filter) {
            var rows = document.querySelectorAll('#tableWrapper tbody tr');
            
            rows.forEach(function(row) {
                var tipe = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    row.style.display = (tipe === filter) ? '' : 'none';
                }
            });
        }

        // Initial filter to show all data
        filterTable('all');

        // Navigation
        var tableWrapper = document.getElementById('tableWrapper');
        var prevButton = document.getElementById('prevButton');
        var nextButton = document.getElementById('nextButton');
        var rowsPerPage = 10; 
        var currentPage = 0;

        function showPage(page) {
            var rows = tableWrapper.querySelectorAll('tbody tr');
            var totalPages = Math.ceil(rows.length / rowsPerPage);

            rows.forEach((row, index) => {
                row.style.display = 'none';
            });

            for (var i = page * rowsPerPage; i < (page + 1) * rowsPerPage && i < rows.length; i++) {
                rows[i].style.display = 'table-row';
            }

            prevButton.disabled = page === 0;
            nextButton.disabled = page === totalPages - 1;
        }

        prevButton.addEventListener('click', function() {
            if (currentPage > 0) {
                currentPage--;
                showPage(currentPage);
            }
        });

        nextButton.addEventListener('click', function() {
            var rows = tableWrapper.querySelectorAll('tbody tr');
            var totalPages = Math.ceil(rows.length / rowsPerPage);
            if (currentPage < totalPages - 1) {
                currentPage++;
                showPage(currentPage);
            }
        });

        // warna pengeluaran dan pemasukan 
        showPage(currentPage);
        document.querySelectorAll('#tableWrapper tbody tr').forEach(function(row) {
        var tipeCell = row.querySelector('td:nth-child(4)');
        var tipe = tipeCell.textContent.toLowerCase();
        if (tipe === 'pemasukan') {
            tipeCell.style.color = 'green';
        } else if (tipe === 'pengeluaran') {
            tipeCell.style.color = 'red';
        }
    });


    </script>
</body>
</html>
