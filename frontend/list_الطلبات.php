**list_الطلبات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
        }
        .header .nav-link {
            color: #fff;
        }
        .header .nav-link:hover {
            color: #fff;
        }
        .table {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            width: 50%;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 10px;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="header py-4">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="nav-link text-lg font-bold">الصفحة الرئيسية</a>
                <div class="flex items-center">
                    <div class="mr-4">
                        <img src="avatar.jpg" alt="Avatar" class="w-8 h-8 rounded-full">
                    </div>
                    <div class="text-lg font-bold"><?= $_SESSION['username'] ?></div>
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">تسجيل الخروج</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">الطلبات</h2>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_الطلبات.php'">إضافة طلب جديد</button>
        </div>
        <div class="search-bar mb-4">
            <input type="search" id="search" placeholder="بحث...">
            <button class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table w-full">
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>اسم الطلب</th>
                    <th>تاريخ الطلب</th>
                    <th>حالة الطلب</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = json_decode(file_get_contents('../backend/الطلبات.php'), true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?= $record['id'] ?></td>
                        <td><?= $record['name'] ?></td>
                        <td><?= $record['date'] ?></td>
                        <td><?= $record['status'] ?></td>
                        <td>
                            <button class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded" onclick="editRecord(<?= $record['id'] ?>)">تعديل</button>
                            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/الطلبات.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.id}</td>
                            <td>${record.name}</td>
                            <td>${record.date}</td>
                            <td>${record.status}</td>
                            <td>
                                <button class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded" onclick="editRecord(${record.id})">تعديل</button>
                                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function editRecord(id) {
            document.location = 'edit_الطلبات.php?id=' + id;
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا الطلب؟')) {
                fetch('../backend/الطلبات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف الطلب بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف الطلب');
                    }
                });
            }
        }
    </script>
</body>
</html>

Note: This code assumes that you have a backend PHP script (`../backend/الطلبات.php`) that returns a JSON array of records. The `edit_الطلبات.php` and `create_الطلبات.php` files are also assumed to exist.