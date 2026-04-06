<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$upload_error = '';
$upload_success = '';

// Handle Profile Picture Upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $file = $_FILES['profile_picture'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] === UPLOAD_ERR_OK) {
        if (!in_array($file['type'], $allowedTypes)) {
            $upload_error = 'Only JPG, PNG, GIF, and WebP files are allowed.';
        } elseif ($file['size'] > $maxSize) {
            $upload_error = 'File size must be under 2MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $uploadPath = 'images/users/' . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Remove old picture to save space if it exists
                $sql = "SELECT profile_picture FROM users WHERE id = $user_id";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $old_pic = $row['profile_picture'];
                    if (!empty($old_pic) && file_exists('images/users/' . $old_pic)) {
                        unlink('images/users/' . $old_pic);
                    }
                }

                // Update Database
                $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->bind_param("si", $newFileName, $user_id);
                if ($stmt->execute()) {
                    $_SESSION['profile_picture'] = $newFileName;
                    $upload_success = 'Profile picture updated successfully!';
                } else {
                    $upload_error = 'Failed to update database.';
                }
            } else {
                $upload_error = 'Failed to save the uploaded file.';
            }
        }
    } else {
        $upload_error = 'An error occurred during upload.';
    }
}

$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Fetch orders
$orders_sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders_result = $conn->query($orders_sql);
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center mb-4">
                
                <?php if ($upload_error): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $upload_error; ?></div>
                <?php endif; ?>
                <?php if ($upload_success): ?>
                    <div class="alert alert-success py-2 small"><?php echo $upload_success; ?></div>
                <?php endif; ?>

                <div class="position-relative d-inline-block mx-auto mb-3">
                    <?php if (!empty($user['profile_picture']) && file_exists('images/users/' . $user['profile_picture'])): ?>
                        <img src="images/users/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile Picture" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fff;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle text-danger shadow-sm" style="width: 120px; height: 120px; border: 4px solid #fff;">
                            <i class="fa-solid fa-user fs-1"></i>
                        </div>
                    <?php endif; ?>
                    
                    <button class="btn btn-danger btn-sm rounded-circle position-absolute bottom-0 end-0 shadow" style="width: 32px; height: 32px;" onclick="document.getElementById('profilePicInput').click();">
                        <i class="fa-solid fa-camera"></i>
                    </button>
                    <form method="POST" action="profile.php" enctype="multipart/form-data" id="profilePicForm" class="d-none">
                        <input type="file" name="profile_picture" id="profilePicInput" accept="image/jpeg, image/png, image/gif, image/webp" onchange="document.getElementById('profilePicForm').submit();">
                    </form>
                </div>

                <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
                <p class="text-muted small mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                <hr>
                <div class="text-start mb-3">
                    <p class="mb-1 text-muted small text-uppercase fw-semibold">Phone</p>
                    <p class="fw-medium"><?php echo htmlspecialchars($user['phone'] ?: 'Not provided'); ?></p>
                    <p class="mb-1 text-muted small text-uppercase fw-semibold">Member Since</p>
                    <p class="fw-medium"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                </div>
                <a href="logout.php" class="btn btn-outline-danger w-100 rounded-pill">Logout</a>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="row g-4 mb-4">
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small fw-bold opacity-75">Total Orders</h6>
                                <h2 class="mb-0 fw-bold"><?php echo $orders_result->num_rows; ?></h2>
                            </div>
                            <i class="fa-solid fa-bag-shopping fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small fw-bold opacity-75">Account Status</h6>
                                <h2 class="mb-0 fw-bold">Active</h2>
                            </div>
                            <i class="fa-solid fa-circle-check fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-4">Order History</h4>
                
                <?php if ($orders_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = $orders_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td class="fw-bold">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $order['status'] == 'completed' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'danger'); ?> px-3 py-2 rounded-pill">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-dark rounded-pill px-3">Details</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-receipt text-muted fs-1 mb-3"></i>
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="menu.php" class="btn btn-danger rounded-pill px-4 mt-2">Order Now</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
