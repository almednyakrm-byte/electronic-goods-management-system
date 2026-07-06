**edit_الطلبات.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/الطلبات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Initialize form data
$form_data = [
    'name' => $data['name'],
    'description' => $data['description'],
];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الطلبات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h1 class="text-slate-900 text-2xl font-bold mb-4">تعديل الطلبات</h1>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="text-slate-900 block mb-2">اسم الطلب</label>
                <input type="text" id="name" name="name" value="<?= $form_data['name'] ?>" class="w-full p-2 text-slate-900 border border-slate-300 rounded">
            </div>
            <div>
                <label for="description" class="text-slate-900 block mb-2">وصف الطلب</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded"><?= $form_data['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ التعديلات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'PUT',
                    url: '../backend/الطلبات.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        window.location.href = 'list_الطلبات.php';
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/الطلبات.php**

<?php
// Validate session
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
// Replace with your actual database query
$data = [
    'id' => $id,
    'name' => 'اسم الطلب',
    'description' => 'وصف الطلب',
];

// Output data in JSON format
header('Content-Type: application/json');
echo json_encode($data);