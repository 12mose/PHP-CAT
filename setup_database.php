<?php
// This file creates the database and tables
// Run this file ONLY ONCE in your browser to set up the database

include 'config/database.php';

try {
    // First, create database if it doesn't exist
    $temp_conn = new PDO("mysql:host=localhost", "root", "");
    $temp_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $temp_conn->exec("CREATE DATABASE IF NOT EXISTS library_db");
    echo "Database 'library_db' created successfully!<br>";
    
    // Now use the database
    $database = new Database();
    $db = $database->getConnection();

    // Create users table
    $query = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(50) UNIQUE NOT NULL,
        username VARCHAR(100) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        is_admin BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($query);
    echo "Users table created successfully!<br>";

    // Create books table
    $query = "CREATE TABLE IF NOT EXISTS books (
        book_id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        availability_status ENUM('available', 'borrowed') DEFAULT 'available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($query);
    echo "Books table created successfully!<br>";

    // Create borrowed_books table
    $query = "CREATE TABLE IF NOT EXISTS borrowed_books (
        borrow_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(50) NOT NULL,
        book_id INT NOT NULL,
        borrow_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        return_date DATE,
        status ENUM('borrowed', 'returned') DEFAULT 'borrowed',
        FOREIGN KEY (student_id) REFERENCES users(student_id) ON DELETE CASCADE,
        FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
    )";
    $db->exec($query);
    echo "Borrowed books table created successfully!<br>";

    // Add some sample books
    $sample_books = [
        ['Introduction to PHP', 'John Smith', 'Programming'],
        ['Web Development Basics', 'Sarah Johnson', 'Web Development'],
        ['Database Design', 'Mike Brown', 'Database'],
        ['JavaScript Fundamentals', 'Emma Wilson', 'Programming'],
        ['Bootstrap Framework', 'David Lee', 'Web Development']
    ];

    $insert_query = "INSERT INTO books (title, author, category) VALUES (?, ?, ?)";
    $stmt = $db->prepare($insert_query);
    
    foreach($sample_books as $book) {
        $stmt->execute([$book[0], $book[1], $book[2]]);
    }
    echo "Sample books added successfully!<br>";

    echo "<h3 style='color: green;'>Database setup completed successfully!</h3>";
    echo "<p>You can now <a href='index.php'>go to the homepage</a></p>";
    echo "<p><strong>Important:</strong> Delete this file after setup for security.</p>";

} catch(PDOException $exception) {
    echo "Error: " . $exception->getMessage();
}
?>