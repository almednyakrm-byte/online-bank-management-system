<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    $response = array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']);
    echo json_encode($response);
    exit;
}

// Check if the user is attempting to register or login
if (isset($_POST['action'])) {
    // Check if the action is to register a new user
    if ($_POST['action'] == 'register') {
        // Check if the required fields are present in the request
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Sanitize the input fields to prevent SQL injection
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and email are unique in the database
            $query = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
            $query->bindParam(':username', $username);
            $query->bindParam(':email', $email);
            $query->execute();
            $result = $query->fetch();

            // If the username or email is already taken, return an error response
            if ($result) {
                $response = array('status' => 'error', 'message' => 'Username or email already taken');
                echo json_encode($response);
                exit;
            }

            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $query = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $query->bindParam(':username', $username);
            $query->bindParam(':email', $email);
            $query->bindParam(':password', $hashed_password);
            $query->execute();

            // Return a success response with the new user's ID
            $response = array('status' => 'success', 'user_id' => $db->lastInsertId());
            echo json_encode($response);
            exit;
        } else {
            // If the required fields are missing, return an error response
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the action is to login an existing user
    elseif ($_POST['action'] == 'login') {
        // Check if the required fields are present in the request
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Sanitize the input fields to prevent SQL injection
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username exists in the database
            $query = $db->prepare("SELECT * FROM users WHERE username = :username");
            $query->bindParam(':username', $username);
            $query->execute();
            $result = $query->fetch();

            // If the username does not exist, return an error response
            if (!$result) {
                $response = array('status' => 'error', 'message' => 'Invalid username or password');
                echo json_encode($response);
                exit;
            }

            // Verify the password using password_verify()
            if (password_verify($password, $result['password'])) {
                // If the password is correct, log the user in and return their ID
                $_SESSION['user_id'] = $result['id'];
                $response = array('status' => 'success', 'user_id' => $result['id']);
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, return an error response
                $response = array('status' => 'error', 'message' => 'Invalid username or password');
                echo json_encode($response);
                exit;
            }
        } else {
            // If the required fields are missing, return an error response
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            echo json_encode($response);
            exit;
        }
    }
}

// Check if the user is attempting to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array('status' => 'success', 'message' => 'Logged out successfully');
    echo json_encode($response);
    exit;
}

// If no action is specified, return a JSON response indicating the user's status
$response = array('status' => 'logged_out');
echo json_encode($response);
exit;