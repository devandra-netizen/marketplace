<?php
require "../config/database.php";

// ambil users
$users = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT id, name FROM users
"));

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard - <?= $store['store_name'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

<div class="flex min-h-screen">
    <?php include "../templates/admin/sidebar.php"; ?>

    <main class="flex-1 p-6 lg:p-10">
        
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard Seller</h1>
                <p class="text-slate-500">Selamat datang kembali, <span class="font-semibold text-blue-600"><?= $users['name'] ?></span></p>
            </div>   
        </header>

    </main>
</div>

</body>
</html>