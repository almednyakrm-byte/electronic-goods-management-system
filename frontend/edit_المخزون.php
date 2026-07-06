**edit_المخزون.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/المخزون.php?id=' . $id;
$response = json_decode(file_get_contents($url), true);

// Check if record exists
if (empty($response)) {
    echo 'Record not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit المخزون';
$mod_slug = 'المخزون';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>
        <form id="edit-form" class="bg-white p-4 rounded shadow-md">
            <input type="hidden" id="id" name="id" value="<?= $id ?>">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-slate-900">المخزون:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" value="<?= $response['name'] ?>">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المخزون.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $mod_slug ?>.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المخزون.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('success' => false, 'message' => 'ID not set'));
    exit;
}

// Get ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get record details
$sql = "SELECT * FROM المخزون WHERE id = '$id'";
$result = $conn->query($sql);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record details
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(array('success' => false, 'message' => 'Record not found'));
}

// Close connection
$conn->close();
?>


**backend/edit_المخزون.php**

<?php
// Check if ID is set
if (!isset($_POST['id'])) {
    echo json_encode(array('success' => false, 'message' => 'ID not set'));
    exit;
}

// Get ID
$id = $_POST['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to update record
$sql = "UPDATE المخزون SET name = '".$_POST['name']."' WHERE id = '$id'";
$result = $conn->query($sql);

// Check if update was successful
if ($result) {
    echo json_encode(array('success' => true, 'message' => 'Record updated successfully'));
} else {
    echo json_encode(array('success' => false, 'message' => 'Error updating record'));
}

// Close connection
$conn->close();
?>