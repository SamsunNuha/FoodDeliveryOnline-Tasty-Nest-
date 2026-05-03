<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch global stats
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")->fetch_assoc()['count'],
    'vendors' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'vendor'")->fetch_assoc()['count'],
    'orders' => $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'],
    'revenue' => $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?: 0
];

// Fetch recent users
$users_res = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Fetch restaurants
$rest_res = $conn->query("SELECT r.*, u.name as vendor_name FROM restaurants r JOIN users u ON r.vendor_id = u.id ORDER BY r.created_at DESC LIMIT 5");

include '../includes/header.php';
?>

<style>
    body { background-color: #f4f6f9 !important; } /* Soft, professional dashboard background */
</style>

<div class="container py-5 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0">Admin <span class="text-brand">Dashboard</span></h2>
            <p class="text-muted">Platform Overview & Management</p>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-5 text-decoration-none">
        <div class="col-md-3">
            <a href="customers.php" class="text-decoration-none h-100 d-block">
                <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <i class="fa-solid fa-users fs-1 mb-3 opacity-75"></i>
                        <h3 class="fw-bold mb-0"><?= $stats['users'] ?></h3>
                        <p class="mb-0 opacity-75">Customers</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white h-100">
                <div class="card-body p-4 text-center">
                    <i class="fa-solid fa-store fs-1 mb-3 opacity-75"></i>
                    <h3 class="fw-bold mb-0"><?= $stats['vendors'] ?></h3>
                    <p class="mb-0 opacity-75">Vendors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <a href="orders.php" class="text-decoration-none h-100 d-block">
                <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <i class="fa-solid fa-receipt fs-1 mb-3 opacity-75"></i>
                        <h3 class="fw-bold mb-0"><?= $stats['orders'] ?></h3>
                        <p class="mb-0 opacity-75">Total Orders</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="orders.php?filter=payments" class="text-decoration-none h-100 d-block">
                <div class="card border-0 shadow-sm rounded-4 bg-dark text-white h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <i class="fa-solid fa-sack-dollar fs-1 mb-3 opacity-75"></i>
                        <h3 class="fw-bold mb-0">$<?= number_format($stats['revenue'], 2) ?></h3>
                        <p class="mb-0 opacity-75">Total Payments</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Recent Users -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Recent Users</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <tbody>
                                <?php while($u = $users_res->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center me-2 fw-bold text-dark" style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($u['name']) ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($u['email']) ?></small>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($u['role']) ?></span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Restaurants -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Active Restaurants</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <tbody>
                                <?php while($r = $rest_res->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="<?= $r['image'] ?>" class="rounded-3 object-fit-cover" style="width: 50px; height: 50px;" alt="Rest">
                                    </td>
                                    <td>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($r['name']) ?></h6>
                                        <small class="text-muted">By <?= htmlspecialchars($r['vendor_name']) ?></small>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-warning text-dark rounded-pill"><i class="fa-solid fa-star"></i> <?= $r['rating'] ?></span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
