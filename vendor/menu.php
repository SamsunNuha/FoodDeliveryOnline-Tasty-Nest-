<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];

// Get restaurant ID
$stmt = $conn->prepare("SELECT id, name FROM restaurants WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}
$restaurant = $res->fetch_assoc();
$restaurant_id = $restaurant['id'];

$success = '';
$error = '';

// Add Menu Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'] ?: NULL;
    $image = trim($_POST['image']) ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60';
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    $insert = $conn->prepare("INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image, is_available) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert->bind_param("iissdsi", $restaurant_id, $category_id, $name, $description, $price, $image, $is_available);
    if($insert->execute()) {
        $success = "Menu item added successfully!";
    } else {
        $error = "Failed to add menu item.";
    }
}

// Delete Item
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $del = $conn->prepare("DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?");
    $del->bind_param("ii", $del_id, $restaurant_id);
    if($del->execute()){
        header("Location: menu.php?success=deleted");
        exit();
    }
}

// Fetch Menu Items
$menu_stmt = $conn->prepare("SELECT m.*, c.name as category_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id WHERE m.restaurant_id = ? ORDER BY m.created_at DESC");
$menu_stmt->bind_param("i", $restaurant_id);
$menu_stmt->execute();
$items = $menu_stmt->get_result();

// Fetch categories for dropdown
$cat_res = $conn->query("SELECT * FROM categories");

include '../includes/header.php';
?>

<style>
    body { background-color: #f4f6f9 !important; } /* Soft, professional dashboard background */
</style>

<div class="container py-5 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage <span class="text-brand">Menu</span></h2>
        <a href="dashboard.php" class="btn btn-outline-dark rounded-pill"><i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard</a>
    </div>

    <?php if($success): ?> <div class="alert alert-success"><?= $success ?></div> <?php endif; ?>
    <?php if(isset($_GET['success'])): ?> <div class="alert alert-success">Item deleted successfully!</div> <?php endif; ?>
    <?php if($error): ?> <div class="alert alert-danger"><?= $error ?></div> <?php endif; ?>

    <div class="row">
        <!-- Add Item Form -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-plus-circle text-brand"></i> Add New Item</h5>
                    <form method="POST">
                        <input type="hidden" name="add_item" value="1">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Item Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="Spicy Chicken Burger">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Select Category...</option>
                                <?php while($cat = $cat_res->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required placeholder="12.99">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Ingredients..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Image URL</label>
                            <input type="url" name="image" class="form-control" placeholder="https://...">
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_available" id="is_available" checked>
                            <label class="form-check-label" for="is_available">Available for Order</label>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">Add Item</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Items List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Your Menu Items</h5>
                    
                    <?php if($items->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <tbody>
                                    <?php while($item = $items->fetch_assoc()): ?>
                                        <tr>
                                            <td style="width: 80px;">
                                                <img src="<?= $item['image'] ?>" class="rounded-3 object-fit-cover" style="width: 60px; height: 60px;">
                                            </td>
                                            <td>
                                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($item['category_name'] ?: 'Uncategorized') ?></small>
                                            </td>
                                            <td class="fw-bold text-dark">$<?= number_format($item['price'], 2) ?></td>
                                            <td>
                                                <?php if($item['is_available']): ?>
                                                    <span class="badge bg-success rounded-pill px-3">Available</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3">Hidden</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="menu.php?delete=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Are you sure you want to delete this item?');">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-burger fs-1 mb-3"></i>
                            <p>You haven't added any menu items yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
