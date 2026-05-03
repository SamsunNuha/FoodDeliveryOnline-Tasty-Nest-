<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    exit('Unauthorized');
}

$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($customer_id) {
    $query = "
        SELECT o.*, r.name as restaurant_name 
        FROM orders o 
        JOIN restaurants r ON o.restaurant_id = r.id 
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $orders = $stmt->get_result();

    if ($orders->num_rows > 0) {
        echo '<div class="list-group list-group-flush">';
        while($o = $orders->fetch_assoc()) {
            echo '
            <div class="list-group-item py-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="mb-0 fw-bold">Order #'.$o['id'].' - '.$o['restaurant_name'].'</h6>
                    <span class="badge bg-dark rounded-pill">$'.number_format($o['total_amount'], 2).'</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">'.date('M d, Y', strtotime($o['created_at'])).'</small>
                    <span class="badge bg-light text-dark border small">'.ucfirst($o['status']).'</span>
                </div>
            </div>';
        }
        echo '</div>';
    } else {
        echo '<p class="text-center py-4">This customer hasn\'t placed any orders yet.</p>';
    }
} else {
    echo 'Invalid Customer ID';
}
?>
