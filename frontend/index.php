<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة السلع الإلكترونية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <header class="py-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-bold">نظام إدارة السلع الإلكترونية</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
    </header>
    <main class="container mx-auto p-4">
        <section class="mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً!</h2>
            <p class="text-lg">مرحباً بك في نظام إدارة السلع الإلكترونية.</p>
        </section>
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">إجمالي المنتجات</h3>
                <p id="total-products" class="text-lg"></p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">إجمالي المخزون</h3>
                <p id="total-stock" class="text-lg"></p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">إجمالي الطلبات</h3>
                <p id="total-orders" class="text-lg"></p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">إجمالي المبيعات</h3>
                <p id="total-sales" class="text-lg"></p>
            </div>
        </section>
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="products.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                إدارة المنتجات
            </a>
            <a href="stock.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                إدارة المخزون
            </a>
            <a href="orders.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                إدارة الطلبات
            </a>
        </section>
    </main>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-products').innerText = data.totalProducts;
                document.getElementById('total-stock').innerText = data.totalStock;
                document.getElementById('total-orders').innerText = data.totalOrders;
                document.getElementById('total-sales').innerText = data.totalSales;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>
</body>
</html>