<?php
include 'includes/header.php';

if(!isset($_SESSION['username']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$message = '';

// Add new book
if(isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    
    if(!empty($title) && !empty($author) && !empty($category)) {
        $query = "INSERT INTO books (title, author, category) VALUES (?, ?, ?)";
        $stmt = $db->prepare($query);
        if($stmt->execute([$title, $author, $category])) {
            $message = "<div class='alert alert-success'>Book added successfully!</div>";
        }
    }
}

// Get all books
$books = $db->query("SELECT * FROM books ORDER BY book_id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get all users
$users = $db->query("SELECT id, student_id, username, email, is_admin, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get all borrowed books
$borrowed = $db->query("SELECT bb.*, b.title, b.author, u.username 
                       FROM borrowed_books bb 
                       JOIN books b ON bb.book_id = b.book_id 
                       JOIN users u ON bb.student_id = u.student_id 
                       ORDER BY bb.borrow_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>👑 Admin Panel</h2>
        <span class="badge bg-warning fs-6">Administrator</span>
    </div>
    
    <?php echo $message; ?>

    <div class="row">
        <!-- Quick Stats -->
        <div class="col-12 mb-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5><?php echo count($books); ?></h5>
                            <p>Total Books</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5><?php echo count($users); ?></h5>
                            <p>Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h5><?php echo count(array_filter($borrowed, function($b) { return $b['status'] == 'borrowed'; })); ?></h5>
                            <p>Active Borrows</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5><?php echo count(array_filter($books, function($b) { return $b['availability_status'] == 'available'; })); ?></h5>
                            <p>Available Books</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Book Form -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ Add New Book</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" class="form-control" name="author" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" required>
                        </div>
                        <button type="submit" name="add_book" class="btn btn-primary w-100">Add Book</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Books Management -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📚 All Books (<?php echo count($books); ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($books as $book): ?>
                                    <tr>
                                        <td><?php echo $book['book_id']; ?></td>
                                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                                        <td><?php echo htmlspecialchars($book['category']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $book['availability_status'] == 'available' ? 'bg-success' : 'bg-warning'; ?>">
                                                <?php echo ucfirst($book['availability_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="delete_book.php?id=<?php echo $book['book_id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Delete this book?')">
                                                🗑️ Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>