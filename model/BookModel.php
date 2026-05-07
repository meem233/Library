<?php
require_once __DIR__ . '/../config/database.php';

function ensure_books_table($connection)
{
    $sql = "CREATE TABLE IF NOT EXISTS books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        category VARCHAR(120) NOT NULL,
        status ENUM('Available', 'Unavailable') NOT NULL DEFAULT 'Available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    return mysqli_query($connection, $sql);
}

function insert_book($title, $author, $category, $status)
{
    $connection = db_connect();
    if (!$connection) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }

    if (!ensure_books_table($connection)) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to prepare storage'];
    }

    $query = 'INSERT INTO books (title, author, category, status) VALUES (?, ?, ?, ?)';
    $statement = mysqli_prepare($connection, $query);

    if (!$statement) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to insert book'];
    }

    mysqli_stmt_bind_param($statement, 'ssss', $title, $author, $category, $status);
    $ok = mysqli_stmt_execute($statement);

    mysqli_stmt_close($statement);
    mysqli_close($connection);

    return ['success' => $ok, 'message' => $ok ? 'Book added' : 'Failed to add book'];
}

function fetch_all_books()
{
    $connection = db_connect();
    if (!$connection) {
        return ['success' => false, 'message' => 'Database connection failed', 'data' => []];
    }

    if (!ensure_books_table($connection)) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to prepare storage', 'data' => []];
    }

    $result = mysqli_query($connection, 'SELECT id, title, author, category, status FROM books ORDER BY id DESC');

    if (!$result) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Failed to fetch books', 'data' => []];
    }

    $books = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $books[] = $row;
    }

    mysqli_free_result($result);
    mysqli_close($connection);

    return ['success' => true, 'data' => $books];
}

function update_book($id, $title, $author, $category, $status)
{
    $connection = db_connect();
    if (!$connection) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }

    if (!ensure_books_table($connection)) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to prepare storage'];
    }

    $query = 'UPDATE books SET title = ?, author = ?, category = ?, status = ? WHERE id = ?';
    $statement = mysqli_prepare($connection, $query);

    if (!$statement) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to update book'];
    }

    mysqli_stmt_bind_param($statement, 'ssssi', $title, $author, $category, $status, $id);
    $ok = mysqli_stmt_execute($statement);
    $changed = mysqli_stmt_affected_rows($statement) >= 0;

    mysqli_stmt_close($statement);
    mysqli_close($connection);

    return ['success' => $ok && $changed, 'message' => ($ok && $changed) ? 'Book updated' : 'Failed to update book'];
}

function delete_book($id)
{
    $connection = db_connect();
    if (!$connection) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }

    if (!ensure_books_table($connection)) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to prepare storage'];
    }

    $query = 'DELETE FROM books WHERE id = ?';
    $statement = mysqli_prepare($connection, $query);

    if (!$statement) {
        mysqli_close($connection);
        return ['success' => false, 'message' => 'Unable to delete book'];
    }

    mysqli_stmt_bind_param($statement, 'i', $id);
    $ok = mysqli_stmt_execute($statement);

    mysqli_stmt_close($statement);
    mysqli_close($connection);

    return ['success' => $ok, 'message' => $ok ? 'Book deleted' : 'Failed to delete book'];
}
