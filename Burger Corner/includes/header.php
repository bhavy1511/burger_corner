<?php
session_start();
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Corner | Premium Quality</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <nav class="navbar custom-navbar navbar-expand-lg sticky-top">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <i class="fa-solid fa-burger"></i> Burger Corner
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link" href="menu.php"><i class="fa-solid fa-utensils me-1"></i> Menu</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping me-1"></i> Cart</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="reviews.php"><i class="fa-solid fa-star me-1"></i> Reviews</a>
                    </li>

<?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="profile.php">
                            <?php if (!empty($_SESSION['profile_picture']) && file_exists('images/users/' . $_SESSION['profile_picture'])): ?>
                                <img src="images/users/<?php echo htmlspecialchars($_SESSION['profile_picture']); ?>" alt="Profile" class="rounded-circle border border-1 border-white shadow-sm me-2" style="width: 25px; height: 25px; object-fit: cover;">
                            <?php else: ?>
                                <i class="fa-solid fa-user me-1"></i>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($_SESSION['first_name']); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="fa-solid fa-user me-1"></i> Login</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="register.php"><i class="fa-solid fa-user-plus me-1"></i> Register</a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn btn-danger px-4" href="menu.php">Order Now</a>
                    </li>

                </ul>
            </div>

        </div>

    </nav>
    <main class="main-content">