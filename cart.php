<?php
session_start();
include 'includes/header.php';
?>

<div class="container py-5 fade-in">
    <h2 class="fw-bold mb-4">Your <span class="text-brand">Cart</span></h2>
    
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4" id="cartItemsContainer">
                    <!-- JavaScript will inject items here -->
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-spinner fa-spin fs-2 mb-3"></i>
                        <p>Loading cart...</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="cartSubtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery Fee</span>
                        <span class="fw-bold" id="cartDelivery">$5.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-brand" id="cartTotal">$0.00</span>
                    </div>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn btn-warning w-100 py-3 fw-bold rounded-pill" id="checkoutBtn">Proceed to Checkout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-warning w-100 py-3 fw-bold rounded-pill">Login to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    renderCart();
});

function renderCart() {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    const container = document.getElementById('cartItemsContainer');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fa-solid fa-cart-shopping fs-1 text-muted mb-3"></i>
                <h4 class="text-dark">Your cart is empty</h4>
                <p class="text-muted">Looks like you haven't added any food yet.</p>
                <a href="menu.php" class="btn btn-warning rounded-pill mt-2">Browse Menu</a>
            </div>
        `;
        document.getElementById('cartSubtotal').innerText = '$0.00';
        document.getElementById('cartDelivery').innerText = '$0.00';
        document.getElementById('cartTotal').innerText = '$0.00';
        document.getElementById('checkoutBtn')?.classList.add('disabled');
        return;
    }
    
    document.getElementById('checkoutBtn')?.classList.remove('disabled');
    let html = '';
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        let itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
        <div class="row align-items-center mb-4 pb-4 border-bottom cart-item">
            <div class="col-3 col-md-2">
                <img src="${item.image}" class="img-fluid rounded-3 object-fit-cover" style="height:80px; width:100%;" alt="${item.name}">
            </div>
            <div class="col-9 col-md-5 mb-3 mb-md-0">
                <h6 class="fw-bold mb-1">${item.name}</h6>
                <span class="text-brand fw-bold">$${item.price.toFixed(2)}</span>
            </div>
            <div class="col-6 col-md-3">
                <div class="input-group input-group-sm w-75">
                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, -1)"><i class="fa-solid fa-minus"></i></button>
                    <input type="text" class="form-control text-center bg-white" value="${item.quantity}" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, 1)"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
            <div class="col-6 col-md-2 text-end">
                <div class="fw-bold mb-2">$${itemTotal.toFixed(2)}</div>
                <button class="btn btn-sm btn-outline-danger" onclick="removeItem(${item.id})"><i class="fa-solid fa-trash"></i></button>
            </div>
        </div>
        `;
    });
    
    container.innerHTML = html;
    
    let delivery = 5.00;
    let total = subtotal + delivery;
    
    document.getElementById('cartSubtotal').innerText = '$' + subtotal.toFixed(2);
    document.getElementById('cartDelivery').innerText = '$' + delivery.toFixed(2);
    document.getElementById('cartTotal').innerText = '$' + total.toFixed(2);
}

function updateQuantity(id, change) {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    let item = cart.find(i => i.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        localStorage.setItem('gourmetCart', JSON.stringify(cart));
        updateCartCount();
        renderCart();
    }
}

function removeItem(id) {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    cart = cart.filter(i => i.id !== id);
    localStorage.setItem('gourmetCart', JSON.stringify(cart));
    updateCartCount();
    renderCart();
}
</script>

<?php include 'includes/footer.php'; ?>
