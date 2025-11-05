<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['username']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $book_id = $_GET['id'];
    
    // Delete the book
    $stmt = $db->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->execute([$book_id]);
}

header("Location: admin.php");
exit;
?>