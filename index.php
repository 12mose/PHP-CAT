<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-primary">Welcome to RP Karongi Library</h1>
                <p class="lead">Discover thousands of books and expand your knowledge with our digital library management system.</p>
                <div class="mt-4">
                    <?php if(!isset($_SESSION['username'])): ?>
                        <a href="register.php" class="btn btn-primary btn-lg me-3">Get Started</a>
                    <?php endif; ?>
                    <a href="books.php" class="btn btn-outline-primary btn-lg">Browse Books</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="library-icon">📚</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Our Library?</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div style="font-size: 3rem;">📖</div>
                        <h5 class="card-title mt-3">Extensive Collection</h5>
                        <p class="card-text">Access thousands of books across various categories and academic subjects.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div style="font-size: 3rem;">💻</div>
                        <h5 class="card-title mt-3">Digital Management</h5>
                        <p class="card-text">Manage your borrowed books and requests through our online platform easily.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div style="font-size: 3rem;">⏰</div>
                        <h5 class="card-title mt-3">24/7 Access</h5>
                        <p class="card-text">Access library services anytime, anywhere with our web application.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section bg-primary text-white py-4">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <h4>5000+</h4>
                <p>Books Available</p>
            </div>
            <div class="col-md-3">
                <h4>2000+</h4>
                <p>Registered Students</p>
            </div>
            <div class="col-md-3">
                <h4>50+</h4>
                <p>Book Categories</p>
            </div>
            <div class="col-md-3">
                <h4>24/7</h4>
                <p>Service Available</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-heading mb-4">Contact Us</h2>
                <p class="mb-4">Have questions? We'd love to hear from you.</p>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div style="font-size: 2rem;">📍</div>
                        <p>RP Karongi College<br>Karongi, Rwanda</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="font-size: 2rem;">📞</div>
                        <p>+250 788 123 456</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="font-size: 2rem;">✉️</div>
                        <p>library@karongi.rp.ac.rw</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>