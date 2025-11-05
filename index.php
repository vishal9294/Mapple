<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maple Leaf Burrito - Order Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
        .slide-in { animation: slideIn 0.3s ease-out; }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .pulse-anim { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 via-yellow-50 to-red-50 min-h-screen">
    <!-- Header -->
    <header class="bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🌯</div>
                    <div>
                        <h1 class="text-2xl font-bold">Maple Leaf Burrito</h1>
                        <p class="text-sm text-orange-100">Indian & Mexican Fusion</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-sm text-right hidden md:block">
                        <p class="font-semibold">📞 +91 7696367810</p>
                        <p class="text-orange-100">Free Delivery</p>
                    </div>
                    <button onclick="toggleCart()" class="relative bg-white text-orange-600 p-3 rounded-full hover:bg-orange-50 transition shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold hidden">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-[76px] z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex space-x-8">
                <button onclick="showTab('menu')" id="menuTab" class="tab-btn py-4 px-6 font-semibold border-b-4 border-orange-600 text-orange-600">
                    🍽️ Menu
                </button>
                <button onclick="showTab('track')" id="trackTab" class="tab-btn py-4 px-6 font-semibold text-gray-600 hover:text-orange-600">
                    📍 Track Order
                </button>
                <button onclick="showTab('history')" id="historyTab" class="tab-btn py-4 px-6 font-semibold text-gray-600 hover:text-orange-600">
                    📜 Order History
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <!-- Menu Tab -->
        <div id="menuContent" class="tab-content">
            <div id="menuItems">
                <div class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>
                    <p class="mt-4 text-gray-600">Loading delicious menu...</p>
                </div>
            </div>
        </div>

        <!-- Track Order Tab -->
        <div id="trackContent" class="tab-content hidden">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl p-8 mb-4">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Track Your Order</h2>
                    <div class="flex gap-2">
                        <input type="number" id="trackOrderId" placeholder="Enter Order ID" class="flex-1 p-3 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none">
                        <button onclick="trackOrder()" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-3 rounded-lg font-semibold hover:from-orange-600 hover:to-red-600 transition">
                            Track
                        </button>
                    </div>
                </div>
                <div id="orderStatus"></div>
            </div>
        </div>

        <!-- Order History Tab -->
        <div id="historyContent" class="tab-content hidden">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl p-8 mb-4">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Order History</h2>
                    <div class="flex gap-2">
                        <input type="tel" id="historyPhone" placeholder="Enter Phone Number" class="flex-1 p-3 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none">
                        <button onclick="loadOrderHistory()" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-3 rounded-lg font-semibold hover:from-orange-600 hover:to-red-600 transition">
                            Load
                        </button>
                    </div>
                </div>
                <div id="orderHistoryList"></div>
            </div>
        </div>
    </main>

    <!-- Cart Sidebar -->
    <div id="cartSidebar" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="slide-in absolute right-0 top-0 bg-white w-full max-w-md h-full overflow-y-auto shadow-2xl">
            <div class="sticky top-0 bg-gradient-to-r from-orange-600 to-red-600 text-white p-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold">Your Cart</h2>
                    <button onclick="toggleCart()" class="hover:bg-white hover:bg-opacity-20 p-2 rounded-full transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div id="cartItems"></div>
                <div id="cartCheckout" class="hidden">
                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between text-xl font-bold mb-6">
                            <span>Total</span>
                            <span id="cartTotal" class="text-orange-600">₹0</span>
                        </div>
                        <div class="space-y-4">
                            <input type="text" id="customerName" placeholder="Your Name" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none">
                            <input type="tel" id="customerPhone" placeholder="Phone Number" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none">
                            <textarea id="customerAddress" placeholder="Delivery Address" rows="3" class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none"></textarea>
                        </div>
                        <button onclick="placeOrder()" class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-4 rounded-lg font-bold text-lg hover:from-orange-600 hover:to-red-600 transition shadow-lg mt-4">
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let menuItems = [];
        let currentOrderId = null;

        // Load menu on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadMenu();
        });

        // Load menu from API
        async function loadMenu() {
            try {
                const response = await fetch('get_menu.php');
                
                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success && data.data.length > 0) {
                    menuItems = data.data;
                    displayMenu();
                } else {
                    showError('No menu items found. Please check database.');
                }
            } catch (error) {
                console.error('Error loading menu:', error);
                showError(`Cannot load menu: ${error.message}<br><br>
                    <strong>Troubleshooting:</strong><br>
                    • Check if get_menu.php exists<br>
                    • Verify database connection in config.php<br>
                    • Ensure XAMPP Apache & MySQL are running<br>
                    • Test: <a href="get_menu.php" class="underline text-blue-600" target="_blank">Open get_menu.php</a>`);
            }
        }

        function showError(message) {
            document.getElementById('menuItems').innerHTML = `
                <div class="bg-red-100 border-2 border-red-400 text-red-700 px-6 py-6 rounded-lg max-w-2xl mx-auto">
                    <p class="font-bold text-xl mb-3">⚠️ Error Loading Menu</p>
                    <p class="mb-4">${message}</p>
                    <button onclick="loadMenu()" class="bg-red-500 text-white px-6 py-2 rounded hover:bg-red-600 font-semibold">
                        🔄 Retry
                    </button>
                </div>
            `;
        }

        // Display menu items grouped by category
        function displayMenu() {
            const container = document.getElementById('menuItems');
            const categories = {};
            
            menuItems.forEach(item => {
                if (!categories[item.category]) {
                    categories[item.category] = [];
                }
                categories[item.category].push(item);
            });
            
            let html = '';
            for (const [category, items] of Object.entries(categories)) {
                const icon = getCategoryIcon(category);
                html += `
                    <div class="mb-12">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b-4 border-orange-500 pb-2 inline-block">
                            ${icon} ${category}
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                            ${items.map(item => `
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                                    <div class="h-48 overflow-hidden bg-gray-200">
                                        <img src="${item.image}" 
                                             alt="${item.name}" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='https://via.placeholder.com/400x300?text=Food+Image'">
                                    </div>
                                    <div class="p-5">
                                        <h3 class="font-bold text-lg text-gray-800 mb-2">${item.name}</h3>
                                        <div class="flex justify-between items-center">
                                            <span class="text-2xl font-bold text-orange-600">₹${item.price}</span>
                                            <button onclick="addToCart(${item.id})" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-2 rounded-full font-semibold hover:from-orange-600 hover:to-red-600 transition shadow-md">
                                                Add +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }
            
            container.innerHTML = html;
        }

        function getCategoryIcon(category) {
            const icons = {
                'Main Course': '🍛',
                'South Ka Swaad': '🥘',
                'Momo': '🥟',
                'Appetizers': '🍢',
                'Soya Ki Nazakat': '🌱',
                'Mexican': '🌮'
            };
            return icons[category] || '🍽️';
        }

        // Add to cart
        function addToCart(itemId) {
            const item = menuItems.find(i => i.id === itemId);
            if (!item) return;
            
            const existing = cart.find(i => i.id === itemId);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({...item, quantity: 1});
            }
            updateCart();
        }

        // Update cart display
        function updateCart() {
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartCheckout = document.getElementById('cartCheckout');
            const cartTotal = document.getElementById('cartTotal');
            
            if (cart.length === 0) {
                cartCount.classList.add('hidden');
                cartItems.innerHTML = `
                    <div class="text-center py-12">
                        <svg class="mx-auto text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <p class="text-gray-500 text-lg">Your cart is empty</p>
                    </div>
                `;
                cartCheckout.classList.add('hidden');
                return;
            }
            
            cartCount.textContent = cart.length;
            cartCount.classList.remove('hidden');
            
            let total = 0;
            let html = '<div class="space-y-4 mb-6">';
            
            cart.forEach(item => {
                total += item.price * item.quantity;
                html += `
                    <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-lg">
                        <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded-lg" onerror="this.src='https://via.placeholder.com/100?text=Food'">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">${item.name}</h3>
                            <p class="text-orange-600 font-bold">₹${item.price}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="updateQuantity(${item.id}, -1)" class="bg-gray-200 p-1 rounded hover:bg-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </button>
                            <span class="font-bold w-8 text-center">${item.quantity}</span>
                            <button onclick="updateQuantity(${item.id}, 1)" class="bg-orange-500 text-white p-1 rounded hover:bg-orange-600">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </button>
                        </div>
                        <button onclick="removeFromCart(${item.id})" class="text-red-500 hover:text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                `;
            });
            
            html += '</div>';
            cartItems.innerHTML = html;
            cartTotal.textContent = `₹${total}`;
            cartCheckout.classList.remove('hidden');
        }

        function updateQuantity(itemId, delta) {
            const item = cart.find(i => i.id === itemId);
            if (item) {
                item.quantity += delta;
                if (item.quantity <= 0) {
                    removeFromCart(itemId);
                } else {
                    updateCart();
                }
            }
        }

        function removeFromCart(itemId) {
            cart = cart.filter(i => i.id !== itemId);
            updateCart();
        }

        function toggleCart() {
            const sidebar = document.getElementById('cartSidebar');
            sidebar.classList.toggle('hidden');
        }

        // Place order
        async function placeOrder() {
            const name = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('customerPhone').value.trim();
            const address = document.getElementById('customerAddress').value.trim();
            
            if (!name || !phone || !address) {
                alert('Please fill in all details');
                return;
            }
            
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            const orderData = {
                customer: { name, phone, address },
                items: cart,
                total: total
            };
            
            try {
                const response = await fetch('place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(orderData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    currentOrderId = data.data.order_id;
                    cart = [];
                    updateCart();
                    toggleCart();
                    alert(`Order placed successfully! Order ID: ${currentOrderId}`);
                    showTab('track');
                    document.getElementById('trackOrderId').value = currentOrderId;
                    trackOrder();
                } else {
                    alert('Error placing order: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error placing order. Please try again.');
            }
        }

        // Track order
        async function trackOrder() {
            const orderId = document.getElementById('trackOrderId').value;
            if (!orderId) {
                alert('Please enter Order ID');
                return;
            }
            
            try {
                const response = await fetch(`track_order.php?order_id=${orderId}`);
                const data = await response.json();
                
                if (data.success) {
                    displayOrderStatus(data.data);
                } else {
                    document.getElementById('orderStatus').innerHTML = `
                        <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                            <p class="text-red-500 text-xl">${data.message}</p>
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function displayOrderStatus(order) {
            const statusColors = {
                'preparing': 'bg-yellow-500',
                'outfordelivery': 'bg-blue-500',
                'delivered': 'bg-green-500',
                'cancelled': 'bg-red-500'
            };
            
            const statusText = {
                'preparing': 'Preparing Your Order',
                'outfordelivery': 'Out for Delivery',
                'delivered': 'Delivered',
                'cancelled': 'Cancelled'
            };
            
            let html = `
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Order Status</h2>
                    <div class="space-y-6">
                        <div class="${statusColors[order.status]} text-white p-6 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-2xl font-bold">${statusText[order.status]}</p>
                                    ${order.estimated_time > 0 ? `<p class="text-lg mt-2">⏱️ Est. Time: ${order.estimated_time} mins</p>` : ''}
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t pt-4">
                            <h3 class="font-bold text-lg mb-3">Order Details</h3>
                            ${order.items.map(item => `
                                <div class="flex justify-between py-2">
                                    <span>${item.name} x ${item.quantity}</span>
                                    <span class="font-semibold">₹${item.price * item.quantity}</span>
                                </div>
                            `).join('')}
                            <div class="border-t mt-3 pt-3 flex justify-between text-xl font-bold">
                                <span>Total</span>
                                <span class="text-orange-600">₹${order.total}</span>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-bold mb-2">Delivery Address</h3>
                            <p class="text-gray-700">${order.customer.name}</p>
                            <p class="text-gray-700">${order.customer.phone}</p>
                            <p class="text-gray-600">${order.customer.address}</p>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('orderStatus').innerHTML = html;
        }

        // Load order history
        async function loadOrderHistory() {
            const phone = document.getElementById('historyPhone').value.trim();
            if (!phone) {
                alert('Please enter phone number');
                return;
            }
            
            try {
                const response = await fetch(`order_history.php?phone=${phone}`);
                const data = await response.json();
                
                if (data.success) {
                    displayOrderHistory(data.data);
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function displayOrderHistory(orders) {
            const container = document.getElementById('orderHistoryList');
            
            if (orders.length === 0) {
                container.innerHTML = `
                    <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                        <p class="text-gray-500 text-xl">No orders found</p>
                    </div>
                `;
                return;
            }
            
            const statusColors = {
                'preparing': 'bg-yellow-500',
                'outfordelivery': 'bg-blue-500',
                'delivered': 'bg-green-500',
                'cancelled': 'bg-red-500'
            };
            
            const statusText = {
                'preparing': 'Preparing',
                'outfordelivery': 'Out for Delivery',
                'delivered': 'Delivered',
                'cancelled': 'Cancelled'
            };
            
            let html = '<div class="space-y-4">';
            orders.forEach(order => {
                html += `
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Order #${order.order_id}</p>
                                <p class="text-sm text-gray-500">${new Date(order.order_date).toLocaleString()}</p>
                            </div>
                            <span class="${statusColors[order.status]} text-white px-4 py-1 rounded-full text-sm font-semibold">
                                ${statusText[order.status]}
                            </span>
                        </div>
                        <div class="border-t pt-3">
                            ${order.items.map(item => `
                                <div class="flex justify-between text-sm py-1">
                                    <span>${item.name} x ${item.quantity}</span>
                                    <span>₹${item.price * item.quantity}</span>
                                </div>
                            `).join('')}
                            <div class="border-t mt-2 pt-2 flex justify-between font-bold">
                                <span>Total</span>
                                <span class="text-orange-600">₹${order.total}</span>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            
            
            container.innerHTML = html;
        }

        // Tab switching
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-b-4', 'border-orange-600', 'text-orange-600');
                btn.classList.add('text-gray-600');
            });
            
            document.getElementById(tabName + 'Content').classList.remove('hidden');
            document.getElementById(tabName + 'Tab').classList.add('border-b-4', 'border-orange-600', 'text-orange-600');
            document.getElementById(tabName + 'Tab').classList.remove('text-gray-600');
        }
    </script>
</body>
</html>