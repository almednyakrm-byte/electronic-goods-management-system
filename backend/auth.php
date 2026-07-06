<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Please enter both username and password'));
        exit;
    }

    // Prepare the SQL query to select the user
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $_POST['username']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows == 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        exit;
    }

    // Fetch the user data
    $user = $result->fetch_assoc();

    // Verify the password
    if (!password_verify($_POST['password'], $user['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        exit;
    }

    // If the password is correct, log the user in
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Please enter all required fields'));
        exit;
    }

    // Check if the password and confirm password match
    if ($_POST['password'] != $_POST['confirm_password']) {
        echo json_encode(array('status' => 'error', 'message' => 'Passwords do not match'));
        exit;
    }

    // Prepare the SQL query to insert the new user
    $stmt = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['username'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT));
    $stmt->execute();

    // If the user is created successfully, return a success message
    echo json_encode(array('status' => 'success', 'message' => 'User created successfully'));
    exit;
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('status' => 'logged_out'));
    exit;
}
?>


This code handles user authentication and registration using prepared statements to prevent SQL injection. It also checks for secure input fields and uses password hashing to store passwords securely. The code returns JSON responses for AJAX calls to indicate the user's status.