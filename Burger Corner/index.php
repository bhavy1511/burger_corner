<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section py-5 mb-5 container" style="background: linear-gradient(135deg, rgba(226, 55, 68, 0.05) 0%, rgba(242, 169, 0, 0.05) 100%); border-radius: 24px; margin-top: 20px;">
    <div class="row align-items-center min-vh-50 px-4">
        <div class="col-lg-6 mb-5 mb-lg-0 animate-fade-in">
            <span class="badge bg-danger rounded-pill px-3 py-2 mb-3 shadow-sm"><i class="fa-solid fa-fire me-1"></i> Hot & Fresh</span>
            <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -1px;">Savor the Flavor at <span class="text-danger">Burger Corner</span></h1>
            <p class="lead text-muted mb-4 fs-5">Premium ingredients, unforgettable taste. Experience the finest burgers in town, crafted to perfection just for you.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="menu.php" class="btn btn-danger btn-lg px-4 py-3 shadow-none"><i class="fa-solid fa-utensils me-2"></i> Explore Menu</a>
                <a href="order.php" class="btn btn-outline-danger btn-lg px-4 py-3"><i class="fa-solid fa-bolt me-2"></i> Order Now</a>
            </div>
        </div>
        <div class="col-lg-6 text-center position-relative animate-fade-in" style="animation-delay: 0.2s;">
            <div class="position-relative d-inline-block">
                <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-danger rounded-circle opacity-10 blur-xl" style="filter: blur(40px); z-index: -1;"></div>
                <img src="images/burger1.jpg" class="img-fluid rounded-4 shadow-lg object-fit-cover border border-4 border-white" style="max-height: 400px; transform: rotate(2deg); transition: transform 0.3s ease;" onmouseover="this.style.transform='rotate(0deg) scale(1.02)'" onmouseout="this.style.transform='rotate(2deg) scale(1)'" alt="Delicious Burger" onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
            </div>
        </div>
    </div>
</section>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <h6 class="text-danger fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Special Deals</h6>
            <h2 class="fw-bold mb-0">Exclusive Offers</h2>
        </div>
        <a href="menu.php" class="text-danger text-decoration-none fw-semibold">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </div>

    <!-- Reviews Section -->
    <div class="row g-4 mt-4">
        <div class="col-12 text-center mb-4">
            <h6 class="text-secondary fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Customer Voice</h6>
            <h2 class="fw-bold mb-4">What Our Tasty Family Says</h2>
        </div>
        
        <?php
        $review_sql = "SELECT r.*, u.first_name, u.last_name, p.name as product_name 
                       FROM reviews r 
                       JOIN users u ON r.user_id = u.id 
                       JOIN products p ON r.product_id = p.id 
                       ORDER BY r.created_at DESC LIMIT 3";
        $review_res = $conn->query($review_sql);

        if ($review_res->num_rows > 0) {
            while($rev = $review_res->fetch_assoc()) {
                ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4 rounded-4 animate-fade-in">
                        <div class="mb-3 text-warning">
                            <?php 
                            for($i = 1; $i <= 5; $i++) {
                                echo '<i class="' . ($i <= $rev['rating'] ? 'fa-solid fa-star' : 'fa-regular fa-star') . '"></i>';
                            }
                            ?>
                        </div>
                        <p class="text-muted small mb-4 italic">"<?php echo htmlspecialchars($rev['comment']); ?>"</p>
                        <div class="d-flex align-items-center mt-auto mt-4">
                            <div class="bg-danger bg-opacity-10 p-2 rounded-circle me-3">
                                <i class="fa-solid fa-user text-danger"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($rev['first_name'] . ' ' . $rev['last_name']); ?></h6>
                                <small class="text-muted">Ordered: <?php echo htmlspecialchars($rev['product_name']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12 text-center text-muted py-5">Be the first to review us! Order now.</div>';
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>