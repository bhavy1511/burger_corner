<?php include 'includes/header.php'; ?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
    <div class="d-flex gap-2">
        <select class="form-select shadow-sm" style="max-width: 150px; cursor: pointer;">
            <option selected>All Status</option>
            <option value="pending">Pending</option>
            <option value="preparing">Preparing</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <button class="btn btn-outline-secondary shadow-sm"><i class="fa-solid fa-filter"></i></button>
    </div>
    
    <div class="input-group" style="max-width: 300px;">
        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
        <input type="text" class="form-control border-start-0 ps-0 shadow-none" placeholder="Search orders # or name...">
    </div>
</div>

<div class="admin-table-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date & Time</th>
                    <th>Customer Info</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold text-danger">#ORD-001</td>
                    <td>
                        <div>Today</div>
                        <small class="text-muted">14:30 PM</small>
                    </td>
                    <td>
                        <div class="fw-semibold">John Doe</div>
                        <small class="text-muted">+91 9876543210</small>
                    </td>
                    <td>
                        <div>1x The Whopper</div>
                        <div>1x Crispy Chicken</div>
                    </td>
                    <td class="fw-bold">₹348</td>
                    <td>
                        <select class="form-select form-select-sm border-warning text-dark bg-warning-subtle fw-semibold rounded-pill px-3 shadow-none" style="width: 120px; cursor: pointer;">
                            <option value="pending">Pending</option>
                            <option value="preparing" selected>Preparing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light border shadow-sm"><i class="fa-solid fa-eye text-primary"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold text-danger">#ORD-002</td>
                    <td>
                        <div>Today</div>
                        <small class="text-muted">13:15 PM</small>
                    </td>
                    <td>
                        <div class="fw-semibold">Jane Smith</div>
                        <small class="text-muted">+91 9123456780</small>
                    </td>
                    <td>
                        <div>1x The Whopper</div>
                    </td>
                    <td class="fw-bold">₹199</td>
                    <td>
                        <select class="form-select form-select-sm border-success text-success bg-success-subtle fw-semibold rounded-pill px-3 shadow-none" style="width: 120px; cursor: pointer;">
                            <option value="pending">Pending</option>
                            <option value="preparing">Preparing</option>
                            <option value="completed" selected>Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light border shadow-sm"><i class="fa-solid fa-eye text-primary"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold text-danger">#ORD-003</td>
                    <td>
                        <div>Yesterday</div>
                        <small class="text-muted">19:45 PM</small>
                    </td>
                    <td>
                        <div class="fw-semibold">Mike Johnson</div>
                        <small class="text-muted">+91 9988776655</small>
                    </td>
                    <td>
                        <div>2x Crispy Chicken</div>
                        <div>1x The Whopper</div>
                    </td>
                    <td class="fw-bold">₹497</td>
                    <td>
                        <select class="form-select form-select-sm border-danger text-danger bg-danger-subtle fw-semibold rounded-pill px-3 shadow-none" style="width: 120px; cursor: pointer;">
                            <option value="pending" selected>Pending</option>
                            <option value="preparing">Preparing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light border shadow-sm"><i class="fa-solid fa-eye text-primary"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="p-3 border-top d-flex justify-content-between align-items-center text-muted small">
        <span>Showing 1 to 3 of 154 orders</span>
        <ul class="pagination pagination-sm m-0">
            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
            <li class="page-item"><a class="page-link text-danger" href="#">2</a></li>
            <li class="page-item"><a class="page-link text-danger" href="#">3</a></li>
            <li class="page-item"><a class="page-link text-danger" href="#">Next</a></li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
