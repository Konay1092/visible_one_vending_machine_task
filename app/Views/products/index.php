<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Vending Machine</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .auth-menu { display: flex; gap: 10px; }
        .btn { padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; transition: background-color 0.3s; font-size: 14px; }
        .btn:hover { background-color: #45a049; }
        .btn-secondary { background-color: #2196F3; }
        .btn-secondary:hover { background-color: #0b7dda; }
        .btn-danger { background-color: #f44336; }
        .btn-danger:hover { background-color: #da190b; }
        .message { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .products-table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .products-table th { background-color: #333; color: white; padding: 15px; text-align: left; font-weight: bold; }
        .products-table td { padding: 15px; border-bottom: 1px solid #ddd; }
        .products-table tr:hover { background-color: #f9f9f9; }
        .product-actions { display: flex; gap: 5px; }
        .product-actions a, .product-actions form { display: inline; }
        .sort-controls { margin-bottom: 20px; display: flex; gap: 10px; background: white; padding: 15px; border-radius: 8px; }
        .sort-controls select { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .pagination { text-align: center; margin-top: 30px; }
        .pagination a, .pagination span { padding: 8px 12px; margin: 0 5px; border-radius: 4px; background: white; text-decoration: none; color: #333; }
        .pagination a:hover { background-color: #4CAF50; color: white; }
        .pagination .active { background-color: #4CAF50; color: white; }
        .no-products { text-align: center; padding: 40px; background: white; border-radius: 8px; }
        .purchase-form { display: flex; gap: 10px; align-items: center; }
        .purchase-form input { width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍹 Vending Machine</h1>
            <div class="auth-menu">
                <?php if (\App\Core\Auth::isAuthenticated()): ?>
                    <span style="color: #333; font-weight: bold;">Welcome, <?php echo htmlspecialchars(\App\Core\Auth::user()['name']); ?></span>
                    <?php if (\App\Core\Auth::isAdmin()): ?>
                        <a href="/products/create" class="btn">Add Product</a>
                    <?php endif; ?>
                    <a href="/logout" class="btn btn-danger">Logout</a>
                <?php else: ?>
                    <a href="/login" class="btn">Login</a>
                    <a href="/register" class="btn btn-secondary">Register</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="sort-controls">
            <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort">
                    <option value="id" <?php echo ($_GET['sort'] ?? 'id') === 'id' ? 'selected' : ''; ?>>ID</option>
                    <option value="name" <?php echo ($_GET['sort'] ?? 'id') === 'name' ? 'selected' : ''; ?>>Name</option>
                    <option value="price" <?php echo ($_GET['sort'] ?? 'id') === 'price' ? 'selected' : ''; ?>>Price</option>
                    <option value="quantity_available" <?php echo ($_GET['sort'] ?? 'id') === 'quantity_available' ? 'selected' : ''; ?>>Quantity</option>
                </select>

                <select name="order" id="order">
                    <option value="ASC" <?php echo ($_GET['order'] ?? 'ASC') === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                    <option value="DESC" <?php echo ($_GET['order'] ?? 'ASC') === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                </select>

                <button type="submit" class="btn">Apply</button>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="no-products">
                <p>No products available</p>
            </div>
        <?php else: ?>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['quantity_available']); ?></td>
                            <td>
                                <div class="product-actions">
                                    <a href="/products/<?php echo $product['id']; ?>" class="btn btn-secondary">View</a>
                                    <?php if (\App\Core\Auth::isAuthenticated() && !$isAdmin): ?>
                                        <?php if ($product['quantity_available'] > 0): ?>
                                            <form method="POST" action="/products/<?php echo $product['id']; ?>/purchase" class="purchase-form">
                                                <input type="number" name="quantity" min="1" max="<?php echo $product['quantity_available']; ?>" value="1" required>
                                                <button type="submit" class="btn">Buy</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #f44336;">Out of Stock</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <?php if ($isAdmin): ?>
                                        <a href="/products/<?php echo $product['id']; ?>/edit" class="btn btn-secondary">Edit</a>
                                        <form method="POST" action="/products/<?php echo $product['id']; ?>/delete" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=1&sort=<?php echo $_GET['sort'] ?? 'id'; ?>&order=<?php echo $_GET['order'] ?? 'ASC'; ?>">First</a>
                        <a href="?page=<?php echo $page - 1; ?>&sort=<?php echo $_GET['sort'] ?? 'id'; ?>&order=<?php echo $_GET['order'] ?? 'ASC'; ?>">Previous</a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>&sort=<?php echo $_GET['sort'] ?? 'id'; ?>&order=<?php echo $_GET['order'] ?? 'ASC'; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&sort=<?php echo $_GET['sort'] ?? 'id'; ?>&order=<?php echo $_GET['order'] ?? 'ASC'; ?>">Next</a>
                        <a href="?page=<?php echo $totalPages; ?>&sort=<?php echo $_GET['sort'] ?? 'id'; ?>&order=<?php echo $_GET['order'] ?? 'ASC'; ?>">Last</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
