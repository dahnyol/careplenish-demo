<?php


require 'Validator.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $errors = [];

    // Server side form validation
    if (! Validator::string($_POST['body'], 1, 1000)) {
        $errors['body'] = 'Message must be between 1 and 1000 characters.';
    }

    
    if (! Validator::email($_POST['email'])) {
        $errors['body'] = 'Please enter a valid email.';
    }

    if (! Validator::phone($_POST['phone'])) {
        $errors['body'] = 'Please enter a valid phone number.';
    }

    // Set content type for JSON response
    header('Content-Type: application/json; charset=utf-8');

    if (!empty($errors)) {
        // Return error response
        echo json_encode([
            'status' => 'error',
            'errors' => $errors
        ], JSON_PRETTY_PRINT);
    } else {
        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Form submitted successfully',
            'data' => $_POST
        ], JSON_PRETTY_PRINT);
    }
}