<?php include 'includes/header.php'; ?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
    <div class="input-group" style="max-width: 300px;">
        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
        <input type="text" class="form-control border-start-0 ps-0 shadow-none" placeholder="Search menu...">
    </div>
    <button class="btn btn-danger rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="fa-solid fa-plus me-1"></i> Add New Item
    </button>
</div>

<div class="admin-table-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Item Details</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM products ORDER BY created_at DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td>
                                <img src="../images/<?php echo $row['image'] ?: 'default.jpg'; ?>" class="rounded object-fit-cover border shadow-sm" style="width: 60px; height: 60px;" alt="<?php echo $row['name']; ?>" onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=100&h=100&fit=crop'">
                            </td>
                            <td>
                                <div class="fw-bold fs-6"><?php echo htmlspecialchars($row['name']); ?></div>
                                <small class="text-muted d-inline-block text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($row['description']); ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['category']); ?></span></td>
                            <td class="fw-bold">₹<?php echo number_format($row['price'], 0); ?></td>
                            <td>
                                <div class="form-check form-switch m-0 d-flex justify-content-start">
                                    <input class="form-check-input" type="checkbox" role="switch" <?php echo $row['is_active'] ? 'checked' : ''; ?> disabled>
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="fa-solid fa-pen"></i></a>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>No menu items found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <div class="p-3 border-top d-flex justify-content-between align-items-center text-muted small">
        <span>Showing 1 to 2 of 2 entries</span>
        <ul class="pagination pagination-sm m-0">
            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
        </ul>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Add Menu Item</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold text-uppercase">Item Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Double Cheese Burger" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold text-uppercase">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="Burger">Burges</option>
                            <option value="Sides">Sides</option>
                            <option value="Drinks">Drinks</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold text-uppercase">Price (₹)</label>
                        <input type="number" name="price" class="form-control" placeholder="199" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold text-uppercase">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe the delicious ingredients..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold text-uppercase">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Save Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
