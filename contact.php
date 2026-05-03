<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';
?>

<div class="container py-5 fade-in">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Get In <span class="text-brand">Touch</span></h1>
        <p class="lead text-muted">Have questions? We'd love to hear from you.</p>
    </div>

    <div class="row g-5">
        <!-- Contact Information -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-dark text-white p-4">
                <h3 class="fw-bold mb-4">Contact Info</h3>
                
                <div class="d-flex mb-4">
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="fa-solid fa-location-dot text-dark"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Our Location</h6>
                        <p class="text-white-50 mb-0">Sainthamaruthu, Ampara, Sri Lanka</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="fa-solid fa-phone text-dark"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone Number</h6>
                        <p class="text-white-50 mb-0">+94 75 3360265</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="fa-solid fa-envelope text-dark"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email Address</h6>
                        <p class="text-white-50 mb-0">nuhasamsun@gmail.com</p>
                    </div>
                </div>

                <hr class="border-secondary my-4">

                <h5 class="fw-bold mb-3">Follow Us</h5>
                <div class="d-flex gap-3">
                    <a href="https://facebook.com/SamsunNuha" target="_blank" class="btn btn-outline-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://instagram.com/SamsunNuha" target="_blank" class="btn btn-outline-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-outline-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                </div>
                
                <div class="mt-4">
                    <p class="small text-warning">Developed by <strong>Samsun Nuha</strong></p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 class="fw-bold mb-4">Send us a Message</h3>
                <form action="#" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">YOUR NAME</label>
                            <input type="text" class="form-control rounded-3" placeholder="Enter your name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">YOUR EMAIL</label>
                            <input type="email" class="form-control rounded-3" placeholder="Enter your email" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">SUBJECT</label>
                            <input type="text" class="form-control rounded-3" placeholder="How can we help?">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">YOUR MESSAGE</label>
                            <textarea class="form-control rounded-3" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <a href="https://wa.me/94753360265?text=Hello%20Tasty%20Nest,%20I%20have%20a%20question..." target="_blank" class="btn btn-warning btn-lg px-5 rounded-pill fw-bold shadow-sm d-inline-flex align-items-center">
                                <i class="fa-brands fa-whatsapp me-2"></i> Send Message to Owner
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
