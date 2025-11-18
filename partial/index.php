<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌌 POS System - Cashier</title>
    <link rel="stylesheet" href="galactic-theme.css">
    <style>
    <title>🌌 POS System - Cashier</title>
    <link rel="stylesheet" href="galactic-theme.css">
    <style>
        /* Page-specific styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            display: flex;
            gap: 20px;
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .products-section {
            flex: 2;
        }

        .search-box {
            width: 100%;
            margin-bottom: 20px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            max-height: 600px;
            overflow-y: auto;
        }

        .product-stock {
            font-size: 12px;
            color: var(--galaxy-cyan);
            margin-top: 5px;
        }

        .cart-section {
            flex: 1;
            max-height: 800px;
            display: flex;
            flex-direction: column;
        }

        .cart-section h2 {
            margin-bottom: 20px;
            color: var(--star-white);
            text-shadow: 0 0 20px var(--galaxy-purple);
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: bold;
            margin-bottom: 4px;
            color: var(--star-white);
        }

        .cart-item-price {
            color: var(--galaxy-cyan);
            font-size: 14px;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 16px;
            padding: 0;
        }

        .remove-btn {
            background: linear-gradient(135deg, #fd79a8, #ff7675);
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
        }

        .cart-summary {
            border-top: 2px solid rgba(108, 92, 231, 0.5);
            padding-top: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 16px;
            color: var(--galaxy-light);
        }

        .total-row {
            font-size: 24px;
            font-weight: bold;
            color: var(--galaxy-cyan);
            text-shadow: 0 0 15px var(--galaxy-cyan);
            margin-top: 10px;
        }

        .customer-input {
            margin-bottom: 15px;
        }

        .payment-methods {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .payment-btn.active {
            background: linear-gradient(135deg, var(--galaxy-cyan), var(--galaxy-purple));
            box-shadow: 0 0 25px var(--galaxy-cyan);
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            background: linear-gradient(135deg, #00b894, #00cec9);
        }

        .checkout-btn:hover {
            box-shadow: 0 0 30px #00cec9;
        }

        .checkout-btn:disabled {
            background: linear-gradient(135deg, #636e72, #2d3436);
            cursor: not-allowed;
            opacity: 0.5;
        }

        .clear-cart-btn {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, #fd79a8, #ff7675);
            font-size: 14px;
            margin-top: 10px;
        }

        .empty-cart {
            text-align: center;
            color: rgba(223, 230, 233, 0.5);
            padding: 40px 20px;
        }

        /* Receipt Modal Styles */
        .receipt-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            overflow-y: auto;
        }

        .receipt-content {
            background: white;
            max-width: 400px;
            margin: 30px auto;
            padding: 0;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .receipt-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }

        .receipt-header h2 {
            margin: 0;
            font-size: 24px;
        }

        .receipt-body {
            padding: 30px;
            font-family: 'Courier New', monospace;
        }

        .receipt-info {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #ddd;
        }

        .receipt-info h3 {
            margin: 0 0 10px 0;
            font-size: 20px;
        }

        .receipt-date {
            color: #7f8c8d;
            font-size: 12px;
        }

        .receipt-items {
            margin: 20px 0;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .receipt-item-name {
            flex: 1;
        }

        .receipt-item-qty {
            margin: 0 10px;
            color: #7f8c8d;
        }

        .receipt-item-price {
            font-weight: bold;
            min-width: 70px;
            text-align: right;
        }

        .receipt-totals {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #2c3e50;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 14px;
        }

        .receipt-total {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #ddd;
            color: #7f8c8d;
            font-size: 12px;
        }

        .receipt-buttons {
            padding: 20px;
            display: flex;
            gap: 10px;
        }

        .print-btn, .close-receipt-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .print-btn {
            background: #3498db;
            color: white;
        }

        .print-btn:hover {
            background: #2980b9;
        }

        .close-receipt-btn {
            background: #27ae60;
            color: white;
        }

        .close-receipt-btn:hover {
            background: #229954;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            .receipt-content, .receipt-content * {
                visibility: visible;
            }
            .receipt-content {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .receipt-buttons {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌌 Galactic POS System</h1>
        <div class="nav-links">
            <a href="index.php">🚀 Cashier</a>
            <a href="products.php">📦 Products</a>
            <a href="sales.php">📊 Sales</a>
            <a href="analytics.php">📈 Analytics</a>
        </div>
    </div>

    <div class="container">
        <div class="products-section">
            <input type="text" id="searchBox" class="search-box" placeholder="Search products by name or barcode...">
            <div class="products-grid" id="productsGrid">
                <!-- Products will be loaded here -->
            </div>
        </div>

        <div class="cart-section">
            <h2>Shopping Cart</h2>
            <div class="cart-items" id="cartItems">
                <div class="empty-cart">Cart is empty</div>
            </div>
            <div class="cart-summary">
                <input type="text" id="customerName" class="customer-input" placeholder="Customer Name (Optional)">
                
                <div class="payment-methods">
                    <button class="payment-btn active" data-method="cash">Cash</button>
                    <button class="payment-btn" data-method="card">Card</button>
                </div>

                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="summary-row total-row">
                    <span>Total:</span>
                    <span id="total">$0.00</span>
                </div>
                
                <button class="checkout-btn" id="checkoutBtn" disabled>Checkout</button>
                <button class="clear-cart-btn" id="clearCartBtn">Clear Cart</button>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receiptModal" class="receipt-modal">
        <div class="receipt-content">
            <div class="receipt-header">
                <h2>🧾 Receipt</h2>
            </div>
            <div class="receipt-body">
                <div class="receipt-info">
                    <h3>POS System</h3>
                    <div class="receipt-date" id="receiptDate"></div>
                    <div style="margin-top: 10px;">
                        <strong>Sale ID:</strong> <span id="receiptSaleId"></span>
                    </div>
                    <div id="receiptCustomer"></div>
                </div>

                <div class="receipt-items" id="receiptItems">
                    <!-- Items will be inserted here -->
                </div>

                <div class="receipt-totals">
                    <div class="receipt-row">
                        <span>Payment Method:</span>
                        <span id="receiptPayment"></span>
                    </div>
                    <div class="receipt-total">
                        <span>TOTAL:</span>
                        <span id="receiptTotal"></span>
                    </div>
                </div>

                <div class="receipt-footer">
                    <p>Thank you for your purchase!</p>
                    <p>Please come again</p>
                </div>
            </div>
            <div class="receipt-buttons">
                <button class="print-btn" onclick="printReceipt()">🖨️ Print</button>
                <button class="close-receipt-btn" onclick="closeReceipt()">Close</button>
            </div>
        </div>
    </div>

    <script>
        let products = [];
        let cart = [];
        let paymentMethod = 'cash';

        // Load products
        async function loadProducts() {
            try {
                const response = await fetch('api.php?action=get_products');
                const data = await response.json();
                if (data.success) {
                    products = data.data;
                    displayProducts(products);
                }
            } catch (error) {
                console.error('Error loading products:', error);
            }
        }

        // Display products
        function displayProducts(productsToDisplay) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';
            
            productsToDisplay.forEach(product => {
                const card = document.createElement('div');
                card.className = 'product-card';
                card.innerHTML = `
                    <div class="product-name">${product.name}</div>
                    <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                    <div class="product-stock">Stock: ${product.stock}</div>
                `;
                card.onclick = () => addToCart(product);
                grid.appendChild(card);
            });
        }

        // Search products
        document.getElementById('searchBox').addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            const filtered = products.filter(p => 
                p.name.toLowerCase().includes(query) || 
                p.barcode.includes(query)
            );
            displayProducts(filtered);
        });

        // Add to cart
        function addToCart(product) {
            if (product.stock <= 0) {
                alert('Product out of stock!');
                return;
            }

            const existingItem = cart.find(item => item.id === product.id);
            if (existingItem) {
                if (existingItem.quantity < product.stock) {
                    existingItem.quantity++;
                } else {
                    alert('Not enough stock!');
                    return;
                }
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.price),
                    quantity: 1,
                    stock: product.stock
                });
            }
            updateCart();
        }

        // Update cart display
        function updateCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<div class="empty-cart">Cart is empty</div>';
                document.getElementById('checkoutBtn').disabled = true;
            } else {
                cartItemsDiv.innerHTML = '';
                cart.forEach(item => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'cart-item';
                    itemDiv.innerHTML = `
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">$${item.price.toFixed(2)} x ${item.quantity} = $${(item.price * item.quantity).toFixed(2)}</div>
                        </div>
                        <div class="cart-item-controls">
                            <button class="qty-btn" onclick="changeQuantity(${item.id}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button class="qty-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                            <button class="remove-btn" onclick="removeFromCart(${item.id})">Remove</button>
                        </div>
                    `;
                    cartItemsDiv.appendChild(itemDiv);
                });
                document.getElementById('checkoutBtn').disabled = false;
            }

            updateTotals();
        }

        // Change quantity
        function changeQuantity(productId, change) {
            const item = cart.find(i => i.id === productId);
            if (item) {
                const newQty = item.quantity + change;
                if (newQty <= 0) {
                    removeFromCart(productId);
                } else if (newQty <= item.stock) {
                    item.quantity = newQty;
                    updateCart();
                } else {
                    alert('Not enough stock!');
                }
            }
        }

        // Remove from cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        // Update totals
        function updateTotals() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('total').textContent = '$' + subtotal.toFixed(2);
        }

        // Payment method selection
        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                paymentMethod = btn.dataset.method;
            });
        });

        // Clear cart
        document.getElementById('clearCartBtn').addEventListener('click', () => {
            if (confirm('Clear all items from cart?')) {
                cart = [];
                updateCart();
            }
        });

        // Checkout
        document.getElementById('checkoutBtn').addEventListener('click', async () => {
            if (cart.length === 0) return;

            const customerName = document.getElementById('customerName').value;
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            const saleData = {
                items: cart,
                total: total,
                payment_method: paymentMethod,
                customer_name: customerName
            };

            try {
                const response = await fetch('api.php?action=create_sale', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(saleData)
                });

                const result = await response.json();
                if (result.success) {
                    // Show receipt instead of alert
                    showReceipt(result.data.sale_id, cart, total, paymentMethod, customerName);
                    
                    // Clear cart
                    cart = [];
                    document.getElementById('customerName').value = '';
                    updateCart();
                    loadProducts(); // Reload to update stock
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error processing sale');
            }
        });

        // Show receipt
        function showReceipt(saleId, items, total, payment, customer) {
            // Set receipt date
            const now = new Date();
            const dateStr = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();
            document.getElementById('receiptDate').textContent = dateStr;
            
            // Set sale ID
            document.getElementById('receiptSaleId').textContent = '#' + saleId;
            
            // Set customer
            const customerDiv = document.getElementById('receiptCustomer');
            if (customer) {
                customerDiv.innerHTML = '<div style="margin-top: 5px;"><strong>Customer:</strong> ' + customer + '</div>';
            } else {
                customerDiv.innerHTML = '';
            }
            
            // Set items
            const itemsDiv = document.getElementById('receiptItems');
            itemsDiv.innerHTML = '';
            items.forEach(item => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'receipt-item';
                itemDiv.innerHTML = `
                    <span class="receipt-item-name">${item.name}</span>
                    <span class="receipt-item-qty">x${item.quantity}</span>
                    <span class="receipt-item-price">$${(item.price * item.quantity).toFixed(2)}</span>
                `;
                itemsDiv.appendChild(itemDiv);
            });
            
            // Set payment method
            document.getElementById('receiptPayment').textContent = payment.toUpperCase();
            
            // Set total
            document.getElementById('receiptTotal').textContent = '$' + total.toFixed(2);
            
            // Show modal
            document.getElementById('receiptModal').style.display = 'block';
        }

        // Print receipt
        function printReceipt() {
            window.print();
        }

        // Close receipt
        function closeReceipt() {
            document.getElementById('receiptModal').style.display = 'none';
        }

        // Initialize
        loadProducts();
    </script>
</body>
</html>
