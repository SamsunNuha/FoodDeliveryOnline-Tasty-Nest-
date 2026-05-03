<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Nest - Premium Food Delivery</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/OnlinefoodDelivery/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-custom-theme sticky-top glassmorphism shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="/OnlinefoodDelivery/index.php">
            <img src="/OnlinefoodDelivery/assets/images/logo.png" alt="Tasty Nest Logo" style="height: 50px; border-radius: 50%;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/OnlinefoodDelivery/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/OnlinefoodDelivery/menu.php">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/OnlinefoodDelivery/about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/OnlinefoodDelivery/contact.php">Contact Us</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <a href="/OnlinefoodDelivery/cart.php" class="nav-link position-relative text-dark cart-icon">
                        <i class="fa-solid fa-shopping-cart fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark text-white cart-count">
                            0
                        </span>
                    </a>
                </li>
                <!-- Notifications -->
                <li class="nav-item me-3 dropdown">
                    <a class="nav-link dropdown-toggle text-dark position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-bell fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="width: 300px;">
                        <li><h6 class="dropdown-header fw-bold">Notifications</h6></li>
                        <li>
                            <a class="dropdown-item py-2 border-bottom" href="/OnlinefoodDelivery/menu.php">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-pizza-slice text-brand me-3 fs-4"></i>
                                    <div>
                                        <strong>New Foods Added!</strong><br>
                                        <small class="text-muted">Checkout the new Watermelon Slush and more.</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="/OnlinefoodDelivery/menu.php">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-tags text-success me-3 fs-4"></i>
                                    <div>
                                        <strong>Weekend Discount!</strong><br>
                                        <small class="text-muted">Enjoy 10% off your next order.</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><a class="dropdown-item text-center small text-brand fw-bold" href="#">View All</a></li>
                    </ul>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark glassmorphism">
                            <?php if($_SESSION['user_role'] === 'admin'): ?>
                                <li><a class="dropdown-item hover-warning" href="/OnlinefoodDelivery/admin/dashboard.php">Dashboard</a></li>
                            <?php elseif($_SESSION['user_role'] === 'vendor'): ?>
                                <li><a class="dropdown-item hover-warning" href="/OnlinefoodDelivery/vendor/dashboard.php">Dashboard</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item hover-warning" href="/OnlinefoodDelivery/profile.php">My Profile</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item text-danger hover-warning" href="/OnlinefoodDelivery/logout.php">Logout</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-danger btn-sm rounded-pill px-3" href="/OnlinefoodDelivery/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-warning btn-sm rounded-pill px-4" href="/OnlinefoodDelivery/login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main content starts here -->
<main class="min-vh-100">
