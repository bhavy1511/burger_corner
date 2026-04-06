<?php include 'includes/header.php'; ?>

<?php
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        // Check if email already exists
        $check_email = "SELECT id FROM users WHERE email = '$email'";
        $result = $conn->query($check_email);
        if ($result->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (first_name, last_name, email, phone, password) VALUES ('$first_name', '$last_name', '$email', '$phone', '$hashed_password')";
            
            if ($conn->query($sql) === TRUE) {
                $success = "Registration successful! You can now <a href='login.php' class='alert-link'>login</a>.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>

<div class="container mt-5 mb-5 min-vh-50">

    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-6">
            
            <div class="text-center mb-4 animate-fade-in">
                <div class="d-inline-block bg-danger bg-opacity-10 p-3 rounded-circle mb-3">
                    <i class="fa-solid fa-user-plus text-danger fs-1"></i>
                </div>
                <h2 class="fw-bold">Create an Account</h2>
                <p class="text-muted">Join Burger Corner for exclusive offers & fast ordering</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">
                
                <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success mb-4"><?php echo $success; ?></div>
                <?php endif; ?>

                <form id="registerForm" method="POST" action="register.php">
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label text-muted fw-semibold small text-uppercase">First Name</label>
                            <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-user"></i></span>
                                <input type="text" id="regFirstName" name="first_name" class="form-control border-0 ps-0 shadow-none" placeholder="John" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold small text-uppercase">Last Name</label>
                            <input type="text" id="regLastName" name="last_name" class="form-control form-control-lg shadow-sm border rounded-3" placeholder="Doe" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Email Address</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                            <input type="email" id="regEmail" name="email" class="form-control border-0 ps-0 shadow-none" placeholder="name@example.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Phone Number (Optional)</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-phone"></i></span>
                            <input type="tel" id="regPhone" name="phone" class="form-control border-0 ps-0 shadow-none" placeholder="+91 98765 43210">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Password</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" id="regPassword" name="password" class="form-control border-0 ps-0 shadow-none" placeholder="Create a strong password" required minlength="8">
                            <button class="btn btn-outline-secondary border-0 bg-white" type="button" onclick="togglePassword('regPassword')">
                                <i class="fa-regular fa-eye" id="regPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text small text-muted mt-2">Must be at least 8 characters long.</div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Confirm Password</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" id="regConfirmPassword" name="confirm_password" class="form-control border-0 ps-0 shadow-none" placeholder="Confirm your password" required>
                            <button class="btn btn-outline-secondary border-0 bg-white" type="button" onclick="togglePassword('regConfirmPassword')">
                                <i class="fa-regular fa-eye" id="regConfirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="fa-solid fa-user-plus me-2"></i> Create Account
                    </button>

                </form>
                
                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted mb-0">Already have an account? <a href="login.php" class="text-danger fw-bold text-decoration-none">Log in</a></p>
                </div>
            </div>
            
        </div>
    </div>

</div>

<script src="js/auth.js"></script>

<?php include 'includes/footer.php'; ?>
