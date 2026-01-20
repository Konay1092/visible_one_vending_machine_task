<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Vending Machine</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .back-link { margin-bottom: 20px; }
        .back-link a { color: #4CAF50; text-decoration: none; font-weight: bold; }
        .back-link a:hover { text-decoration: underline; }
        .product-details { margin-bottom: 30px; }
        .detail-row { display: flex; margin-bottom: 15px; }
        .detail-label { font-weight: bold; width: 150px; color: #555; }
        .detail-value { color: #333; }
        .product-name { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 20px; }
        .price-tag { font-size: 28px; color: #4CAF50; font-weight: bold; margin: 20px 0; }
        .availability { padding: 10px; margin: 20px 0; border-radius: 4px; }
        .in-stock { background-color: #d4edda; color: #155724; }
        .out-of-stock { background-color: #f8d7da; color: #721c24; }
        .purchase-section { background-color: #f9f9f9; padding: 20px; border-radius: 4px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 12px 30px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #45a049; }
        button:disabled { background-color: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="/products">← Back to Products</a>
        </div>

        <div class="product-details">
            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
            
            <div class="price-tag">$<?php echo number_format($product['price'], 2); ?></div>

            <div class="detail-row">
                <div class="detail-label">Product ID:</div>
                <div class="detail-value"><?php echo htmlspecialchars($product['id']); ?></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Quantity Available:</div>
                <div class="detail-value"><?php echo htmlspecialchars($product['quantity_available']); ?> units</div>
            </div>

            <?php if ($product['quantity_available'] > 0): ?>
                <div class="availability in-stock">
                    ✓ In Stock
                </div>

                <?php if (\App\Core\Auth::isAuthenticated() && !\App\Core\Auth::isAdmin()): ?>
                    <div class="purchase-section">
                        <h3>Purchase This Product</h3>
                        <form method="POST" action="/products/<?php echo $product['id']; ?>/purchase">
                            <div class="form-group">
                                <label for="quantity">Quantity to Purchase:</label>
                                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['quantity_available']; ?>" value="1" required>
                            </div>
                            <button type="submit">Buy Now</button>
                        </form>
                    </div>
                <?php elseif (!\App\Core\Auth::isAuthenticated()): ?>
                    <div class="purchase-section">
                        <p><a href="/login" style="color: #4CAF50; text-decoration: none; font-weight: bold;">Login</a> to purchase this product.</p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="availability out-of-stock">
                    ✗ Out of Stock
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
