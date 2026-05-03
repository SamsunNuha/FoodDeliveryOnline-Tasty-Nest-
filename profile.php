<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile update
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Handle Profile Picture Upload
    $profile_pic = $user['profile_pic'];
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = 'uploads/profiles/' . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
                // Delete old pic if exists
                if ($profile_pic && file_exists($profile_pic)) {
                    unlink($profile_pic);
                }
                $profile_pic = $upload_path;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and GIF allowed.";
        }
    }
    
    if (empty($error)) {
        $update_stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ?, profile_pic = ? WHERE id = ?");
        $update_stmt->bind_param("ssssi", $name, $phone, $address, $profile_pic, $user_id);
        if ($update_stmt->execute()) {
            $success = "Profile updated successfully!";
            $_SESSION['user_name'] = $name;
            // Refresh user data
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['address'] = $address;
            $user['profile_pic'] = $profile_pic;
        }
    }
}

// Fetch order history
$order_stmt = $conn->prepare("
    SELECT o.*, r.name as restaurant_name 
    FROM orders o 
    JOIN restaurants r ON o.restaurant_id = r.id 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$orders = $order_stmt->get_result();

include 'includes/header.php';
?>

<div class="container py-5 fade-in">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <?php if ($user['profile_pic']): ?>
                        <img src="<?= $user['profile_pic'] ?>" class="rounded-circle mb-3 shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fbbc04;">
                    <?php else: ?>
                        <div class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 120px; height: 120px; font-size: 48px; border: 4px solid #fff;">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h4>
                    <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>
                    <span class="badge bg-dark rounded-pill px-3 py-2 text-uppercase"><?= htmlspecialchars($user['role']) ?></span>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Account Details</h5>
                    
                    <?php if($success): ?>
                        <div class="alert alert-success py-2"><?= $success ?></div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="update_profile" value="1">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Profile Picture</label>
                            <input type="file" name="profile_pic" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Phone Number</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Delivery Address</label>
                            <textarea name="address" class="form-control form-control-sm" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold rounded-pill shadow-sm">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4"><i class="fa-solid fa-clock-rotate-left text-brand"></i> Order History</h4>
                    
                    <?php if ($orders->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Restaurant</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($order = $orders->fetch_assoc()): ?>
                                        <?php 
                                            $status_badge = 'bg-secondary';
                                            switch($order['status']) {
                                                case 'accepted': $status_badge = 'bg-info text-dark'; break;
                                                case 'preparing': $status_badge = 'bg-warning text-dark'; break;
                                                case 'out_for_delivery': $status_badge = 'bg-primary'; break;
                                                case 'delivered': $status_badge = 'bg-success'; break;
                                                case 'cancelled': $status_badge = 'bg-danger'; break;
                                            }
                                        ?>
                                        <tr>
                                            <td class="fw-bold">#<?= $order['id'] ?></td>
                                            <td><?= htmlspecialchars($order['restaurant_name']) ?></td>
                                            <td><small class="text-muted"><?= date('M d, Y', strtotime($order['created_at'])) ?></small></td>
                                            <td><span class="badge <?= $status_badge ?> rounded-pill"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span></td>
                                            <td class="fw-bold">$<?= number_format($order['total_amount'], 2) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-dark rounded-pill">View</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-receipt fs-1 text-muted mb-3"></i>
                            <h5 class="text-dark">No orders yet</h5>
                            <p class="text-muted">You haven't placed any orders. Discover delicious food now!</p>
                            <a href="menu.php" class="btn btn-warning rounded-pill mt-2">Browse Menu</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
