<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';
?>

<div class="container py-5 fade-in">
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">About <span class="text-brand">Tasty Nest</span></h1>
            <p class="lead text-muted mb-4">Founded by Samsun Nuha, Tasty Nest is dedicated to delivering the finest culinary experiences directly to your doorstep.</p>
            <p class="text-secondary">We believe that great food brings people together. Our mission is to provide a seamless platform where you can discover the best local flavors and enjoy them fresh, hot, and fast. Every dish we deliver is handled with care and precision.</p>
            
            <div class="row g-4 mt-2">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle text-warning fs-3 me-3"></i>
                        <span class="fw-bold">Fastest Delivery</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle text-warning fs-3 me-3"></i>
                        <span class="fw-bold">Fresh Food</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle text-warning fs-3 me-3"></i>
                        <span class="fw-bold">Best Prices</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle text-warning fs-3 me-3"></i>
                        <span class="fw-bold">24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Chef Cooking">
                <div class="position-absolute bottom-0 start-0 bg-warning p-4 rounded-4 shadow-sm translate-middle-x ms-5 d-none d-md-block">
                    <h2 class="fw-bold mb-0">10+</h2>
                    <p class="mb-0 small">Years of Experience</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-light rounded-5 p-5 text-center mt-5">
        <h2 class="fw-bold mb-4">Our Vision</h2>
        <p class="text-muted mx-auto" style="max-width: 800px;">To be the most trusted food delivery partner in Sri Lanka, known for our commitment to quality, speed, and customer satisfaction. We strive to empower local restaurants and bring happiness to every meal.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
