<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch Customers with order summaries
$query = "
    SELECT u.*, 
    (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders,
    (SELECT SUM(total_amount) FROM orders WHERE user_id = u.id AND status = 'delivered') as total_spent
    FROM users u 
    WHERE u.role = 'customer'
    ORDER BY u.created_at DESC
";
$customers = $conn->query($query);

include '../includes/header.php';
?>

<style>
    body { background-color: #f4f6f9 !important; }
</style>

<div class="container py-5 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Customer <span class="text-brand">Insights</span></h2>
            <p class="text-muted">Manage users and view their purchase history</p>
        </div>
        <a href="dashboard.php" class="btn btn-dark rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Contact Info</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($c = $customers->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center me-3 fw-bold shadow-sm" style="width: 45px; height: 45px;">
                                        <?= strtoupper(substr($c['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($c['name']) ?></h6>
                                        <small class="text-muted">ID: #<?= $c['id'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small class="d-block"><i class="fa-solid fa-envelope me-2 text-muted"></i><?= htmlspecialchars($c['email']) ?></small>
                                <small class="d-block"><i class="fa-solid fa-phone me-2 text-muted"></i><?= htmlspecialchars($c['phone'] ?? 'N/A') ?></small>
                            </td>
                            <td class="fw-bold text-dark"><?= $c['total_orders'] ?> Orders</td>
                            <td class="text-success fw-bold">$<?= number_format($c['total_spent'] ?: 0, 2) ?></td>
                            <td>
                                <span class="badge bg-success rounded-pill px-3">Active</span>
                            </td>
                            <td><small class="text-muted"><?= date('M Y', strtotime($c['created_at'])) ?></small></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-dark rounded-pill px-3 view-customer-details" data-id="<?= $c['id'] ?>" data-name="<?= htmlspecialchars($c['name']) ?>">
                                    <i class="fa-solid fa-list-check me-1"></i> View Orders
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Customer Details Modal -->
<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><span id="customerName">Customer</span>'s <span class="text-brand">Orders</span></h5>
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
    document.addEventListener('click', function(e) {
        if (e.target.closest('.view-customer-details')) {
            const button = e.target.closest('.view-customer-details');
            const customerId = button.getAttribute('data-id');
            const customerName = button.getAttribute('data-name');
            const modalEl = document.getElementById('customerModal');
            const modal = new bootstrap.Modal(modalEl);
            const content = document.getElementById('modalContent');
            
            document.getElementById('customerName').innerText = customerName;
            content.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-warning" role="status"></div></div>';
            modal.show();
            
            fetch('get_customer_details.php?id=' + customerId)
                .then(response => response.text())
                .then(html => {
                    content.innerHTML = html;
                })
                .catch(err => {
                    content.innerHTML = '<p class="text-center text-danger py-4">Failed to load orders.</p>';
                });
        }
    });
});
</script>
