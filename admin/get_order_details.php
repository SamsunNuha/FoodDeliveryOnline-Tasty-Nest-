<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    exit('Unauthorized');
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id) {
    $query = "
        SELECT oi.*, mi.name as item_name, mi.image as item_image 
        FROM order_items oi 
        JOIN menu_items mi ON oi.menu_item_id = mi.id 
        WHERE oi.order_id = ?
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items = $stmt->get_result();

    if ($items->num_rows > 0) {
        echo '<div class="list-group list-group-flush">';
        while($item = $items->fetch_assoc()) {
            echo '
            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    <img src="'.$item['item_image'].'" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                    <div>
                        <h6 class="mb-0 fw-bold">'.$item['item_name'].'</h6>
                        <small class="text-muted">Quantity: '.$item['quantity'].'</small>
                    </div>
                </div>
                <span class="fw-bold text-dark">$'.number_format($item['price'] * $item['quantity'], 2).'</span>
            </div>';
        }
        echo '</div>';
    } else {
        echo '<p class="text-center py-4">No items found for this order.</p>';
    }
} else {
    echo 'Invalid Order ID';
}
?>
