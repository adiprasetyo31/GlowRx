
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowRX Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
                <li><i class='bx bxs-log-out'></i><a href="#">Logout</a></li>
            </ul>
        </nav>
        <div class="user-info">
            <img src="../img/manager.jpg" alt="User">
            <span>Adi Prasetyo<br>Manager</span>
        </div>
    </div>
    <div class="main-content">
        <a class="nav-button" href="rekomendasi.php">Rekomendasi</a>
        <header>
            <h1>ChatBot GlowRX</h1>
        </header>
        <div class="chatbot">
            <div id="chatbox"></div>
                <form id="chatForm">
                    <label for="message"></label><br>
                        <input type="text" id="message" name="message" placeholder="Masukkan pesan..."  required>
                        <button class="nav-button" type="submit">Kirim</button>
                </form>
        </div>
    </div>
    <script src="chatbot.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>