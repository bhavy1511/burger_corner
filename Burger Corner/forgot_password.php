<?php
include 'includes/header.php';
?>

<?php
$message = "";
$error = "";
$show_otp_form = false;
$show_password_form = false;
$verified_email = "";

// Function to generate OTP
function generateOTP($length = 6)
{
    return random_int(pow(10, $length - 1), pow(10, $length) - 1);
}

// Send SMTP command and return server response
function smtpSendCommand($connection, $command)
{
    fwrite($connection, $command);
    $response = '';
    while ($line = fgets($connection, 515)) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $response;
}

// Function to send OTP email via SMTP
function sendOTPEmail($email, $user_name, $otp, &$errorMessage = '')
{
    if (!extension_loaded('openssl')) {
        error_log('SMTP Error: OpenSSL extension is not installed.');
        return false;
    }

    $smtpHost = 'ssl://smtp.gmail.com';
    $smtpPort = 465;
    $smtpUser = 'divyanakum1999@gmail.com';
    $smtpPass = 'hjomusdxhugawdoc'; // your Gmail app password (spaces removed)
    $fromEmail = 'divyanakum1999@gmail.com';
    $fromName = 'Burger Corner';

    $subject = 'Burger Corner Password Reset OTP';
    $body = "<html><body>" .
        "<p>Hi " . htmlspecialchars($user_name, ENT_QUOTES) . ",</p>" .
        "<p>You requested a password reset. Use the OTP below to verify your account:</p>" .
        "<p style='font-size:24px; font-weight:bold; letter-spacing:4px; background:#f2f2f2; display:inline-block; padding:10px 20px;'>" . htmlspecialchars($otp, ENT_QUOTES) . "</p>" .
        "<p>This OTP is valid for 15 minutes.</p>" .
        "<p>If you did not request this, please ignore this email.</p>" .
        "</body></html>";

    $headers = "From: {$fromName} <{$fromEmail}>\r\n";
    $headers .= "Reply-To: {$fromEmail}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Subject: {$subject}\r\n";
    $headers .= "To: <{$email}>\r\n";
    $headers .= "Date: " . date('r') . "\r\n";

    $connection = stream_socket_client("{$smtpHost}:{$smtpPort}", $errno, $errstr, 15);
    if (!$connection) {
        $errorMessage = "SMTP connection failed: {$errno} {$errstr}";
        return false;
    }

    // Read initial 220 greeting from the server
    $greeting = '';
    while ($line = fgets($connection, 515)) {
        $greeting .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    if (strpos($greeting, '220') === false) {
        $errorMessage = "SMTP connection greeting failed: {$greeting}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, "EHLO localhost\r\n");
    if (strpos($response, '250') === false) {
        $errorMessage = "SMTP EHLO failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, "AUTH LOGIN\r\n");
    if (strpos($response, '334') === false) {
        $errorMessage = "SMTP AUTH LOGIN failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, base64_encode($smtpUser) . "\r\n");
    if (strpos($response, '334') === false) {
        $errorMessage = "SMTP username step failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, base64_encode($smtpPass) . "\r\n");
    if (strpos($response, '235') === false) {
        $errorMessage = "SMTP password auth failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, "MAIL FROM:<{$fromEmail}>\r\n");
    if (strpos($response, '250') === false) {
        $errorMessage = "SMTP MAIL FROM failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, "RCPT TO:<{$email}>\r\n");
    if (strpos($response, '250') === false && strpos($response, '251') === false) {
        $errorMessage = "SMTP RCPT TO failed: {$response}";
        fclose($connection);
        return false;
    }

    $response = smtpSendCommand($connection, "DATA\r\n");
    if (strpos($response, '354') === false) {
        $errorMessage = "SMTP DATA failed: {$response}";
        fclose($connection);
        return false;
    }

    $message = $headers . "\r\n" . $body . "\r\n.\r\n";
    $response = smtpSendCommand($connection, $message);
    if (strpos($response, '250') === false) {
        $errorMessage = "SMTP message send failed: {$response}";
        fclose($connection);
        return false;
    }

    smtpSendCommand($connection, "QUIT\r\n");
    fclose($connection);
    return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = isset($_POST['action']) ? $_POST['action'] : 'send_otp';

    if ($action == 'send_otp') {
        // Send OTP step
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        if (empty($email)) {
            $error = "Please enter your email address.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            // Check if email exists
            $sql = "SELECT id, first_name FROM users WHERE email = '$email'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Generate OTP and expiration
                $reset_otp = generateOTP();
                $_SESSION['otp'] = $reset_otp;
                $reset_expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

                // Update user with OTP and expiration
                $reset_otp_escaped = mysqli_real_escape_string($conn, $reset_otp);
                $email_escaped = mysqli_real_escape_string($conn, $email);
                $update_sql = "UPDATE users SET reset_otp = '$reset_otp_escaped', reset_expires = '$reset_expires' WHERE email = '$email_escaped'";

                if ($conn->query($update_sql)) {
                    // Send OTP using the configured Gmail SMTP
                    $smtpError = '';
                    if (sendOTPEmail($email, $user['first_name'], $reset_otp, $smtpError)) {
                        $_SESSION['otp_email'] = $email;
                        $show_otp_form = true;
                        $message = "<strong>✓ OTP Sent Successfully!</strong> Check your email for the 6-digit code. It expires in 15 minutes.";
                    } else {
                        $error = "Failed to send OTP email: " . htmlspecialchars($smtpError);
                    }
                } else {
                    $error = "Error generating one-time password. Please try again.";
                }
            } else {
                $error = "No account found with this email address.";
            }
        }
    } elseif ($action == 'verify_otp') {
        // OTP verification step
        $otp = mysqli_real_escape_string($conn, $_POST['otp']);
        $email = isset($_SESSION['otp_email']) ? $_SESSION['otp_email'] : '';

        if (empty($otp)) {
            $error = "Please enter the OTP.";
            $show_otp_form = true;
        } elseif (empty($email)) {
            $error = "Session expired. Please request a new OTP.";
        } else {
            // Verify OTP from database
            $otp_escaped = mysqli_real_escape_string($conn, $otp);
            $email_escaped = mysqli_real_escape_string($conn, $email);
            $sql = "SELECT reset_otp, reset_expires FROM users WHERE email = '$email_escaped'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $stored_otp = $user['reset_otp'];
                $expire_time = strtotime($user['reset_expires']);

                if (time() > $expire_time) {
                    $error = "OTP has expired. Please request a new OTP.";
                    unset($_SESSION['otp_email']);
                } elseif ($otp !== $stored_otp) {
                    $error = "Invalid OTP. Please try again.";
                    $show_otp_form = true;
                } else {
                    $message = "OTP verified successfully! Now create your new password.";
                    $show_password_form = true;
                    $verified_email = $email;
                }
            } else {
                $error = "User not found.";
                $show_otp_form = true;
            }
        }
    } elseif ($action == 'reset_password') {
        // Password reset step
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($new_password) || empty($confirm_password)) {
            $error = "Please enter and confirm your new password.";
            $show_password_form = true;
            $verified_email = $email;
        } elseif ($new_password !== $confirm_password) {
            $error = "Passwords do not match. Please try again.";
            $show_password_form = true;
            $verified_email = $email;
        } elseif (strlen($new_password) < 8) {
            $error = "Password must be at least 8 characters long.";
            $show_password_form = true;
            $verified_email = $email;
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $hashed_password_escaped = mysqli_real_escape_string($conn, $hashed_password);
            $email_escaped = mysqli_real_escape_string($conn, $email);

            // Update password and clear OTP
            $update_sql = "UPDATE users SET password = '$hashed_password_escaped', reset_otp = NULL, reset_expires = NULL WHERE email = '$email_escaped'";
            if ($conn->query($update_sql)) {
                $message = "Password reset successfully! You can now <a href='login.php' class='text-danger fw-bold'>login with your new password</a>";
                unset($_SESSION['otp_email']);
            } else {
                $error = "Error resetting password. Please try again.";
                $show_password_form = true;
                $verified_email = $email;
            }
        }
    }
}

?>

<div class="container mt-5 mb-5 min-vh-50">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <div class="text-center mb-4 animate-fade-in">
                <div class="d-inline-block bg-danger bg-opacity-10 p-3 rounded-circle mb-3">
                    <i class="fa-solid fa-key text-danger fs-1"></i>
                </div>
                <h2 class="fw-bold">Forgot Password</h2>
                <p class="text-muted">Enter your email address and we'll send you a one-time password (OTP) for resetting your password.</p>
            </div>

            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 animate-fade-in" style="animation-delay: 0.1s;">

                <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($message): ?>
                    <div class="alert alert-success mb-4"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Email Form -->
                <?php if (!$show_otp_form && !$show_password_form): ?>
                    <form id="forgotForm" method="POST" action="forgot_password.php">
                        <input type="hidden" name="action" value="send_otp">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold small text-uppercase">Email Address</label>
                            <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                                <input type="text" id="email" name="email" class="form-control border-0 ps-0 shadow-none" placeholder="name@example.com">
                            </div>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                            <i class="fa-solid fa-paper-plane me-2"></i> Send OTP
                        </button>
                    </form>
                <?php endif; ?>

                <!-- OTP Verification Form -->
                <?php if ($show_otp_form && !$show_password_form): ?>
                    <form id="otpForm" method="POST" action="forgot_password.php">
                        <input type="hidden" name="action" value="verify_otp">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold small text-uppercase">Enter 6-Digit OTP</label>
                            <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-shield"></i></span>
                                <input type="text" id="otp" name="otp" class="form-control border-0 ps-0 shadow-none text-center font-monospace" placeholder="000000">
                            </div>
                            <div class="invalid-feedback" id="otpError"></div>
                            <small class="text-muted d-block mt-2"><i class="fa-solid fa-info-circle"></i> Check your email for the OTP (expires in 15 minutes)</small>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                            <i class="fa-solid fa-check me-2"></i> Verify OTP
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Password Reset Form -->
                <?php if ($show_password_form): ?>
                    <form id="resetForm" method="POST" action="forgot_password.php">
                        <input type="hidden" name="action" value="reset_password">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($verified_email); ?>">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold small text-uppercase">New Password</label>
                            <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="new_password" name="new_password" class="form-control border-0 ps-0 shadow-none" placeholder="••••••••">
                            </div>
                            <div class="invalid-feedback" id="newPasswordError"></div>
                            <small class="text-muted d-block mt-2">Minimum 8 characters</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold small text-uppercase">Confirm Password</label>
                            <div class="input-group input-group-lg shadow-sm border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control border-0 ps-0 shadow-none" placeholder="••••••••">
                            </div>
                            <div class="invalid-feedback" id="confirmPasswordError"></div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                            <i class="fa-solid fa-key me-2"></i> Reset Password
                        </button>
                    </form>
                <?php endif; ?>

                <div class="text-center mt-4 pt-3 border-top">
                    <?php if (!$show_otp_form && !$show_password_form): ?>
                        <p class="text-muted mb-0">Remember your password? <a href="login.php" class="text-danger fw-bold text-decoration-none">Back to Login</a></p>
                    <?php else: ?>
                        <p class="text-muted mb-0"><a href="forgot_password.php" class="text-danger fw-bold text-decoration-none">Start Over</a></p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    // Forgot Form (Email)
    $('#forgotForm').on('submit', function(e) {
        let valid = true;
        const email = $('#email').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!email) {
            $('#email').addClass('is-invalid');
            $('#emailError').text('Email is required.');
            valid = false;
        } else if (!emailRegex.test(email)) {
            $('#email').addClass('is-invalid');
            $('#emailError').text('Please enter a valid email address.');
            valid = false;
        } else {
            $('#email').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // OTP Form
    $('#otpForm').on('submit', function(e) {
        let valid = true;
        const otp = $('#otp').val().trim();
        const otpRegex = /^\d{6}$/;

        if (!otp) {
            $('#otp').addClass('is-invalid');
            $('#otpError').text('OTP is required.');
            valid = false;
        } else if (!otpRegex.test(otp)) {
            $('#otp').addClass('is-invalid');
            $('#otpError').text('Please enter a valid 6-digit OTP.');
            valid = false;
        } else {
            $('#otp').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Reset Password Form
    $('#resetForm').on('submit', function(e) {
        let valid = true;
        const newPassword = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();

        if (newPassword.length < 8) {
            $('#new_password').addClass('is-invalid');
            $('#newPasswordError').text('Password must be at least 8 characters long.');
            valid = false;
        } else {
            $('#new_password').removeClass('is-invalid');
        }

        if (!confirmPassword) {
            $('#confirm_password').addClass('is-invalid');
            $('#confirmPasswordError').text('Please confirm your password.');
            valid = false;
        } else if (newPassword !== confirmPassword) {
            $('#confirm_password').addClass('is-invalid');
            $('#confirmPasswordError').text('Passwords do not match.');
            valid = false;
        } else {
            $('#confirm_password').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Filter non-numeric chars in OTP field while typing
    $('#otp').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').substring(0, 6);
    });
});
</script>

<?php include 'includes/footer.php'; ?>