document.addEventListener('DOMContentLoaded', () => {
    // Initialize cart count from local storage (if any)
    updateCartCount();
    // Render dynamic cart controls if on menu page
    renderCartControls();
    // Render floating cart summary
    renderFloatingCart();
});

function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    let count = 0;
    cart.forEach(item => {
        count += item.quantity;
    });
    
    const countElements = document.querySelectorAll('.cart-count');
    countElements.forEach(el => {
        el.innerText = count;
        // Pulse animation when updated
        el.classList.add('pulse');
        setTimeout(() => el.classList.remove('pulse'), 300);
    });
}

// Function to render the cart controls dynamically based on localStorage
function renderCartControls() {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    const containers = document.querySelectorAll('.cart-control-container');
    
    containers.forEach(container => {
        const id = parseInt(container.getAttribute('data-id'));
        const name = container.getAttribute('data-name');
        const price = parseFloat(container.getAttribute('data-price'));
        const image = container.getAttribute('data-image');
        
        let item = cart.find(i => i.id === id);
        
        if (item) {
            // Show + and - controls
            container.innerHTML = `
                <div class="d-flex justify-content-between align-items-center w-100 bg-light rounded-pill p-1 border">
                    <button class="btn btn-sm btn-dark rounded-circle" style="width:32px; height:32px;" onclick="updateItemQuantity(${id}, -1, '${name}', ${price}, '${image}')">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <span class="fw-bold px-3">${item.quantity}</span>
                    <button class="btn btn-sm btn-warning rounded-circle text-dark fw-bold" style="width:32px; height:32px;" onclick="updateItemQuantity(${id}, 1, '${name}', ${price}, '${image}')">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            `;
        } else {
            // Show standard Add to Cart button
            container.innerHTML = `
                <button class="btn btn-warning w-100 fw-bold rounded-pill" onclick="updateItemQuantity(${id}, 1, '${name}', ${price}, '${image}')">
                    <i class="fa-solid fa-plus me-1"></i> Add to Cart
                </button>
            `;
        }
    });
}

function updateItemQuantity(id, change, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    let existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity += change;
        if (existingItem.quantity <= 0) {
            // Remove item if quantity goes to 0
            cart = cart.filter(item => item.id !== id);
        }
    } else if (change > 0) {
        // Add new item
        cart.push({ id, name, price, image, quantity: 1 });
        showToast(`${name} added to cart!`);
    }
    
    localStorage.setItem('gourmetCart', JSON.stringify(cart));
    updateCartCount();
    renderCartControls();
    
    // If we are on checkout or cart page, we might need to re-render those parts, but here we just re-render controls
    if(typeof renderCheckoutSummary === 'function') {
        renderCheckoutSummary();
    }

    renderFloatingCart();
}

function renderFloatingCart() {
    let cart = JSON.parse(localStorage.getItem('gourmetCart')) || [];
    let total = 0;
    let count = 0;
    
    cart.forEach(item => {
        total += item.price * item.quantity;
        count += item.quantity;
    });

    // Remove existing floating cart if it exists
    const existing = document.getElementById('floating-cart-bar');
    if (existing) existing.remove();

    if (count > 0) {
        const bar = document.createElement('div');
        bar.id = 'floating-cart-bar';
        bar.className = 'fixed-bottom bg-dark text-white p-3 shadow-lg fade-in d-flex justify-content-between align-items-center mb-3 mx-auto rounded-pill';
        bar.style.width = '90%';
        bar.style.maxWidth = '600px';
        bar.style.zIndex = '1050';
        bar.style.border = '2px solid var(--brand-warning)';
        
        bar.innerHTML = `
            <div class="d-flex align-items-center ps-2">
                <i class="fa-solid fa-shopping-basket text-brand fs-4 me-3"></i>
                <div>
                    <h6 class="mb-0 fw-bold">${count} Items Added</h6>
                    <small class="text-white-50">Total: <span class="text-brand fw-bold">$${total.toFixed(2)}</span></small>
                </div>
            </div>
            <a href="cart.php" class="btn btn-warning rounded-pill px-4 fw-bold">
                View Cart <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        `;
        document.body.appendChild(bar);
    }
}

function showToast(message) {
    const toastEl = document.getElementById('liveToast');
    const toastMessage = document.getElementById('toastMessage');
    
    if(toastEl && toastMessage) {
        toastMessage.innerHTML = `<i class="fa-solid fa-bell text-warning me-2"></i> ` + message;
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    } else {
        console.log(message);
    }
}
