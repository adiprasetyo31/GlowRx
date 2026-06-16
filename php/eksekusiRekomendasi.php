<?php
session_start();
use LucianoTonet\GroqPHP\Groq;

require '../vendor/autoload.php';
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productType = $_POST['product-type'] ?? '';
    $skinProblems = $_POST['skin-problem'] ?? [];
    $mainIngredient = $_POST['main-ingredient'] ?? '';
    $productDescription = $_POST['product-description'] ?? '';

    $prompt = "Rekomendasikan yang sesuai berdasarkan jenis kulit  $productType yang berbahan utama $mainIngredient dan memiliki masalah kulit " . implode($skinProblems) . ".";

    try {
        $groq = new Groq(GROQ_API_KEY);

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

        // Redirect ke hasil.php dengan rekomendasi
        header("Location: hasil.php?recommendations=" . urlencode($recommendations));
        exit();
    } catch (Exception $e) {
        $errorMessage = 'Error: ' . $e->getMessage();
        header("Location: rekomendasi.php?error=" . urlencode($errorMessage));
        exit();
    }
} else {
    // Redirect jika metode permintaan bukan POST
    header("Location: rekomendasi.php?error=invalid_method");
    exit();
}
?>
