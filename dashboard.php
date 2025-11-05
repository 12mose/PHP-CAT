<?php
include 'includes/header.php';

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get user's borrowed books
$query = "SELECT b.title, b.author, bb.borrow_date, bb.return_date, bb.status 
          FROM borrowed_books bb 
          JOIN books b ON bb.book_id = b.book_id 
          WHERE bb.student_id = ? 
          ORDER BY bb.borrow_date DESC";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['student_id']]);
$borrowed_books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Student Dashboard</h2>
    <p>Welcome back, <?php echo $_SESSION['username']; ?>!</p>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Borrowed Books</h5>
                </div>
                <div class="card-body">
                    <?php if(count($borrowed_books) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Borrow Date</th>
                                        <th>Return Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($borrowed_books as $book): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($book['borrow_date'])); ?></td>
                                            <td><?php echo $book['return_date'] ? date('M j, Y', strtotime($book['return_date'])) : 'Not set'; ?></td>
                                            <td>
                                                <span class="badge <?php echo $book['status'] == 'borrowed' ? 'bg-warning' : 'bg-success'; ?>">
                                                    <?php echo ucfirst($book['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">You haven't borrowed any books yet.</p>
                        <a href="books.php" class="btn btn-primary">Browse Books</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="books.php" class="btn btn-primary">Browse Books</a>
                        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Account Info</h5>
                </div>
                <div class="card-body">
                    <p><strong>Student ID:</strong> <?php echo $_SESSION['student_id']; ?></p>
                    <p><strong>Username:</strong> <?php echo $_SESSION['username']; ?></p>
                    <p><strong>Role:</strong> <?php echo $_SESSION['is_admin'] ? 'Administrator' : 'Student'; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>