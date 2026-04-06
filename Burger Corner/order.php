<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<div class="container mt-5 mb-5 min-vh-50">

    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            
            <div class="text-center mb-4 animate-fade-in">
                <h2 class="fw-bold">Place Your Order</h2>
                <p class="text-muted">Fill in your details for lightning fast delivery</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">
                
                <form id="orderForm" method="POST">
                    
                    <div id="orderError" class="alert alert-danger d-none small py-2 mb-4" role="alert"></div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Full Name</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-user"></i></span>
                            <input type="text" id="name" class="form-control border-0 ps-0 shadow-none" placeholder="Jane Doe">
                        </div>
                        <div class="invalid-feedback" id="nameError"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Phone Number</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" id="phone" class="form-control border-0 ps-0 shadow-none" placeholder="+91 98765 43210">
                        </div>
                        <div class="invalid-feedback" id="phoneError"></div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Select Item</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-burger"></i></span>
                            <select id="burgerSelect" class="form-select border-0 ps-0 shadow-none" style="cursor: pointer;">
                                <option disabled selected value="">Choose a delicious burger...</option>
                                <option value="whopper">The Whopper</option>
                                <option value="chicken">Crispy Chicken Burger</option>
                            </select>
                        </div>
                        <div class="invalid-feedback" id="burgerError"></div>
                    </div>

                    <button class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="fa-solid fa-motorcycle me-2"></i> Confirm Order
                    </button>

                </form>
            </div>
            
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#orderForm').on('submit', function(e) {
        let valid = true;
        
        const name = $('#name').val().trim();
        if (!name) {
            $('#name').addClass('is-invalid');
            $('#nameError').text('Full Name is required.');
            valid = false;
        } else {
            $('#name').removeClass('is-invalid');
        }

        const phone = $('#phone').val().trim();
        const phoneRegex = /^[0-9\-\+\s]{10,15}$/;
        if (!phone) {
            $('#phone').addClass('is-invalid');
            $('#phoneError').text('Phone Number is required.');
            valid = false;
        } else if (!phoneRegex.test(phone)) {
            $('#phone').addClass('is-invalid');
            $('#phoneError').text('Please enter a valid phone number.');
            valid = false;
        } else {
            $('#phone').removeClass('is-invalid');
        }

        const burger = $('#burgerSelect').val();
        if (!burger) {
            $('#burgerSelect').addClass('is-invalid');
            $('#burgerError').text('Please select an item.');
            valid = false;
        } else {
            $('#burgerSelect').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        } else {
            // Prevent actual form submission for demo purposes just like original, or let it post if there's a backend.
            e.preventDefault();
            $('#orderError').removeClass('alert-danger d-none').addClass('alert-success d-block').text("Order validated successfully!");
        }
    });

    $('#orderForm input, #orderForm select').on('input change', function() {
        $(this).removeClass('is-invalid');
        $('#orderError').addClass('d-none');
    });
});
</script>

<?php include 'includes/footer.php'; ?>