<?php
session_start();
include "koneksi.php";

// Ambil data produk dari URL
$products = isset($_GET['products']) ? json_decode(urldecode($_GET['products']), true) : [];
$recommendations = isset($_GET['recommendations']) ? urldecode($_GET['recommendations']) : '';

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi Produk</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
    <!-- <div class="main-content">
        <header>
            <h1>Hasil Rekomendasi Produk</h1>
        </header>
        <div class="container">
            <div class="recommendation-info">
                <h2>Rekomendasi:</h2>
                <p><?php echo $recommendations; ?></p>
            </div>
           
        </div>
    </div> -->
    <div class="main-content">
        <header>
            <h1>Hasil Rekomendasi Produk</h1>
        </header>
        <div class="container">
            <div class="recommendation-info">
                <h2>Rekomendasi:</h2>
                <?php
                if (isset($_GET['recommendations'])) {
                    $recommendations = urldecode($_GET['recommendations']);
                    // Misalkan rekomendasi dipisahkan oleh baris baru
                    $recommendationArray = preg_split('/\r\n|[\r\n]/', $recommendations);
                    foreach ($recommendationArray as $recommendation) {
                        echo '<p>' . htmlspecialchars($recommendation) . '</p>';
                    }
                } else {
                    echo '<p>Tidak ada rekomendasi.</p>';
                }
                ?>
            </div>
        </div>
    </div>


</body>
</html>
