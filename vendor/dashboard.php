<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];

// Check if vendor has a restaurant setup
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$restaurant_result = $stmt->get_result();
$has_restaurant = $restaurant_result->num_rows > 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_restaurant'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $address = trim($_POST['address']);
    // Simple image URL for now
    $image = trim($_POST['image']) ?: 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60';
    
    $insert_stmt = $conn->prepare("INSERT INTO restaurants (vendor_id, name, description, address, image) VALUES (?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("issss", $vendor_id, $name, $description, $address, $image);
    if($insert_stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}

// Update Order Status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $update_stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $status, $order_id);
    $update_stmt->execute();
}

include '../includes/header.php';
?>

<style>
    body { background-color: #f4f6f9 !important; } /* Soft, professional dashboard background */
</style>

<div class="container py-5 fade-in">
    <?php if (!$has_restaurant): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fa-solid fa-store fs-1 text-brand mb-3"></i>
                            <h3 class="fw-bold">Setup Your Restaurant</h3>
                            <p class="text-muted">You need to create a restaurant profile before you can add menu items.</p>
                        </div>
                        <form method="POST">
                            <input type="hidden" name="create_restaurant" value="1">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Restaurant Name</label>
                                <input type="text" name="name" class="form-control" required placeholder="Gourmet Kitchen">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" class="form-control" rows="3" required placeholder="Best food in town..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" name="address" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Image URL (Optional)</label>
                                <input type="url" name="image" class="form-control" placeholder="https://...">
                            </div>
                            <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">Create Restaurant</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php 
        $restaurant = $restaurant_result->fetch_assoc(); 
        
        // Fetch stats
        $stats = [
            'total_orders' => 0,
            'revenue' => 0,
            'pending' => 0
        ];
        
        $stat_stmt = $conn->prepare("SELECT status, total_amount FROM orders WHERE restaurant_id = ?");
        $stat_stmt->bind_param("i", $restaurant['id']);
        $stat_stmt->execute();
        $stat_res = $stat_stmt->get_result();
        while($row = $stat_res->fetch_assoc()) {
            $stats['total_orders']++;
            if($row['status'] == 'delivered') {
                $stats['revenue'] += $row['total_amount'] - 5; // minus delivery fee
            }
            if($row['status'] == 'pending') {
                $stats['pending']++;
            }
        }
        
        // Fetch recent orders
        $order_stmt = $conn->prepare("
            SELECT o.*, u.name as customer_name, u.phone 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.restaurant_id = ? 
            ORDER BY o.created_at DESC LIMIT 20
        ");
        $order_stmt->bind_param("i", $restaurant['id']);
        $order_stmt->execute();
        $orders = $order_stmt->get_result();
        ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Welcome, <span class="text-brand"><?= htmlspecialchars($restaurant['name']) ?></span></h2>
            <a href="menu.php" class="btn btn-dark rounded-pill"><i class="fa-solid fa-utensils me-2"></i> Manage Menu</a>
        </div>
        
        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3">
                            <i class="fa-solid fa-chart-line fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 opacity-75">Total Revenue</h6>
                            <h3 class="fw-bold mb-0">$<?= number_format($stats['revenue'], 2) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3">
                            <i class="fa-solid fa-receipt fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 opacity-75">Total Orders</h6>
                            <h3 class="fw-bold mb-0"><?= $stats['total_orders'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="rounded-circle bg-dark bg-opacity-10 p-3 me-3">
                            <i class="fa-solid fa-clock fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 opacity-75">Pending Orders</h6>
                            <h3 class="fw-bold mb-0"><?= $stats['pending'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Orders Table -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Recent Orders</h4>
                <?php if ($orders->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = $orders->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= $order['id'] ?></td>
                                        <td>
                                            <?= htmlspecialchars($order['customer_name']) ?><br>
                                            <small class="text-muted"><?= htmlspecialchars($order['phone']) ?></small>
                                        </td>
                                        <td class="fw-bold">$<?= number_format($order['total_amount'], 2) ?></td>
                                        <td><small class="text-muted"><?= date('M d, H:i', strtotime($order['created_at'])) ?></small></td>
                                        <td>
                                            <span class="badge bg-dark rounded-pill px-2 py-1"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span>
                                        </td>
                                        <td>
                                            <form method="POST" class="d-flex gap-2">
                                                <input type="hidden" name="update_status" value="1">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <select name="status" class="form-select form-select-sm w-auto">
                                                    <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
                                                    <option value="accepted" <?= $order['status']=='accepted'?'selected':'' ?>>Accepted</option>
                                                    <option value="preparing" <?= $order['status']=='preparing'?'selected':'' ?>>Preparing</option>
                                                    <option value="out_for_delivery" <?= $order['status']=='out_for_delivery'?'selected':'' ?>>Out for Delivery</option>
                                                    <option value="delivered" <?= $order['status']=='delivered'?'selected':'' ?>>Delivered</option>
                                                    <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-warning">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-inbox fs-2 mb-2"></i>
                        <p>No orders received yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
