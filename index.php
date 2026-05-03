<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center fade-in text-dark">
    <img src="/OnlinefoodDelivery/assets/images/logo.png" class="hero-logo-bg" alt="Logo Watermark">
    <div class="container hero-content py-5">
        <?php if(isset($_SESSION['user_name'])): ?>
            <h1 class="display-3 fw-bold mb-4">Welcome to <span class="text-brand">Tasty Nest,</span> <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
            <p class="font-stylish mb-5 text-secondary">Ready to order your favorite meal today?</p>
        <?php else: ?>
            <h1 class="display-3 fw-bold mb-4">Welcome to <span class="text-brand">Tasty Nest</span></h1>
            <p class="font-stylish mb-5 text-secondary">Get your favorite food delivered hot and fresh from premium restaurants near you.</p>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="menu.php" method="GET" class="d-flex gap-2 p-2 bg-white rounded-pill shadow-sm border">
                    <input type="text" name="search" class="form-control border-0 bg-transparent text-dark shadow-none ms-3" placeholder="Search for food, restaurants..." aria-label="Search">
                    <button class="btn btn-warning rounded-pill px-4 text-dark fw-bold" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-white">
    <div class="container fade-in">
        <h2 class="fw-bold mb-4">Top <span class="text-brand">Categories</span></h2>
        <div class="row g-4">
            <?php
            // Fetch categories (limit to 6)
            $stmt = $conn->prepare("SELECT * FROM categories LIMIT 6");
            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $colors = [
                        'Breakfast' => '#fff3e0',
                        'Lunch' => '#e8f5e9',
                        'Dinner' => '#f3e5f5',
                        'Juices & Beverages' => '#e1f5fe',
                        'Evening Snacks' => '#fbe9e7',
                        'Default' => '#f8f9fa'
                    ];

                    while($cat = $result->fetch_assoc()) {
                        $bgColor = isset($colors[$cat['name']]) ? $colors[$cat['name']] : $colors['Default'];
                        $image = $cat['image'] ? $cat['image'] : 'https://via.placeholder.com/150';
                        echo '
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="menu.php?category='.$cat['id'].'" class="text-decoration-none">
                                <div class="card food-card text-center py-4 border-0 shadow-sm" style="background-color: '.$bgColor.';">
                                    <div class="card-body">
                                        <div class="rounded-circle bg-white d-inline-block p-3 mb-3 shadow-sm">
                                            <i class="fa-solid fa-utensils fs-3 text-brand"></i>
                                        </div>
                                        <h6 class="card-title text-dark fw-bold mb-0">'.htmlspecialchars($cat['name']).'</h6>
                                    </div>
                                </div>
                            </a>
                        </div>';
                    }
                } else {
                    echo "<p class='text-muted'>No categories found. Adding some soon!</p>";
                }
            } else {
                echo "<p class='text-muted'>No categories found. Adding some soon!</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Featured Restaurants Section -->
<section class="py-5 bg-light">
    <div class="container fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Featured <span class="text-brand">Restaurants</span></h2>
            <a href="menu.php" class="text-brand text-decoration-none fw-bold">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php
            // Fetch top 3 featured restaurants
            $stmt = $conn->prepare("SELECT * FROM restaurants ORDER BY rating DESC LIMIT 3");
            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    while($rest = $result->fetch_assoc()) {
                        $image = $rest['image'] ? $rest['image'] : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60';
                        $rating = number_format($rest['rating'], 1);
                        echo '
                        <div class="col-md-4">
                            <div class="card food-card h-100">
                                <img src="'.$image.'" class="card-img-top" alt="'.htmlspecialchars($rest['name']).'">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title fw-bold text-dark mb-0">'.htmlspecialchars($rest['name']).'</h5>
                                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-star"></i> '.$rating.'</span>
                                    </div>
                                    <p class="card-text text-muted small">'.htmlspecialchars(substr($rest['description'], 0, 80)).'...</p>
                                    <a href="restaurant.php?id='.$rest['id'].'" class="btn btn-outline-warning w-100">View Menu</a>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo "<p class='text-muted'>No featured restaurants available at the moment.</p>";
                }
            } else {
                 echo "<p class='text-muted'>No featured restaurants available at the moment.</p>";
            }
            ?>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>
