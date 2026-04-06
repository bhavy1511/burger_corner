<?php include 'includes/header.php'; ?>

<?php
$message = "";
$error = "";
$otp_valid = false;
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $otp = isset($_POST['otp']) ? mysqli_real_escape_string($conn, $_POST['otp']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (empty($email) || empty($otp) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $sql = "SELECT id, reset_otp, reset_expires FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $current_time = date('Y-m-d H:i:s');

            if ($user['reset_otp'] === $otp && $current_time <= $user['reset_expires']) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET password = '$hashed_password', reset_otp = NULL, reset_expires = NULL WHERE email = '$email'";

                if ($conn->query($update_sql)) {
                    $message = "Password reset successfully! You can now <a href='login.php' class='text-danger fw-bold'>login</a> with your new password.";
                } else {
                    $error = "Error updating password. Please try again.";
                }
            } else {
                $error = "Invalid OTP or OTP has expired.";
            }
        } else {
            $error = "No account found with this email address.";
        }
    }
}
?>

<div class="container mt-5 mb-5 min-vh-50">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <div class="text-center mb-4 animate-fade-in">
                <div class="d-inline-block bg-danger bg-opacity-10 p-3 rounded-circle mb-3">
                    <i class="fa-solid fa-lock text-danger fs-1"></i>
                </div>
                <h2 class="fw-bold">Reset Password</h2>
                <p class="text-muted">Enter your email, OTP and new password</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">

                <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($message): ?>
                    <div class="alert alert-success mb-4"><?php echo $message; ?></div>
                <?php endif; ?>

                <form id="resetForm" method="POST" action="reset_password.php">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Email Address</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="form-control border-0 ps-0 shadow-none" placeholder="name@example.com" required>
                        </div>
                        <div class="invalid-feedback" id="emailError"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">One-Time Password</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-key"></i></span>
                            <input type="text" id="otp" name="otp" class="form-control border-0 ps-0 shadow-none" placeholder="Enter OTP" required>
                        </div>
                        <div class="invalid-feedback" id="otpError"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">New Password</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control border-0 ps-0 shadow-none" placeholder="Enter new password" required>
                            <button class="btn btn-outline-secondary border-0 bg-white" type="button" onclick="togglePassword('password')">
                                <i class="fa-regular fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="passwordError"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Confirm New Password</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control border-0 ps-0 shadow-none" placeholder="Confirm new password" required>
                            <button class="btn btn-outline-secondary border-0 bg-white" type="button" onclick="togglePassword('confirm_password')">
                                <i class="fa-regular fa-eye" id="confirmPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="confirmPasswordError"></div>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="fa-solid fa-key me-2"></i> Reset Password
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted mb-0">Remember your password? <a href="login.php" class="text-danger fw-bold text-decoration-none">Back to Login</a></p>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId === 'password' ? 'passwordIcon' : 'confirmPasswordIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fa-solid fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fa-regular fa-eye';
        }
    }

    document.getElementById('resetForm').addEventListener('submit', function(e) {
        let hasError = false;
        const email = document.getElementById('email');
        const otp = document.getElementById('otp');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        if (!email.value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
            document.getElementById('emailError').textContent = 'Please enter a valid email address';
            email.classList.add('is-invalid');
            hasError = true;
        } else {
            email.classList.remove('is-invalid');
        }

        if (!otp.value || otp.value.length !== 6) {
            document.getElementById('otpError').textContent = 'Enter a 6-digit OTP';
            otp.classList.add('is-invalid');
            hasError = true;
        } else {
            otp.classList.remove('is-invalid');
        }

        if (password.value.length < 6) {
            document.getElementById('passwordError').textContent = 'Password must be at least 6 characters';
            password.classList.add('is-invalid');
            hasError = true;
        } else {
            password.classList.remove('is-invalid');
        }

        if (password.value !== confirmPassword.value) {
            document.getElementById('confirmPasswordError').textContent = 'Passwords do not match';
            confirmPassword.classList.add('is-invalid');
            hasError = true;
        } else {
            confirmPassword.classList.remove('is-invalid');
        }

        if (hasError) {
            e.preventDefault();
        }
    });
</script>

<?php include 'includes/footer.php'; ?>