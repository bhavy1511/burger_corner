<?php include 'includes/header.php'; ?>

<div class="row g-4 mb-4">
    <!-- Metric 1 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon bg-danger-subtle text-danger">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="metric-info">
                <h3>154</h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>
    
    <!-- Metric 2 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon bg-success-subtle text-success">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
            <div class="metric-info">
                <h3>42.5k</h3>
                <p>Revenue</p>
            </div>
        </div>
    </div>
    
    <!-- Metric 3 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon bg-warning-subtle text-warning">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div class="metric-info">
                <h3>24</h3>
                <p>Menu Items</p>
            </div>
        </div>
    </div>
    
    <!-- Metric 4 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon bg-info-subtle text-info">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="metric-info">
                <h3>89</h3>
                <p>Active Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-table-container">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0 fw-bold">Recent Orders</h5>
                <a href="manage_orders.php" class="btn btn-sm btn-outline-danger rounded-pill">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORD-001</td>
                            <td>
                                <div class="fw-semibold">John Doe</div>
                                <small class="text-muted">+91 9876543210</small>
                            </td>
                            <td class="fw-bold">₹348</td>
                            <td><span class="badge bg-warning text-dark rounded-pill">Preparing</span></td>
                        </tr>
                        <tr>
                            <td>#ORD-002</td>
                            <td>
                                <div class="fw-semibold">Jane Smith</div>
                                <small class="text-muted">+91 9123456780</small>
                            </td>
                            <td class="fw-bold">₹199</td>
                            <td><span class="badge bg-success rounded-pill">Completed</span></td>
                        </tr>
                        <tr>
                            <td>#ORD-003</td>
                            <td>
                                <div class="fw-semibold">Mike Johnson</div>
                                <small class="text-muted">+91 9988776655</small>
                            </td>
                            <td class="fw-bold">₹497</td>
                            <td><span class="badge bg-danger rounded-pill"><i class="fa-solid fa-clock me-1"></i> Pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-md h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold">Popular Items</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 border-0 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <img src="../images/whopper.jpg" class="rounded object-fit-cover shadow-sm" style="width: 40px; height: 40px;" alt="Whopper" onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=50&h=50&fit=crop'">
                            <div>
                                <h6 class="mb-0 fw-bold">The Whopper</h6>
                                <small class="text-muted">84 Orders</small>
                            </div>
                        </div>
                        <span class="text-success fw-bold"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 border-0">
                        <div class="d-flex align-items-center gap-3">
                            <img src="../images/chicken.jpg" class="rounded object-fit-cover shadow-sm" style="width: 40px; height: 40px;" alt="Chicken" onerror="this.src='https://images.unsplash.com/photo-1615719413546-198b25453f85?w=50&h=50&fit=crop'">
                            <div>
                                <h6 class="mb-0 fw-bold">Crispy Chicken</h6>
                                <small class="text-muted">42 Orders</small>
                            </div>
                        </div>
                        <span class="text-secondary fw-bold"><i class="fa-solid fa-minus"></i></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
