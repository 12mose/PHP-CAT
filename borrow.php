<?php
include 'includes/header.php';

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if(!isset($_GET['book_id'])) {
    header("Location: books.php");
    exit;
}

$book_id = $_GET['book_id'];
include 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Check if book exists and is available
$stmt = $db->prepare("SELECT * FROM books WHERE book_id = ? AND availability_status = 'available'");
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$book) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Book not available for borrowing.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Borrow the book
$query = "INSERT INTO borrowed_books (student_id, book_id) VALUES (?, ?)";
$stmt = $db->prepare($query);

if($stmt->execute([$_SESSION['student_id'], $book_id])) {
    // Update book status
    $db->prepare("UPDATE books SET availability_status = 'borrowed' WHERE book_id = ?")->execute([$book_id]);
    $success = true;
} else {
    $success = false;
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header <?php echo $success ? 'bg-success' : 'bg-danger'; ?> text-white">
                    <h4 class="mb-0"><?php echo $success ? 'Success!' : 'Error'; ?></h4>
                </div>
                <div class="card-body text-center">
                    <?php if($success): ?>
                        <div style="font-size: 4rem;">✅</div>
                        <h4 class="text-success mt-3">Book Borrowed Successfully!</h4>
                        <p>You have successfully borrowed "<strong><?php echo htmlspecialchars($book['title']); ?></strong>"</p>
                        <div class="mt-4">
                            <a href="books.php" class="btn btn-primary me-2">Browse More Books</a>
                            <a href="dashboard.php" class="btn btn-outline-primary">Go to Dashboard</a>
                        </div>
                    <?php else: ?>
                        <div style="font-size: 4rem;">❌</div>
                        <h4 class="text-danger mt-3">Borrowing Failed</h4>
                        <p>There was an error borrowing the book. Please try again.</p>
                        <a href="books.php" class="btn btn-primary">Back to Books</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>