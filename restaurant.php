<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

$restaurant_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch restaurant details
// Since 999 is a dummy ID we used for seeding, we'll handle it specially if it's not in the DB
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE id = ?");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$restaurant = $stmt->get_result()->fetch_assoc();

if (!$restaurant && $restaurant_id === 999) {
    $restaurant = [
        'name' => 'Tasty Nest Premium',
        'description' => 'The finest collection of dishes from our top chefs. Quality and taste guaranteed.',
        'image' => '/OnlinefoodDelivery/assets/images/logo.png',
        'rating' => 5.0
    ];
}

if (!$restaurant) {
    echo "<div class='container py-5 text-center'><h2>Restaurant not found</h2><a href='index.php' class='btn btn-warning'>Back to Home</a></div>";
    include 'includes/footer.php';
    exit();
}

// Fetch menu items for this restaurant
$item_stmt = $conn->prepare("SELECT m.*, c.name as category_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id WHERE m.restaurant_id = ? AND m.is_available = 1");
$item_stmt->bind_param("i", $restaurant_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>

<div class="container py-5 fade-in">
    <div class="row mb-5 align-items-center">
        <div class="col-md-4">
            <img src="<?= $restaurant['image'] ?>" class="img-fluid rounded-4 shadow-sm border" alt="<?= htmlspecialchars($restaurant['name']) ?>">
        </div>
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($restaurant['name']) ?></li>
                </ol>
            </nav>
            <h1 class="fw-bold display-4"><?= htmlspecialchars($restaurant['name']) ?></h1>
            <p class="lead text-muted"><?= htmlspecialchars($restaurant['description']) ?></p>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                    <i class="fa-solid fa-star me-1"></i> <?= number_format($restaurant['rating'], 1) ?> Rating
                </span>
                <span class="text-muted"><i class="fa-solid fa-clock me-1"></i> 20-30 mins</span>
                <span class="text-muted"><i class="fa-solid fa-motorcycle me-1"></i> Free Delivery</span>
            </div>
        </div>
    </div>

    <hr class="mb-5">

    <h3 class="fw-bold mb-4">Our <span class="text-brand">Menu</span></h3>
    <div class="row g-4">
        <?php if ($items->num_rows > 0): ?>
            <?php while($item = $items->fetch_assoc()): ?>
                <?php 
                $image = $item['image'] ? $item['image'] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=60';
                ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card food-card h-100 shadow-sm">
                        <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                                <span class="badge bg-dark">$<?= number_format($item['price'], 2) ?></span>
                            </div>
                            <p class="text-muted small mb-2"><i class="fa-solid fa-tag text-brand"></i> <?= htmlspecialchars($item['category_name']) ?></p>
                            <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars(substr($item['description'], 0, 60)) ?>...</p>
                            
                            <div class="mt-auto cart-control-container" 
                                 data-id="<?= $item['id'] ?>" 
                                 data-name="<?= htmlspecialchars(addslashes($item['name']), ENT_QUOTES) ?>" 
                                 data-price="<?= $item['price'] ?>" 
                                 data-image="<?= htmlspecialchars($image, ENT_QUOTES) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No items available for this restaurant yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
