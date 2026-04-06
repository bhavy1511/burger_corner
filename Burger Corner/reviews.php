<?php include 'includes/header.php'; ?>

<?php
$error = '';
$success = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = mysqli_real_escape_string($conn, trim($_POST['comment']));

    // Simple backend validation to complement jQuery frontend
    if (!$product_id || !$rating || !$comment) {
        $error = "All fields are required.";
    } elseif ($rating < 1 || $rating > 5) {
        $error = "Rating must be between 1 and 5 stars.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comment);
        
        if ($stmt->execute()) {
            $success = "Thank you! Your review has been posted.";
        } else {
            $error = "Failed to post review. Please try again.";
        }
    }
}

// Fetch average rating
$avg_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews";
$avg_res = $conn->query($avg_sql);
$avg_data = $avg_res->fetch_assoc();
$overall_rating = $avg_data['total_reviews'] > 0 ? round($avg_data['avg_rating'], 1) : 0;

// Fetch all reviews
$sql = "SELECT r.*, u.first_name, u.last_name, u.profile_picture, p.name as product_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        JOIN products p ON r.product_id = p.id 
        ORDER BY r.created_at DESC";
$reviews_result = $conn->query($sql);

// Fetch products for dropdown (only valid orders for the logged in user)
$products_result = false;
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $products_sql = "SELECT DISTINCT p.id, p.name 
                     FROM products p 
                     JOIN order_items oi ON p.id = oi.product_id 
                     JOIN orders o ON oi.order_id = o.id 
                     WHERE o.user_id = $uid AND o.status != 'cancelled' AND p.is_active = TRUE";
    $products_result = $conn->query($products_sql);
}
?>

<div class="container mt-5 mb-5">
    
    <div class="text-center mb-5 animate-fade-in">
        <div class="d-inline-flex flex-column align-items-center mb-3">
            <h1 class="display-3 fw-bold text-danger mb-0"><?php echo $overall_rating > 0 ? number_format($overall_rating, 1) : "N/A"; ?></h1>
            <div class="text-warning fs-3 mt-2">
                <?php
                for($i=1; $i<=5; $i++){
                    if($overall_rating >= $i) echo '<i class="fa-solid fa-star"></i>';
                    elseif($overall_rating >= $i - 0.5) echo '<i class="fa-solid fa-star-half-stroke"></i>';
                    else echo '<i class="fa-regular fa-star"></i>';
                }
                ?>
            </div>
            <span class="text-muted small mt-1">Based on <?php echo $avg_data['total_reviews']; ?> reviews</span>
        </div>
        <h2 class="fw-bold">Customer Reviews</h2>
        <p class="text-muted">See what people are saying about Burger Corner!</p>
    </div>

    <!-- Review Form -->
    <?php if(isset($_SESSION['user_id'])): ?>
        <?php if($products_result && $products_result->num_rows > 0): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 mx-auto" style="max-width: 800px;">
                <h4 class="fw-bold mb-3 border-bottom pb-2"><i class="fa-solid fa-pen-to-square text-danger me-2"></i> Write a Review</h4>
        
        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success py-2 small"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form id="reviewForm" method="POST" action="reviews.php">
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-semibold small text-uppercase">Select Product</label>
                    <select id="reviewProduct" name="product_id" class="form-select border-0 shadow-sm bg-light">
                        <option value="" disabled selected>Which item did you try?</option>
                        <?php while($p = $products_result->fetch_assoc()): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <div class="invalid-feedback" id="reviewProductError"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-semibold small text-uppercase">Rating</label>
                    <select id="reviewRating" name="rating" class="form-select border-0 shadow-sm bg-light text-warning fw-bold">
                        <option value="" disabled selected class="text-dark">Select Stars</option>
                        <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; (5/5) Amazing</option>
                        <option value="4">&#9733;&#9733;&#9733;&#9733;&#9734; (4/5) Very Good</option>
                        <option value="3">&#9733;&#9733;&#9733;&#9734;&#9734; (3/5) Average</option>
                        <option value="2">&#9733;&#9733;&#9734;&#9734;&#9734; (2/5) Poor</option>
                        <option value="1">&#9733;&#9734;&#9734;&#9734;&#9734; (1/5) Terrible</option>
                    </select>
                    <div class="invalid-feedback" id="reviewRatingError"></div>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted fw-semibold small text-uppercase">Your Comment</label>
                <textarea id="reviewComment" name="comment" class="form-control border-0 shadow-sm bg-light" rows="3" placeholder="Tell us what you think..."></textarea>
                <div class="invalid-feedback" id="reviewCommentError"></div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 shadow-sm fw-bold">Post Review</button>
            </div>
        </form>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center shadow-sm rounded-4 border-0 mx-auto mb-5 py-4" style="max-width: 600px;">
                <i class="fa-solid fa-cart-arrow-down text-warning fs-1 mb-3"></i>
                <h5 class="fw-bold">No completed orders yet!</h5>
                <p class="mb-4 text-muted">You can only write reviews for items that you have successfully purchased.</p>
                <a href="menu.php" class="btn btn-warning rounded-pill px-4 shadow-sm fw-bold">Order Something Delicious</a>
            </div>
        <?php endif; ?>
    <?php else: ?>
    <div class="alert alert-info text-center shadow-sm rounded-4 border-0 mx-auto mb-5 py-4" style="max-width: 600px;">
        <i class="fa-solid fa-circle-info fs-3 mb-2"></i>
        <h5>Want to share your experience?</h5>
        <p class="mb-3">Log in to post a review and help others find the best burgers!</p>
        <a href="login.php" class="btn btn-outline-dark rounded-pill px-4">Log in Now</a>
    </div>
    <?php endif; ?>

    <!-- Reviews Grid -->
    <div class="row g-4">
    <?php if ($reviews_result->num_rows > 0): ?>
        <?php while($row = $reviews_result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <?php if (!empty($row['profile_picture']) && file_exists('images/users/' . $row['profile_picture'])): ?>
                            <img src="images/users/<?php echo htmlspecialchars($row['profile_picture']); ?>" class="rounded-circle shadow-sm me-3" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle shadow-sm me-3" style="width: 50px; height: 50px;">
                                <i class="fa-solid fa-user fs-4"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($row['first_name'] . " " . mb_substr($row['last_name'], 0, 1) . "."); ?></h6>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 mb-2">
                            <i class="fa-solid fa-burger me-1"></i> <?php echo htmlspecialchars($row['product_name']); ?>
                        </span><br>
                        <span class="text-warning small">
                            <?php 
                            for($i=1; $i<=5; $i++){
                                echo $i <= $row['rating'] ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                            }
                            ?>
                        </span>
                    </div>
                    
                    <p class="card-text text-secondary mt-2 fst-italic">"<?php echo nl2br(htmlspecialchars($row['comment'])); ?>"</p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5 opacity-50">
            <i class="fa-regular fa-comment-dots display-1 mb-3"></i>
            <h3>No Reviews Yet</h3>
            <p>Be the first to share your thoughts!</p>
        </div>
    <?php endif; ?>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#reviewForm').on('submit', function(e) {
        let valid = true;
        
        const product = $('#reviewProduct').val();
        if (!product) {
            $('#reviewProduct').addClass('is-invalid');
            $('#reviewProductError').text('Please select a product.');
            valid = false;
        } else {
            $('#reviewProduct').removeClass('is-invalid');
        }

        const rating = $('#reviewRating').val();
        if (!rating) {
            $('#reviewRating').addClass('is-invalid');
            $('#reviewRatingError').text('Please select a star rating.');
            valid = false;
        } else {
            $('#reviewRating').removeClass('is-invalid');
        }

        const comment = $('#reviewComment').val().trim();
        if (!comment) {
            $('#reviewComment').addClass('is-invalid');
            $('#reviewCommentError').text('Please write a comment.');
            valid = false;
        } else {
            $('#reviewComment').removeClass('is-invalid');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    $('#reviewForm select, #reviewForm textarea').on('input change', function() {
        $(this).removeClass('is-invalid');
    });
});
</script>

<?php include 'includes/footer.php'; ?>
