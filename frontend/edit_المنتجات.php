**edit_المنتجات.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Get product ID from URL
$id = $_GET['id'];

// Fetch product details via AJAX
$js = "
    <script>
        $(document).ready(function() {
            $.get('../backend/المنتجات.php?id=" . $id . "')
                .done(function(data) {
                    $('#product_name').val(data.product_name);
                    $('#product_description').val(data.product_description);
                    $('#product_price').val(data.product_price);
                });
        });
    </script>
";

// Include header and JS
include 'header.php';
echo $js;

// Form
?>
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">تعديل المنتج</h2>
    <form id="edit-product-form" class="space-y-4">
        <div>
            <label for="product_name" class="text-slate-900 text-sm font-bold">اسم المنتج:</label>
            <input type="text" id="product_name" name="product_name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500">
        </div>
        <div>
            <label for="product_description" class="text-slate-900 text-sm font-bold">وصف المنتج:</label>
            <textarea id="product_description" name="product_description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
        </div>
        <div>
            <label for="product_price" class="text-slate-900 text-sm font-bold">سعر المنتج:</label>
            <input type="number" id="product_price" name="product_price" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500">
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ التغييرات</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#edit-product-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/المنتجات.php',
                data: $(this).serialize(),
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_المنتجات.php';
                    } else {
                        alert('Error: ' + data.message);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php echo $js; ?>


**footer.php**

</body>
</html>


**backend/المنتجات.php**

<?php
// Get product ID from URL
$id = $_GET['id'];

// Fetch product details from database
$product = fetchProduct($id);

// Update product details
if (isset($_POST['product_name']) && isset($_POST['product_description']) && isset($_POST['product_price'])) {
    $product_name = $_POST['product_name'];
    $product_description = $_POST['product_description'];
    $product_price = $_POST['product_price'];

    // Update product in database
    updateProduct($id, $product_name, $product_description, $product_price);

    // Return success message
    echo json_encode(array('success' => true, 'message' => 'تم تعديل المنتج بنجاح'));
} else {
    // Return product details
    echo json_encode(array('product_name' => $product['product_name'], 'product_description' => $product['product_description'], 'product_price' => $product['product_price']));
}

// Functions
function fetchProduct($id) {
    // Fetch product from database
    $product = array();
    // ...
    return $product;
}

function updateProduct($id, $product_name, $product_description, $product_price) {
    // Update product in database
    // ...
}
?>