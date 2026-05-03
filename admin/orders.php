<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
}

// Fetch Orders
$query = "
    SELECT o.*, u.name as customer_name, r.name as restaurant_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN restaurants r ON o.restaurant_id = r.id 
    ORDER BY o.created_at DESC
";
$orders = $conn->query($query);

include '../includes/header.php';
?>

<style>
    body { background-color: #f4f6f9 !important; }
</style>

<div class="container py-5 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Manage <span class="text-brand">Orders</span></h2>
            <p class="text-muted">Track and update platform-wide orders</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Order ID</th>
                            <th>Customer</th>
                            <th>Restaurant</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($o = $orders->fetch_assoc()): ?>
                        <?php 
                            $status_class = 'bg-secondary';
                            switch($o['status']) {
                                case 'pending': $status_class = 'bg-info text-dark'; break;
                                case 'accepted': $status_class = 'bg-primary'; break;
                                case 'preparing': $status_class = 'bg-warning text-dark'; break;
                                case 'out_for_delivery': $status_class = 'bg-info'; break;
                                case 'delivered': $status_class = 'bg-success'; break;
                                case 'cancelled': $status_class = 'bg-danger'; break;
                            }
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?= $o['id'] ?></td>
                            <td>
                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($o['customer_name']) ?></h6>
                                <small class="text-muted"><?= date('M d, H:i', strtotime($o['created_at'])) ?></small>
                            </td>
                            <td><?= htmlspecialchars($o['restaurant_name']) ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 view-details" data-id="<?= $o['id'] ?>">
                                    <i class="fa-solid fa-eye me-1"></i> View Items
                                </button>
                            </td>
                            <td class="fw-bold text-dark">$<?= number_format($o['total_amount'], 2) ?></td>
                            <td>
                                <span class="badge <?= $status_class ?> rounded-pill"><?= ucfirst($o['status']) ?></span>
                                <small class="d-block text-muted mt-1 small"><?= strtoupper($o['payment_method']) ?> (<?= ucfirst($o['payment_status']) ?>)</small>
                            </td>
                            <td class="text-end pe-4">
                                <form method="POST" class="d-flex gap-2 justify-content-end">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <select name="status" class="form-select form-select-sm rounded-pill" style="width: 130px;">
                                        <option value="pending" <?= $o['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="accepted" <?= $o['status'] === 'accepted' ? 'selected' : '' ?>>Accepted</option>
                                        <option value="preparing" <?= $o['status'] === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="out_for_delivery" <?= $o['status'] === 'out_for_delivery' ? 'selected' : '' ?>>Shipping</option>
                                        <option value="delivered" <?= $o['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="cancelled" <?= $o['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-dark rounded-pill px-3">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Order <span class="text-brand">Details</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-0" id="modalContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-warning" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Event delegation to handle all "View Items" buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.view-details')) {
            const button = e.target.closest('.view-details');
            const orderId = button.getAttribute('data-id');
            const modalEl = document.getElementById('orderModal');
            const modal = new bootstrap.Modal(modalEl);
            const content = document.getElementById('modalContent');
            
            content.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-warning" role="status"></div></div>';
            modal.show();
            
            fetch('get_order_details.php?id=' + orderId)
                .then(response => response.text())
                .then(html => {
                    content.innerHTML = html;
                })
                .catch(err => {
                    content.innerHTML = '<p class="text-center text-danger py-4">Failed to load details.</p>';
                });
        }
    });
});
</script>
