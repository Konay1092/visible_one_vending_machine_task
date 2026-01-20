<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Vending Machine</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus { outline: none; border-color: #4CAF50; box-shadow: 0 0 5px rgba(76, 175, 80, 0.3); }
        .form-buttons { display: flex; gap: 10px; justify-content: center; }
        button { padding: 12px 30px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #45a049; }
        .btn-secondary { background-color: #666; }
        .btn-secondary:hover { background-color: #555; }
        .message { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .error-text { color: #f44336; font-size: 12px; margin-top: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="/products/<?php echo $product['id']; ?>/edit" onsubmit="return validateProductForm()">
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required maxlength="100">
                <span class="error-text" id="name-error"></span>
            </div>

            <div class="form-group">
                <label for="price">Price (USD):</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                <span class="error-text" id="price-error"></span>
            </div>

            <div class="form-group">
                <label for="quantity_available">Quantity Available:</label>
                <input type="number" id="quantity_available" name="quantity_available" min="0" value="<?php echo htmlspecialchars($product['quantity_available']); ?>" required>
                <span class="error-text" id="quantity-error"></span>
            </div>

            <div class="form-buttons">
                <button type="submit">Update Product</button>
                <a href="/products" style="padding: 12px 30px; background-color: #666; color: white; text-decoration: none; border-radius: 4px; text-align: center; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#555'" onmouseout="this.style.backgroundColor='#666'">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        function validateProductForm() {
            const name = document.getElementById('name');
            const price = document.getElementById('price');
            const quantity = document.getElementById('quantity_available');
            let isValid = true;

            document.querySelectorAll('.error-text').forEach(el => el.textContent = '');

            if (name.value.trim() === '') {
                document.getElementById('name-error').textContent = 'Product name is required';
                isValid = false;
            } else if (name.value.length > 100) {
                document.getElementById('name-error').textContent = 'Product name must not exceed 100 characters';
                isValid = false;
            }

            if (price.value <= 0) {
                document.getElementById('price-error').textContent = 'Price must be positive';
                isValid = false;
            }

            if (quantity.value < 0) {
                document.getElementById('quantity-error').textContent = 'Quantity cannot be negative';
                isValid = false;
            }

            return isValid;
        }
    </script>
</body>
</html>
