<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowRX Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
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
                <li><i class='bx bxs-log-out'></i><a href="../index.php">Logout</a></li>
            </ul>
        </nav>
        <div class="user-info">
            <img src="../img/manager.jpg" alt="User">
            <span>Adi Prasetyo<br>Manager</span>
        </div>
    </div>
    <div class="main-content">
        <a class="nav-button" href="ai.php">Chat Bot</a>
        <header>
            <h1>Recommendation AI</h1>
        </header>
        <div class="container">
            <form method="POST" action="eksekusiRekomendasi.php">
                <div class="form-section"> 
                    <!-- type kulit kulit -->
                    <label for="product-type">Jenis kulit</label>
                    <select id="product-type" name="product-type">
                        <option>Berminyak</option>
                        <option>Kering</option>
                        <option>Kombinasi</option>
                        <option>Normal</option>
                    </select>
                </div>
                <div class="form-section"> 
                    <label for="main-ingredient">Bahan Utama Produk</label>
                    <select id="main-ingredient" name="main-ingredient">
                        <option value="Vitamin C">Vitamin C</option>
                        <option value="Asam Hialuronat">Asam Hialuronat</option>
                        <option value="Niacinamide">Niacinamide</option>
                        <option value="Ekstrak Aloe Vera">Ekstrak Aloe Vera</option>
                        <option value="Retinol">Retinol</option>
                        <option value="Asam Salisilat">Asam Salisilat</option>
                        <option value="Ekstrak Teh Hijau">Ekstrak Teh Hijau</option>
                        <option value="Shea Butter">Shea Butter</option>
                        <option value="Peptida">Peptida</option>
                        <option value="Ceramides">Ceramides</option>
                    </select>
                </div>

                <div class="form-section">
                    <!-- masalah kulit -->
                    <label for="skin-problem">Masalah Kulit</label>
                    <div class="checkbox-group" id="skin-problem">
                        <label>
                            <input type="checkbox" id="jerawat" name="skin-problem[]" value="Jerawat"> Jerawat
                        </label>
                        
                        <label>
                            <input type="checkbox" id="kemerahan" name="skin-problem[]" value="Kemerahan"> Kemerahan
                        </label>
                        
                        <label>
                            <input type="checkbox" id="kulitkusam" name="skin-problem[]" value="KulitKusam"> Kulit Kusam
                        </label>
                        
                        <label>
                            <input type="checkbox" id="penuaan" name="skin-problem[]" value="Penuaan"> Penuaan
                        </label>
                        
                        <label>
                            <input type="checkbox" id="kulitsensitif" name="skin-problem[]" value="KulitSensitif"> Kulit Sensitif
                        </label>
                        
                        <label>
                            <input type="checkbox" id="berkomedo" name="skin-problem[]" value="Berkomedo"> Berkomedo
                        </label>
                        
                        <label>
                            <input type="checkbox" id="kulittidakmerata" name="skin-problem[]" value="KulitTidakMerata"> Kulit Tidak Merata
                        </label>
                        
                        <label>
                            <input type="checkbox" id="flekhitam" name="skin-problem[]" value="FlekHitam"> Flek Hitam
                        </label>
                        
                        <label>
                            <input type="checkbox" id="keriput" name="skin-problem[]" value="Keriput"> Keriput
                        </label>
                    </div>
                </div>
                <div class="form-section">
                    <label for="product-description">Deskripsi Produk</label>
                    <textarea id="product-description" name="product-description"></textarea>
                </div>
                <button type="submit" class="nav-button">Generate</button>
            </form>
            
            <!-- <a class="generate-button" href="ai.html">Generate</a> -->
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>