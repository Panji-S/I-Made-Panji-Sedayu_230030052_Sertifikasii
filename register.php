<?php
session_start();
require_once 'autoload.php';
use App\Config\Database;

if (isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $user = $_POST['username'];
    $pass = $_POST['password']; // Disarankan menggunakan password_hash jika di produksi

    try {
        // Role otomatis diset sebagai 'Tamu' di query
        $query = "INSERT INTO users (username, password, role) VALUES (?, ?, 'Tamu')";
        $stmt = $db->prepare($query);
        if ($stmt->execute([$user, $pass])) {
            header("Location: login.php?status=registered");
            exit();
        }
    } catch (PDOException $e) {
        $message = "Username sudah ada, silakan pilih yang lain.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pekutatan Stay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200 p-10 border border-slate-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-emerald-600">Pekutatan<span class="text-slate-800">Stay.</span></h1>
            <p class="text-slate-500 mt-2 font-medium">Buat akun untuk mulai memesan</p>
        </div>

        <?php if ($message): ?>
            <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl text-sm font-bold mb-6 text-center border border-rose-100">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" required 
                   class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
            
            <input type="password" name="password" placeholder="Password" required 
                   class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all">

            <button type="submit" 
                    class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-emerald-600 shadow-lg transition-all active:scale-95 mt-2">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-8 text-slate-500 text-sm">
            Sudah punya akun? <a href="login.php" class="text-emerald-600 font-bold hover:underline">Login</a>
        </p>
    </div>
</body>
</html>