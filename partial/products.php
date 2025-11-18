<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌌 Products Management - POS System</title>
    <link rel="stylesheet" href="galactic-theme.css">
    <style>
    <title>🌌 Products Management - POS System</title>
    <link rel="stylesheet" href="galactic-theme.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .controls {
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-box {
            width: 300px;
        }

        .products-table {
            border-radius: 15px;
            overflow: hidden;
        }

        .stock-low {
            color: #fd79a8;
            font-weight: bold;
            text-shadow: 0 0 10px #fd79a8;
        }

        .stock-good {
            color: #00b894;
            text-shadow: 0 0 10px #00b894;
        }

        .edit-btn {
            background: linear-gradient(135deg, var(--galaxy-blue), var(--galaxy-purple));
        }

        .delete-btn {
            background: linear-gradient(135deg, #fd79a8, #ff7675);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 14, 39, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(108, 92, 231, 0.5);
        }

        .modal-header h2 {
            color: var(--star-white);
            text-shadow: 0 0 20px var(--galaxy-purple);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 32px;
            cursor: pointer;
            color: var(--galaxy-cyan);
            transition: all 0.3s;
        }

        .close-btn:hover {
            color: var(--star-white);
            text-shadow: 0 0 20px var(--galaxy-cyan);
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--galaxy-cyan);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌌 Galactic Inventory</h1>
        <div class="nav-links">
            <a href="index.php">🚀 Cashier</a>
            <a href="products.php">📦 Products</a>
            <a href="sales.php">📊 Sales</a>
            <a href="analytics.php">📈 Analytics</a>
        </div>
    </div>

    <div class="container">
        <div class="controls">
            <input type="text" id="searchBox" class="search-box" placeholder="Search products...">
            <button class="add-btn" onclick="showAddModal()">+ Add Product</button>
        </div>

        <div class="products-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Barcode</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTable">
                    <!-- Products will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Product</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" id="productName" required>
                </div>
                <div class="form-group">
                    <label>Barcode (Optional)</label>
                    <input type="text" id="productBarcode" placeholder="Leave empty to auto-generate">
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <input type="text" id="productCategory" required>
                </div>
                <div class="form-group">
                    <label>Price ($) *</label>
                    <input type="number" id="productPrice" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" id="productStock" min="0" required>
                </div>
                <button type="submit" class="submit-btn">Save Product</button>
            </form>
        </div>
    </div>

    <script>
        let products = [];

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
            const tbody = document.getElementById('productsTable');
            tbody.innerHTML = '';

            productsToDisplay.forEach(product => {
                const stockClass = product.stock < 10 ? 'stock-low' : 'stock-good';
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${product.id}</td>
                    <td>${product.barcode}</td>
                    <td>${product.name}</td>
                    <td>${product.category}</td>
                    <td>$${parseFloat(product.price).toFixed(2)}</td>
                    <td class="${stockClass}">${product.stock}</td>
                    <td>
                        <button class="action-btn edit-btn" onclick="editProduct(${product.id})">Edit</button>
                        <button class="action-btn delete-btn" onclick="deleteProduct(${product.id})">Delete</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Search products
        document.getElementById('searchBox').addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            const filtered = products.filter(p => 
                p.name.toLowerCase().includes(query) || 
                p.barcode.includes(query) ||
                p.category.toLowerCase().includes(query)
            );
            displayProducts(filtered);
        });

        // Show add modal
        function showAddModal() {
            document.getElementById('modalTitle').textContent = 'Add Product';
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('productModal').style.display = 'block';
        }

        // Edit product
        function editProduct(id) {
            const product = products.find(p => p.id == id);
            if (product) {
                document.getElementById('modalTitle').textContent = 'Edit Product';
                document.getElementById('productId').value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productBarcode').value = product.barcode;
                document.getElementById('productCategory').value = product.category;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productStock').value = product.stock;
                document.getElementById('productModal').style.display = 'block';
            }
        }

        // Delete product
        async function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product?')) return;

            try {
                const response = await fetch(`api.php?action=delete_product&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    alert('Product deleted successfully!');
                    loadProducts();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting product');
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        // Submit form
        document.getElementById('productForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('productId').value;
            const barcode = document.getElementById('productBarcode').value.trim();
            
            const productData = {
                name: document.getElementById('productName').value.trim(),
                barcode: barcode || 'AUTO-' + Date.now(), // Auto-generate if empty
                category: document.getElementById('productCategory').value.trim(),
                price: parseFloat(document.getElementById('productPrice').value),
                stock: parseInt(document.getElementById('productStock').value)
            };

            // Validate data
            if (!productData.name) {
                alert('Product name is required');
                return;
            }
            if (!productData.category) {
                alert('Category is required');
                return;
            }
            if (isNaN(productData.price) || productData.price < 0) {
                alert('Please enter a valid price');
                return;
            }
            if (isNaN(productData.stock) || productData.stock < 0) {
                alert('Please enter a valid stock quantity');
                return;
            }

            const action = id ? 'update_product' : 'add_product';
            if (id) productData.id = parseInt(id);

            console.log('Sending product data:', productData);

            try {
                const response = await fetch(`api.php?action=${action}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(productData)
                });

                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Server error:', errorText);
                    alert('Server error: ' + response.status + '\n' + errorText);
                    return;
                }

                const result = await response.json();
                console.log('Server response:', result);
                
                if (result.success) {
                    alert(id ? 'Product updated successfully!' : 'Product added successfully!');
                    closeModal();
                    loadProducts();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error details:', error);
                alert('Error saving product: ' + error.message + '\n\nPlease check:\n1. XAMPP Apache is running\n2. Database exists\n3. Browser console for details');
            }
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Initialize
        loadProducts();
    </script>
</body>
</html>
