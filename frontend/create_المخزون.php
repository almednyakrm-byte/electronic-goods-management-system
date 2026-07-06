**create_المخزون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $quantity = trim($_POST['quantity']);
    $price = trim($_POST['price']);

    // Check if fields are filled
    if (!empty($name) && !empty($description) && !empty($quantity) && !empty($price)) {
        // Insert data into database
        $sql = "INSERT INTO المخزون (name, description, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssds", $name, $description, $quantity, $price);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_المخزون.php');
        exit;
    } else {
        // Display error message
        $error = 'Please fill all fields';
    }
}

// Include header
require_once '../includes/header.php';

// Include premium Tailwind UI form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 font-bold text-lg mb-4">Create New المخزون</h2>
    <form action="" method="POST" class="space-y-4">
        <div class="flex flex-col">
            <label for="name" class="text-slate-900 font-bold text-sm mb-2">Name:</label>
            <input type="text" id="name" name="name" class="px-4 py-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="description" class="text-slate-900 font-bold text-sm mb-2">Description:</label>
            <textarea id="description" name="description" class="px-4 py-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <div class="flex flex-col">
            <label for="quantity" class="text-slate-900 font-bold text-sm mb-2">Quantity:</label>
            <input type="number" id="quantity" name="quantity" class="px-4 py-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="price" class="text-slate-900 font-bold text-sm mb-2">Price:</label>
            <input type="number" id="price" name="price" class="px-4 py-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 text-sm mt-4"><?= $error ?></p>
    <?php endif; ?>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_المخزون.js**
javascript
// Get form elements
const form = document.querySelector('form');

// Add event listener to form submit
form.addEventListener('submit', (e) => {
    // Prevent default form submission
    e.preventDefault();

    // Get form data
    const formData = new FormData(form);

    // Send AJAX request to backend
    fetch('../backend/المخزون.php', {
        method: 'POST',
        body: formData,
    })
    .then((response) => response.json())
    .then((data) => {
        // Redirect back to list page
        window.location.href = 'list_المخزون.php';
    })
    .catch((error) => console.error(error));
});


**Note:** Make sure to replace `../backend/المخزون.php` with the actual backend script that handles the form data. Also, ensure that the `list_المخزون.php` page is correctly configured to display the list of المخزون records.