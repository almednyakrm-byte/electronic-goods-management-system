<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <header class="bg-indigo-500 p-4 flex justify-between">
        <a href="index.php" class="text-lg font-bold">الرئيسية</a>
        <div class="flex items-center">
            <span class="mr-2"><?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="bg-indigo-700 hover:bg-indigo-800 px-4 py-2 rounded">تسجيل الخروج</a>
        </div>
    </header>
    <main class="p-4">
        <h1 class="text-2xl font-bold mb-4">المنتجات</h1>
        <div class="flex justify-between mb-4">
            <a href="create_المنتجات.php" class="bg-indigo-500 hover:bg-indigo-700 px-4 py-2 rounded">إضافة منتج جديد</a>
            <input type="search" id="search" class="px-4 py-2 rounded" placeholder="بحث...">
        </div>
        <table id="products" class="w-full text-center border border-indigo-500">
            <thead class="bg-indigo-500">
                <tr>
                    <th class="py-2">الاسم</th>
                    <th class="py-2">الوصف</th>
                    <th class="py-2">العمليات</th>
                </tr>
            </thead>
            <tbody id="products-tbody">
                <!-- Table data will be populated here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch products data from backend
        fetch('../backend/المنتجات.php')
            .then(response => response.json())
            .then(data => {
                const productsTbody = document.getElementById('products-tbody');
                data.forEach(product => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${product.name}</td>
                        <td>${product.description}</td>
                        <td>
                            <a href="edit_المنتجات.php?id=${product.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteProduct(${product.id})">حذف</button>
                        </td>
                    `;
                    productsTbody.appendChild(row);
                });
            });

        // Delete product
        function deleteProduct(id) {
            fetch('../backend/المنتجات.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted product from the table
                    const productsTbody = document.getElementById('products-tbody');
                    const rows = productsTbody.children;
                    for (let i = 0; i < rows.length; i++) {
                        const row = rows[i];
                        const idCell = row.cells[2].querySelector('button');
                        if (idCell && idCell.onclick.toString().includes(`deleteProduct(${id})`)) {
                            productsTbody.removeChild(row);
                            break;
                        }
                    }
                }
            });
        }

        // Search functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('products-tbody').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const nameCell = row.cells[0].textContent.toLowerCase();
                const descriptionCell = row.cells[1].textContent.toLowerCase();
                if (nameCell.includes(searchValue) || descriptionCell.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>