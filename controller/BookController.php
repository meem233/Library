<?php
require_once __DIR__ . '/../model/BookModel.php';

function normalize_status($status)
{
    return $status === 'Unavailable' ? 'Unavailable' : 'Available';
}

function create_book_controller($request)
{
    $title = trim($request['title'] ?? '');
    $author = trim($request['author'] ?? '');
    $category = trim($request['category'] ?? '');
    $status = normalize_status($request['status'] ?? 'Available');

    if ($title === '' || $author === '' || $category === '') {
        return ['success' => false, 'message' => 'All fields are required'];
    }

    return insert_book($title, $author, $category, $status);
}

function list_books_controller()
{
    return fetch_all_books();
}

function update_book_controller($request)
{
    $id = (int) ($request['id'] ?? 0);
    $title = trim($request['title'] ?? '');
    $author = trim($request['author'] ?? '');
    $category = trim($request['category'] ?? '');
    $status = normalize_status($request['status'] ?? 'Available');

    if ($id <= 0 || $title === '' || $author === '' || $category === '') {
        return ['success' => false, 'message' => 'Invalid update request'];
    }

    return update_book($id, $title, $author, $category, $status);
}

function delete_book_controller($request)
{
    $id = (int) ($request['id'] ?? 0);

    if ($id <= 0) {
        return ['success' => false, 'message' => 'Invalid book id'];
    }

    return delete_book($id);
}
