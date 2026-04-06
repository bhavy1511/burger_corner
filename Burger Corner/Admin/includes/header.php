<?php
session_start();
require_once '../includes/db.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Burger Corner</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Core Style (Theme variables) -->
    <link rel="stylesheet" href="../css/style.css">
    <!-- Admin Specific Style (Layout bounds) -->
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>

    <div class="admin-wrapper">
        
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="index.php" class="sidebar-brand d-flex align-items-center gap-2">
                    <i class="fa-solid fa-burger"></i> Admin Panel
                </a>
            </div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="index.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="manage_orders.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-receipt"></i> Orders
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="manage_menu.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_menu.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-utensils"></i> Menu Items
                    </a>
                </li>
            </ul>
            
            <div class="mt-auto p-4 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                <a href="../index.php" class="sidebar-link text-danger">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="admin-content">
            
            <!-- Top Navbar -->
            <header class="admin-topbar">
                <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                    <i class="fa-solid fa-bars"></i>
                </button>
                
                <h5 class="mb-0 fw-bold ms-2 d-none d-md-block" id="pageTitle">Admin Dashboard</h5>
                
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <button class="btn btn-light rounded-pill border shadow-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-circle-user fs-4 text-danger"></i>
                            <span class="fw-semibold d-none d-sm-inline">Admin User</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 radius-md mt-2">
                            <li><h6 class="dropdown-header">Logged in as Admin</h6></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user me-2"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../index.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="admin-main">
