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
                <h2 class="fw-bold">Secure Checkout</h2>
                <p class="text-muted">Enter your payment details to complete the order</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">
                
                <form id="checkoutForm" method="POST">
                    
                    <div id="checkoutError" class="alert alert-danger d-none small py-2 mb-4" role="alert"></div>

                    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                        <i class="fa-solid fa-shield-halved text-success fs-4 me-3"></i>
                        <h5 class="fw-bold mb-0">Payment Information</h5>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Cardholder Name</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-user"></i></span>
                            <input type="text" id="name" class="form-control border-0 ps-0 shadow-none" placeholder="John Doe">
                        </div>
                        <div class="invalid-feedback" id="nameError"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Card Number</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-credit-card"></i></span>
                            <input type="text" id="card" class="form-control border-0 ps-0 shadow-none" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>
                        <div class="invalid-feedback" id="cardError"></div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-sm-6 mb-4 mb-sm-0">
                            <label class="form-label text-muted fw-semibold small text-uppercase">Expiry Date</label>
                            <input type="text" id="expiry" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="MM/YY">
                            <div class="invalid-feedback" id="expiryError"></div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label text-muted fw-semibold small text-uppercase">CVV</label>
                            <input type="password" id="cvv" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="123" maxlength="4">
                            <div class="invalid-feedback" id="cvvError"></div>
                        </div>
                    </div>

                    <button class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="fa-solid fa-lock me-2"></i> Pay Now securely
                    </button>

                </form>
            </div>
            
            <div class="text-center mt-3 text-muted small">
                <i class="fa-solid fa-lock me-1"></i> Your data is 256-bit encrypted and safe.
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#checkoutForm').on('submit', function(e) {
        let valid = true;
        
        const name = $('#name').val().trim();
        if (!name) {
            $('#name').addClass('is-invalid');
            $('#nameError').text('Cardholder Name is required.');
            valid = false;
        } else {
            $('#name').removeClass('is-invalid');
        }

        const cardRaw = $('#card').val().replace(/\s+/g, '');
        const cardRegex = /^\d{16}$/;
        if (!cardRaw) {
            $('#card').addClass('is-invalid');
            $('#cardError').text('Card Number is required.');
            valid = false;
        } else if (!cardRegex.test(cardRaw)) {
            $('#card').addClass('is-invalid');
            $('#cardError').text('Please enter a valid 16-digit card number.');
            valid = false;
        } else {
            $('#card').removeClass('is-invalid');
        }

        const expiry = $('#expiry').val().trim();
        const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
        if (!expiry) {
            $('#expiry').addClass('is-invalid');
            $('#expiryError').text('Expiry Date is required.');
            valid = false;
        } else if (!expiryRegex.test(expiry)) {
            $('#expiry').addClass('is-invalid');
            $('#expiryError').text('Please use MM/YY format.');
            valid = false;
        } else {
            $('#expiry').removeClass('is-invalid');
        }

        const cvv = $('#cvv').val().trim();
        const cvvRegex = /^\d{3,4}$/;
        if (!cvv) {
            $('#cvv').addClass('is-invalid');
            $('#cvvError').text('CVV is required.');
            valid = false;
        } else if (!cvvRegex.test(cvv)) {
            $('#cvv').addClass('is-invalid');
            $('#cvvError').text('Please enter a valid 3 or 4 digit CVV.');
            valid = false;
        } else {
            $('#cvv').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        } else {
            e.preventDefault();
            $('#checkoutError').removeClass('alert-danger d-none').addClass('alert-success d-block').text("Payment processed securely!");
        }
    });

    $('#checkoutForm input').on('input', function() {
        $(this).removeClass('is-invalid');
        $('#checkoutError').addClass('d-none');
        
        // Auto-format card number
        if ($(this).attr('id') === 'card') {
            let v = $(this).val().replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let matches = v.match(/\d{4,16}/g);
            let match = matches && matches[0] || '';
            let parts = [];
            for (let i=0, len=match.length; i<len; i+=4) {
                parts.push(match.substring(i, i+4));
            }
            if (parts.length) {
                $(this).val(parts.join(' '));
            } else {
                $(this).val(v);
            }
        }
        
        // Auto-format expiry
        if ($(this).attr('id') === 'expiry') {
            let v = $(this).val().replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            if (v.length >= 3) {
                $(this).val(v.substring(0,2) + '/' + v.substring(2,4));
            } else {
                $(this).val(v);
            }
        }
    });
});
</script>
<?php include 'includes/footer.php'; ?>