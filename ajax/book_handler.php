<?php
require_once __DIR__ . '/../controller/BookController.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $response = create_book_controller($_POST);
        break;
    case 'list':
        $response = list_books_controller();
        break;
    case 'update':
        $response = update_book_controller($_POST);
        break;
    case 'delete':
        $response = delete_book_controller($_POST);
        break;
    default:
        $response = ['success' => false, 'message' => 'Invalid action'];
        break;
}

echo json_encode($response);
