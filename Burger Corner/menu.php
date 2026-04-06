<?php include 'includes/header.php'; ?>

<div class="container mt-4 mb-5">

    <div class="text-center mb-5 animate-fade-in">
        <h6 class="text-danger fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Discover Our Taste</h6>
        <h2 class="display-5 fw-bold mb-4">Our Premium Menu</h2>
        
        <div class="row justify-content-center mb-4">
            <div class="col-md-8 col-lg-6">
                <!-- Search Bar -->
                <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border border-1 border-light bg-white mb-4">
                    <span class="input-group-text bg-white border-0 text-muted ps-4 pe-2"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="searchInput" class="form-control border-0 shadow-none px-2 bg-white" placeholder="Search for your favorite burger...">
                </div>

                <!-- Category Filters -->
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-2" id="filterOptions">
                    <button class="btn btn-outline-danger rounded-pill px-4 active" data-filter="all">All</button>
                    <button class="btn btn-outline-danger rounded-pill px-4" data-filter="Burger">Burgers</button>
                    <button class="btn btn-outline-danger rounded-pill px-4" data-filter="Drink">Drinks</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 justify-content-center" id="menuItems">

        <?php
        // Updated SQL to calculate average rating
        $sql = "SELECT p.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
                FROM products p 
                LEFT JOIN reviews r ON p.id = r.product_id 
                WHERE p.is_active = 1 
                GROUP BY p.id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $delay = 0.1;
            while($row = $result->fetch_assoc()) {
                $avg_rating = round($row['avg_rating'] ?? 0, 1);
                ?>
                <div class="col-md-6 col-lg-4 item" data-name="<?php echo strtolower($row['name']); ?>" data-category="<?php echo $row['category']; ?>">
                    <div class="card h-100 border-0 shadow-sm animate-fade-in" style="animation-delay: <?php echo $delay; ?>s;">
                        <div class="position-relative overflow-hidden">
                            <img src="images/<?php echo $row['image'] ?: 'default.jpg'; ?>" class="card-img-top w-100" style="height: 260px; object-fit: cover; transition: transform 0.5s ease;" alt="<?php echo $row['name']; ?>" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <?php if ($row['category'] == 'Burger'): ?>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-3 p-2 rounded-pill shadow-sm px-3 small"><i class="fa-solid fa-fire me-1"></i> Bestseller</span>
                            <?php endif; ?>
                        </div>

                        <div class="card-body p-4 d-flex flex-column text-center">
                            <div class="mb-2">
                                <?php 
                                for($i = 1; $i <= 5; $i++) {
                                    if($i <= $avg_rating) echo '<i class="fa-solid fa-star text-warning"></i>';
                                    else if($i - 0.5 <= $avg_rating) echo '<i class="fa-solid fa-star-half-stroke text-warning"></i>';
                                    else echo '<i class="fa-regular fa-star text-muted"></i>';
                                }
                                ?>
                                <span class="small text-muted ms-1">(<?php echo $row['review_count']; ?>)</span>
                            </div>

                            <h4 class="fw-bold mb-1"><?php echo $row['name']; ?></h4>
                            <p class="text-danger fw-bold fs-4 mb-3">₹<?php echo number_format($row['price'], 0); ?></p>
                            <p class="text-muted small mb-4 flex-grow-1"><?php echo $row['description']; ?></p>

                            <div class="d-grid gap-2 mt-auto">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <button class="btn btn-danger py-2 w-100 rounded-pill shadow-sm" onclick="addToCart('<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">
                                        <i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart
                                    </button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-danger py-2 w-100 rounded-pill shadow-sm">
                                        <i class="fa-solid fa-lock me-2"></i> Login to Order
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                $delay += 0.1;
            }
        } else {
            echo "<div class='col-12 text-center py-5'><p class='text-muted'>No products found in our kitchen yet.</p></div>";
        }
        ?>

    </div>

</div>

<script src="js/cart.js"></script>
<script>
    // Live Search & Category Filtering
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('#filterOptions button');
    const items = document.querySelectorAll('.item');

    function filterItems() {
        const searchText = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector('#filterOptions button.active').getAttribute('data-filter');

        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const category = item.getAttribute('data-category');
            
            const matchesSearch = name.includes(searchText);
            const matchesFilter = activeFilter === 'all' || category === activeFilter;

            if (matchesSearch && matchesFilter) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterItems);

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterItems();
        });
    });
</script>

<?php include 'includes/footer.php'; ?>