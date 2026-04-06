<?php include 'includes/header.php'; ?>

<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_picture'] = $user['profile_picture'];

                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<div class="container mt-5 mb-5 min-vh-50">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <div class="text-center mb-4 animate-fade-in">
                <div class="d-inline-block bg-danger bg-opacity-10 p-3 rounded-circle mb-3">
                    <i class="fa-solid fa-user text-danger fs-1"></i>
                </div>
                <h2 class="fw-bold">Welcome Back</h2>
                <p class="text-muted">Sign in to continue to Burger Corner</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">

                <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <form id="loginForm" method="POST" action="login.php">

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Email Address</label>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control border-0 ps-0 shadow-none" placeholder="name@example.com" required>
                        </div>
                        <div class="invalid-feedback" id="emailError"></div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label text-muted fw-semibold small text-uppercase mb-0">Password</label>
                            <a href="forgot_password.php" class="text-danger text-decoration-none small fw-semibold">Forgot Password?</a>
                        </div>
                        <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden mt-2">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control border-0 ps-0 shadow-none" placeholder="Enter your password" required>
                            <button class="btn btn-outline-secondary border-0 bg-white" type="button" onclick="togglePassword('password')">
                                <i class="fa-regular fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="passwordError"></div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label text-muted small" for="rememberMe">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Log In
                    </button>

                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted mb-0">Don't have an account? <a href="register.php" class="text-danger fw-bold text-decoration-none">Sign up</a></p>
                </div>
            </div>

        </div>
    </div>

</div>

<script src="js/auth.js"></script>

<?php include 'includes/footer.php'; ?>