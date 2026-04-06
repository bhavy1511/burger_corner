<?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5 min-vh-50">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Your Cart</h2>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 d-none" onclick="emptyCart()" id="emptyCartBtn"><i class="fa-solid fa-trash me-1"></i> Empty Cart</button>
                    <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm" id="cartCount">0 Items</span>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4 rounded-4">
                <ul id="cartItems" class="list-group list-group-flush mb-3"></ul>
                
                <div id="emptyCartMsg" class="text-center py-5 d-none">
                    <i class="fa-solid fa-cart-arrow-down text-muted opacity-25 mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted fw-semibold">Your cart is feeling light!</h4>
                    <p class="text-muted small">Add something delicious from the menu.</p>
                    <a href="menu.php" class="btn btn-outline-danger mt-3 rounded-pill px-4"><i class="fa-solid fa-utensils me-2"></i> Browse Menu</a>
                </div>

                <div id="cartFooter" class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                    <h4 class="fw-bold mb-0">Total:</h4>
                    <h4 class="text-danger fw-bold mb-0 fs-3" id="cartTotal">₹0</h4>
                </div>
            </div>

            <div class="text-end" id="checkoutBtnContainer">
                <a href="checkout.php" class="btn btn-danger btn-lg px-5 rounded-pill shadow-sm"><i class="fa-solid fa-credit-card me-2"></i> Proceed to Checkout</a>
            </div>
        </div>
    </div>

</div>

<script>
    function renderCart() {
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        
        let needsSave = false;
        cart = cart.map(item => {
            if (!item.quantity) {
                item.quantity = 1;
                needsSave = true;
            }
            return item;
        });
        if (needsSave) localStorage.setItem("cart", JSON.stringify(cart));

        let list = document.getElementById("cartItems");
        list.innerHTML = '';
        let total = 0;
        let totalItems = 0;

        if (cart.length === 0) {
            document.getElementById("emptyCartMsg").classList.remove("d-none");
            document.getElementById("cartFooter").classList.add("d-none");
            document.getElementById("checkoutBtnContainer").classList.add("d-none");
            document.getElementById("emptyCartBtn").classList.add("d-none");
            document.getElementById("cartCount").innerText = "0 Items";
        } else {
            document.getElementById("emptyCartMsg").classList.add("d-none");
            document.getElementById("cartFooter").classList.remove("d-none");
            document.getElementById("checkoutBtnContainer").classList.remove("d-none");
            document.getElementById("emptyCartBtn").classList.remove("d-none");

            cart.forEach(function(item, index) {
                let itemTotal = parseInt(item.price) * parseInt(item.quantity);
                total += itemTotal;
                totalItems += parseInt(item.quantity);
                
                let li = document.createElement("li");
                li.className = "list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 border-bottom";
                
                li.innerHTML = `
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-light rounded p-3 text-danger shadow-sm">
                            <i class="fa-solid fa-burger fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold fs-5">${item.name}</h6>
                            <span class="text-danger small fw-bold">₹${item.price} each</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-4">
                        <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden" style="width: 90px;">
                            <button class="btn btn-outline-danger border-0 bg-light fw-bold" type="button" onclick="updateQty(${index}, -1)"><i class="fa-solid fa-minus"></i></button>
                            <input type="text" class="form-control text-center border-0 bg-light fw-bold px-0" value="${item.quantity}" readonly>
                            <button class="btn btn-outline-danger border-0 bg-light fw-bold" type="button" onclick="updateQty(${index}, 1)"><i class="fa-solid fa-plus"></i></button>
                        </div>
                        <span class="fs-5 fw-bold text-dark" style="min-width: 60px; text-align: right;">₹${itemTotal}</span>
                    </div>
                `;
                list.appendChild(li);
            });
            
            document.getElementById("cartCount").innerText = totalItems + " Items";
            document.getElementById("cartTotal").innerText = "₹" + total;
        }
    }

    function updateQty(index, change) {
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        if (cart[index]) {
            cart[index].quantity += change;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            localStorage.setItem("cart", JSON.stringify(cart));
            renderCart();
        }
    }

    function emptyCart() {
        if(confirm("Are you sure you want to empty your cart?")) {
            localStorage.removeItem("cart");
            renderCart();
        }
    }

    // Initialize the cart on load
    renderCart();
</script>

<?php include 'includes/footer.php'; ?>