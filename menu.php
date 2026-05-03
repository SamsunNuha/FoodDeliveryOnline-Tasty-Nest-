<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$restaurant_id = isset($_GET['restaurant']) ? (int)$_GET['restaurant'] : 0;

$query = "SELECT m.*, r.name as restaurant_name, c.name as category_name 
          FROM menu_items m 
          LEFT JOIN restaurants r ON m.restaurant_id = r.id 
          LEFT JOIN categories c ON m.category_id = c.id 
          WHERE m.is_available = 1";

$params = [];
$types = "";

if ($search !== '') {
    $query .= " AND (m.name LIKE ? OR r.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

if ($category_id > 0) {
    $query .= " AND m.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

if ($restaurant_id > 0) {
    $query .= " AND m.restaurant_id = ?";
    $params[] = $restaurant_id;
    $types .= "i";
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container py-5 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Explore Our <span class="text-brand">Menu</span></h2>
        
        <!-- Filter Form -->
        <form class="d-flex gap-2" method="GET" action="menu.php">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-dark" type="submit"><i class="fa-solid fa-search"></i></button>
        </form>
    </div>

    <div class="row g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while($item = $result->fetch_assoc()): ?>
                <?php 
                $image = $item['image'] ? $item['image'] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60';
                ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card food-card h-100 shadow-sm border-0">
                        <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                                <span class="badge bg-dark fs-6">$<?= number_format($item['price'], 2) ?></span>
                            </div>
                            <p class="text-muted small mb-2"><i class="fa-solid fa-store text-brand"></i> <?= htmlspecialchars($item['restaurant_name']) ?></p>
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
                <i class="fa-solid fa-plate-wheat fs-1 text-muted mb-3"></i>
                <h4>No items found</h4>
                <p class="text-muted">Try a different search term or category.</p>
                <a href="menu.php" class="btn btn-outline-warning">Clear Filters</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
