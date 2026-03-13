<?php
require_once 'autoload.php';
session_start();
use App\Config\Database;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = :user AND password = :pass";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user', $user);
    $stmt->bindParam(':pass', $pass);
    $stmt->execute();
    
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['user_id'] = $data['id_user'];

        if ($data['role'] === 'Admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pekutatan Stay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200 p-10 border border-slate-100">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-emerald-600">Pekutatan<span class="text-slate-800">Stay.</span></h1>
            <p class="text-slate-500 mt-2 font-medium">Selamat datang kembali!</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl text-sm font-bold mb-6 text-center border border-rose-100 italic">
                ⚠️ <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] === 'registered'): ?>
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl text-sm font-bold mb-6 text-center border border-emerald-100 italic">
                🎉 Akun berhasil dibuat! Silakan login.
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div class="relative">
                <input type="text" name="username" placeholder="Username" required 
                       class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all text-slate-700">
            </div>
            
            <div class="relative">
                <input type="password" name="password" placeholder="Password" required 
                       class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all text-slate-700">
            </div>

            <button type="submit" 
                    class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-emerald-600 shadow-xl shadow-slate-200 transition-all active:scale-95 mt-4">
                Masuk Ke Sistem
            </button>
        </form>

        <div class="mt-10 pt-8 border-t border-slate-100 text-center">
            <p class="text-slate-400 text-sm mb-4">Belum memiliki akun?</p>
            <a href="register.php" 
               class="inline-block w-full py-4 border-2 border-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-50 transition-all">
                Daftar Akun Baru
            </a>
        </div>
    </div>

</body>
</html>