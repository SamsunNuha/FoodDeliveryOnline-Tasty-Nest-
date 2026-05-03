<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// If the form is submitted to process the order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $user_id = $_SESSION['user_id'];
    
    // Build full delivery address
    $receiver_name = trim($_POST['receiver_name']);
    $phone = '+94' . trim($_POST['phone']);
    $opt_phone = !empty($_POST['optional_phone']) ? ' (Alt: +94' . trim($_POST['optional_phone']) . ')' : '';
    
    $full_address = trim($_POST['address']) . ', ' . trim($_POST['city']) . ', ' . trim($_POST['district']) . ' - ' . trim($_POST['zip_code']);
    $delivery_address = $receiver_name . ' | ' . $phone . $opt_phone . ' | ' . $full_address;
    
    $payment_method = $_POST['payment_method'];
    $payment_method = $_POST['payment_method'];
    
    // We get cart data from a hidden input that JS populated
    $cart_data = json_decode($_POST['cart_data'], true);
    
    if (empty($_POST['address']) || empty($_POST['city']) || empty($_POST['district']) || empty($_POST['zip_code'])) {
        $error = "Please fill in all required delivery details.";
    } elseif (empty($cart_data)) {
        $error = "Your cart is empty.";
    } else {
        // Save details to profile if checked
        if (isset($_POST['save_details']) && $_POST['save_details'] == '1') {
            $upd = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
            $upd->bind_param("sssi", $receiver_name, $phone, $full_address, $user_id);
            $upd->execute();
        }
        // Since we allow multiple restaurants, we should ideally split orders by restaurant.
        // For simplicity in this demo, let's assume all items go into one order and we use the restaurant_id of the first item.
        // Or better, group items by restaurant and create multiple orders. Let's do grouping.
        
        $orders_by_restaurant = [];
        $total_cost = 5.00; // Delivery fee
        
        foreach($cart_data as $item) {
            // Fetch restaurant id for this item
            $stmt = $conn->prepare("SELECT restaurant_id FROM menu_items WHERE id = ?");
            $stmt->bind_param("i", $item['id']);
            $stmt->execute();
            $res = $stmt->get_result();
            if($row = $res->fetch_assoc()) {
                $rest_id = $row['restaurant_id'];
                if(!isset($orders_by_restaurant[$rest_id])) {
                    $orders_by_restaurant[$rest_id] = [
                        'total' => 0,
                        'items' => []
                    ];
                }
                $item_total = $item['price'] * $item['quantity'];
                $orders_by_restaurant[$rest_id]['total'] += $item_total;
                $orders_by_restaurant[$rest_id]['items'][] = [
                    'id' => $item['id'],
                    'qty' => $item['quantity'],
                    'price' => $item['price']
                ];
            }
        }
        
        // Insert orders
        $conn->begin_transaction();
        try {
            foreach($orders_by_restaurant as $rest_id => $data) {
                $order_total = $data['total'] + 5.00; // adding 5 delivery fee per order
                
                $stmt = $conn->prepare("INSERT INTO orders (user_id, restaurant_id, total_amount, delivery_address, payment_method) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iidss", $user_id, $rest_id, $order_total, $delivery_address, $payment_method);
                $stmt->execute();
                $order_id = $stmt->insert_id;
                
                foreach($data['items'] as $item) {
                    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['qty'], $item['price']);
                    $stmt_item->execute();
                }
            }
            $conn->commit();
            $success = "Order placed successfully!";
            
            // Output JavaScript to clear the cart and redirect
            echo "<script>
                    localStorage.removeItem('gourmetCart');
                    setTimeout(() => { window.location.href = 'profile.php'; }, 2000);
                  </script>";
                  
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Failed to place order. " . $e->getMessage();
        }
    }
}

// Fetch user's saved address if any
$user_stmt = $conn->prepare("SELECT name, address, phone FROM users WHERE id = ?");
$user_stmt->bind_param("i", $_SESSION['user_id']);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

// Parse phone number if it starts with +94
$user_phone = $user_data['phone'] ?? '';
if (strpos($user_phone, '+94') === 0) {
    $user_phone = substr($user_phone, 3);
}

include 'includes/header.php';
?>

<div class="container py-5 fade-in">
    <?php if ($success): ?>
        <div class="alert alert-success py-5 text-center rounded-4 shadow-sm">
            <i class="fa-solid fa-circle-check text-success fs-1 mb-3"></i>
            <h3 class="fw-bold">Order Placed Successfully!</h3>
            <p>You are being redirected to your profile...</p>
        </div>
    <?php else: ?>
        <h2 class="fw-bold mb-4">Checkout</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-7">
                <form method="POST" action="" id="checkoutForm">
                    <input type="hidden" name="place_order" value="1">
                    <input type="hidden" name="cart_data" id="cartDataInput">
                    
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="fa-solid fa-location-dot text-brand"></i> Delivery Details</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Receiver Name <span class="text-danger">*</span></label>
                                    <input type="text" name="receiver_name" class="form-control" required value="<?= htmlspecialchars($user_data['name'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <label class="form-label fw-bold small">Primary Phone <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 fw-bold text-muted">+94</span>
                                        <input type="text" name="phone" class="form-control border-start-0 ps-0" placeholder="771234567" pattern="[0-9]{9}" title="Please enter exactly 9 digits after +94" value="<?= htmlspecialchars($user_phone) ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control" placeholder="e.g. Colombo" required>
                                </div>
                                <div class="col-md-4 mt-3 mt-md-0">
                                    <label class="form-label fw-bold small">District <span class="text-danger">*</span></label>
                                    <select name="district" class="form-select" required>
                                        <option value="">Select District</option>
                                        <option value="Colombo">Colombo</option>
                                        <option value="Gampaha">Gampaha</option>
                                        <option value="Kalutara">Kalutara</option>
                                        <option value="Kandy">Kandy</option>
                                        <option value="Galle">Galle</option>
                                        <option value="Matara">Matara</option>
                                        <option value="Kurunegala">Kurunegala</option>
                                        <option value="Jaffna">Jaffna</option>
                                        <option value="Other">Other...</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mt-3 mt-md-0">
                                    <label class="form-label fw-bold small">Zip Code <span class="text-danger">*</span></label>
                                    <input type="text" name="zip_code" class="form-control" placeholder="10100" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Permanent Address <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Street name, building, house no." required><?= htmlspecialchars($user_data['address'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Optional Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 fw-bold text-muted">+94</span>
                                    <input type="text" name="optional_phone" class="form-control border-start-0 ps-0" placeholder="771234567" pattern="[0-9]{9}" title="Please enter exactly 9 digits after +94">
                                </div>
                            </div>
                            
                            <div class="form-check mt-3 border-top pt-3">
                                <input class="form-check-input" type="checkbox" name="save_details" id="saveDetails" value="1" checked>
                                <label class="form-check-label text-muted small" for="saveDetails">
                                    Save these delivery details to my profile for future orders
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="fa-solid fa-credit-card text-brand"></i> Payment Method</h5>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked onchange="togglePaymentDetails()">
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" onchange="togglePaymentDetails()">
                                <label class="form-check-label" for="card">
                                    Sri Lankan Visa / Mastercard
                                </label>
                            </div>
                            
                            <!-- Card Details Form (Hidden by default) -->
                            <div id="cardDetails" class="bg-light p-3 rounded-3 d-none border mb-3">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">16-Digit Card Number</label>
                                    <input type="text" class="form-control" name="card_number" placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Expiry Date</label>
                                        <input type="date" class="form-control" name="expiry_date" title="Select Day, Month, and Year">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">3-Digit CVV / PIN</label>
                                        <input type="password" class="form-control" name="cvv" placeholder="123" maxlength="3">
                                    </div>
                                </div>
                                <small class="text-muted mt-2 d-block"><i class="fa-solid fa-shield-halved"></i> Any random validation numbers can be typed for testing purposes.</small>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill" onclick="prepareCheckout(event)">Place Order</button>
                </form>
            </div>
            
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm rounded-4 text-dark" style="background-color: #f1f3f5;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fa-solid fa-receipt text-brand"></i> Final Summary</h5>
                        <ul class="list-unstyled mb-4" id="checkoutItems">
                            <!-- Items populated by JS -->
                        </ul>
                        <hr class="border-secondary">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span id="checkoutSubtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Delivery</span>
                            <span>$5.00</span>
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <span class="fw-bold fs-4">Total</span>
                            <span class="fw-bold fs-4 text-brand" id="checkoutTotal">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    if (cart.length === 0 && !<?= json_encode($success ? true : false) ?>) {
        window.location.href = 'menu.php';
    } else {
        renderCheckoutSummary();
    }
});

function renderCheckoutSummary() {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    let html = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        let itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        html += `
        <li class="d-flex justify-content-between mb-2">
            <span>${item.quantity}x ${item.name}</span>
            <span>$${itemTotal.toFixed(2)}</span>
        </li>`;
    });
    
    document.getElementById('checkoutItems').innerHTML = html;
    document.getElementById('checkoutSubtotal').innerText = '$' + subtotal.toFixed(2);
    document.getElementById('checkoutTotal').innerText = '$' + (subtotal + 5).toFixed(2);
}

function prepareCheckout(e) {
    let cart = localStorage.getItem('gourmetCart');
    document.getElementById('cartDataInput').value = cart;
}

function togglePaymentDetails() {
    const isCard = document.getElementById('card').checked;
    const cardDetails = document.getElementById('cardDetails');
    if(isCard) {
        cardDetails.classList.remove('d-none');
    } else {
        cardDetails.classList.add('d-none');
    }
}
</script>

<?php include 'includes/footer.php'; ?>
