<?php
session_start();
include "koneksi.php";
use LucianoTonet\GroqPHP\Groq;

require '../vendor/autoload.php'; // Pastikan path ke autoload.php sesuai

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form rekomendasi.php
    $productType = $_POST['product-type'] ?? '';
    $skinProblems = $_POST['skin-problem'] ?? [];
    $mainIngredient = $_POST['main-ingredient'] ?? '';

    // Persiapkan query dasar untuk mengambil produk
    $query = "SELECT * FROM produk 
    INNER JOIN tipekulit  ON produk.id_tipe_kulit = tipekulit.id_tipe_kulit 
    INNER JOIN jenis_produk  ON produk.id_jenis_produk = jenis_produk.id_jenis_produk 
    INNER JOIN bahan ON produk.id_bahan = bahan.id_bahan 
    INNER JOIN masalah_kulit ON produk.id_masalah_kulit = masalah_kulit.id_masalah_kulit ";

    $params = [];
    $whereClause = [];

    // Tambahkan kondisi berdasarkan input pengguna
    if (!empty($productType)) {
        $whereClause[] = "produk.id_jenis_produk = ?";
        $params[] = $productType;
    }

    if (!empty($skinProblems)) {
        $skinProblemsPlaceholders = implode(',', array_fill(0, count($skinProblems), '?'));
        $whereClause[] = "masalah_kulit.id_masalah_kulit IN ($skinProblemsPlaceholders)";
        $params = array_merge($params, $skinProblems);
    }

    if (!empty($mainIngredient)) {
        $whereClause[] = "bahan.nama = ?";
        $params[] = $mainIngredient;
    }

    // Gabungkan kondisi menjadi query utama
    if (!empty($whereClause)) {
        $query .= " WHERE " . implode(" AND ", $whereClause);
    }

    // Persiapkan dan eksekusi query
    $stmt = $conn->prepare($query);
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    // Ambil produk yang sesuai dengan kriteria
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();

    // Periksa apakah ada produk yang ditemukan
    if (count($products) > 0) {
        // Buat prompt untuk Groq berdasarkan input pengguna
        $prompt = "Rekomendasikan produk berdasarkan jenis kulit dan masalah kulit yang telah dipilih. Produk yang tersedia: ";
        foreach ($products as $product) {
            $prompt .= "Nama: {$product['nama']}, Deskripsi: {$product['deskripsi']}, Harga: {$product['harga']}. ";
        }

        try {
            // Inisialisasi Groq client dengan API key Anda
            $groq = new Groq('......'); // Ganti dengan API key Groq Anda

            // Lakukan permintaan kompletasi obrolan
            $chatCompletion = $groq->chat()->completions()->create([
                'model'    => 'mixtral-8x7b-32768', // Ganti dengan model yang Anda inginkan
                'messages' => [
                    [
                        
                        'role'    => 'user',
                        'content' => $prompt
                    ],
                ]
            ]);

            // Ekstrak rekomendasi dari respons
            $recommendations = $chatCompletion['choices'][0]['message']['content'];
        } catch (Exception $e) {
            $recommendations = 'Error: ' . $e->getMessage();
        }

        // Redirect ke hasil.php dengan produk dan rekomendasi
        header("Location: hasil.php?products=" . urlencode(json_encode($products)) . "&recommendations=" . urlencode($recommendations));
        exit();
    } else {
        // Redirect dengan pesan kesalahan jika tidak ada produk yang sesuai dengan kriteria
        header("Location: rekomendasi.php?error=no_products_found");
        exit();
    }
} else {
    // Redirect jika metode permintaan bukan POST
    header("Location: rekomendasi.php?error=invalid_method");
    exit();
}
?>
