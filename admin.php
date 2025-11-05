<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Maple Leaf Burrito</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.3s ease-out; }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .pulse-anim { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 sm:py-6">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">👨‍💼</div>
                    <div class="text-center sm:text-left">
                        <h1 class="text-2xl sm:text-3xl font-bold">Admin Panel</h1>
                        <p class="text-sm text-orange-100">Maple Leaf Burrito</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-sm text-center sm:text-right hidden md:block">
                        <p class="font-semibold">📞 +91 7696367810</p>
                        <p class="text-orange-100">Order Management</p>
                    </div>
                    <button onclick="loadOrders()" class="bg-white text-orange-600 px-4 sm:px-6 py-2 rounded-lg font-semibold hover:bg-orange-50 transition shadow-lg flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 4 23 10 17 10"></polyline>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                        </svg>
                        <span class="hidden sm:inline">Refresh</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Filter Tabs -->
    <div class="bg-white shadow-md sticky top-[80px] sm:top-[96px] z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex overflow-x-auto">
                <button onclick="filterOrders('all')" id="allTab" class="filter-tab py-3 sm:py-4 px-4 sm:px-6 font-semibold border-b-4 border-orange-600 text-orange-600 whitespace-nowrap text-sm sm:text-base">
                    📋 All (<span id="countAll">0</span>)
                </button>
                <button onclick="filterOrders('preparing')" id="preparingTab" class="filter-tab py-3 sm:py-4 px-4 sm:px-6 font-semibold text-gray-600 hover:text-orange-600 whitespace-nowrap text-sm sm:text-base">
                    🍳 Preparing (<span id="countPreparing">0</span>)
                </button>
                <button onclick="filterOrders('outfordelivery')" id="outfordeliveryTab" class="filter-tab py-3 sm:py-4 px-4 sm:px-6 font-semibold text-gray-600 hover:text-orange-600 whitespace-nowrap text-sm sm:text-base">
                    🛵 Delivery (<span id="countDelivery">0</span>)
                </button>
                <button onclick="filterOrders('delivered')" id="deliveredTab" class="filter-tab py-3 sm:py-4 px-4 sm:px-6 font-semibold text-gray-600 hover:text-orange-600 whitespace-nowrap text-sm sm:text-base">
                    ✅ Delivered (<span id="countDelivered">0</span>)
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-lg shadow p-3 sm:p-4">
                <div class="text-gray-500 text-xs sm:text-sm">Total Orders</div>
                <div class="text-xl sm:text-2xl font-bold text-gray-800" id="statTotal">0</div>
            </div>
            <div class="bg-yellow-50 rounded-lg shadow p-3 sm:p-4">
                <div class="text-yellow-700 text-xs sm:text-sm">Preparing</div>
                <div class="text-xl sm:text-2xl font-bold text-yellow-600" id="statPreparing">0</div>
            </div>
            <div class="bg-blue-50 rounded-lg shadow p-3 sm:p-4">
                <div class="text-blue-700 text-xs sm:text-sm">Delivering</div>
                <div class="text-xl sm:text-2xl font-bold text-blue-600" id="statDelivery">0</div>
            </div>
            <div class="bg-green-50 rounded-lg shadow p-3 sm:p-4">
                <div class="text-green-700 text-xs sm:text-sm">Delivered</div>
                <div class="text-xl sm:text-2xl font-bold text-green-600" id="statDelivered">0</div>
            </div>
        </div>
    </div>

    <!-- Orders List -->
    <main class="max-w-7xl mx-auto px-4 py-4 pb-8">
        <div id="ordersContainer" class="space-y-4">
            <!-- Loading State -->
            <div class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>
                <p class="mt-4 text-gray-600">Loading orders...</p>
            </div>
        </div>
    </main>

    <script>
        let allOrders = [];
        let currentFilter = 'all';

        // Load orders on page load and auto-refresh
        document.addEventListener('DOMContentLoaded', function() {
            loadOrders();
            // Auto-refresh every 30 seconds
            setInterval(loadOrders, 30000);
        });

        async function loadOrders() {
            try {
                const response = await fetch('get_all_orders.php');
                const data = await response.json();
                
                if (data.success) {
                    allOrders = data.data;
                    updateStats();
                    displayOrders();
                } else {
                    showError(data.message || 'Failed to load orders');
                }
            } catch (error) {
                console.error('Error loading orders:', error);
                showError('Cannot connect to server. Please check if PHP files are configured correctly.');
            }
        }

        function updateStats() {
            const stats = {
                total: allOrders.length,
                preparing: allOrders.filter(o => o.status === 'preparing').length,
                outfordelivery: allOrders.filter(o => o.status === 'outfordelivery').length,
                delivered: allOrders.filter(o => o.status === 'delivered').length
            };
            
            document.getElementById('statTotal').textContent = stats.total;
            document.getElementById('statPreparing').textContent = stats.preparing;
            document.getElementById('statDelivery').textContent = stats.outfordelivery;
            document.getElementById('statDelivered').textContent = stats.delivered;
            
            document.getElementById('countAll').textContent = stats.total;
            document.getElementById('countPreparing').textContent = stats.preparing;
            document.getElementById('countDelivery').textContent = stats.outfordelivery;
            document.getElementById('countDelivered').textContent = stats.delivered;
        }

        function filterOrders(status) {
            currentFilter = status;
            
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('border-b-4', 'border-orange-600', 'text-orange-600');
                tab.classList.add('text-gray-600');
            });
            
            const activeTab = status === 'all' ? 'allTab' : status + 'Tab';
            const tab = document.getElementById(activeTab);
            if (tab) {
                tab.classList.add('border-b-4', 'border-orange-600', 'text-orange-600');
                tab.classList.remove('text-gray-600');
            }
            
            displayOrders();
        }

        function displayOrders() {
            const container = document.getElementById('ordersContainer');
            
            let filteredOrders = currentFilter === 'all' 
                ? allOrders 
                : allOrders.filter(order => order.status === currentFilter);
            
            if (filteredOrders.length === 0) {
                container.innerHTML = `
                    <div class="bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center fade-in">
                        <div class="text-6xl mb-4">📭</div>
                        <p class="text-gray-500 text-lg sm:text-xl">No orders found</p>
                        <p class="text-gray-400 text-sm mt-2">Orders will appear here when customers place them</p>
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
            
            const statusIcons = {
                'preparing': '🍳',
                'outfordelivery': '🛵',
                'delivered': '✅',
                'cancelled': '❌'
            };
            
            const statusText = {
                'preparing': 'Preparing',
                'outfordelivery': 'Out for Delivery',
                'delivered': 'Delivered',
                'cancelled': 'Cancelled'
            };
            
            let html = '';
            filteredOrders.forEach(order => {
                html += `
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition">
                        <div class="bg-gradient-to-r from-orange-50 to-red-50 p-4 sm:p-6 border-b-2 border-orange-200">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                <div class="flex-1">
                                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Order #${order.order_id}</h3>
                                    <p class="text-xs sm:text-sm text-gray-500 mt-1">${new Date(order.order_date).toLocaleString()}</p>
                                    <p class="text-xs sm:text-sm text-gray-600 mt-1">⏱️ Est: ${order.estimated_time} mins</p>
                                </div>
                                <span class="${statusColors[order.status]} text-white px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2 whitespace-nowrap">
                                    ${statusIcons[order.status]} ${statusText[order.status]}
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-4 sm:p-6">
                            <div class="grid md:grid-cols-2 gap-4 sm:gap-6">
                                <!-- Customer & Order Details -->
                                <div class="space-y-4">
                                    <div class="bg-gray-50 p-3 sm:p-4 rounded-lg">
                                        <h4 class="font-bold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="text-lg">👤</span> Customer Details
                                        </h4>
                                        <p class="text-gray-800 font-semibold text-sm sm:text-base">${order.customer_name}</p>
                                        <p class="text-gray-700 text-sm sm:text-base">📞 ${order.phone}</p>
                                        <p class="text-gray-600 text-xs sm:text-sm mt-2">📍 ${order.delivery_address}</p>
                                    </div>
                                    
                                    <div class="bg-orange-50 p-3 sm:p-4 rounded-lg">
                                        <h4 class="font-bold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="text-lg">🍽️</span> Order Items
                                        </h4>
                                        ${order.items.map(item => `
                                            <div class="flex justify-between py-1 text-sm sm:text-base">
                                                <span class="text-gray-700">${item.name} x ${item.quantity}</span>
                                                <span class="font-semibold text-gray-800">₹${item.price * item.quantity}</span>
                                            </div>
                                        `).join('')}
                                        <div class="border-t border-orange-200 mt-2 pt-2 flex justify-between font-bold text-base sm:text-lg">
                                            <span>Total</span>
                                            <span class="text-orange-600">₹${order.total_amount}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Update Controls -->
                                <div class="space-y-3">
                                    <h4 class="font-bold text-gray-700 mb-3 text-sm sm:text-base">Update Order Status</h4>
                                    
                                    <button onclick="updateOrderStatus(${order.order_id}, 'preparing', 30)" 
                                            class="w-full ${order.status === 'preparing' ? 'bg-yellow-600 ring-4 ring-yellow-200' : 'bg-yellow-500 hover:bg-yellow-600'} text-white py-3 rounded-lg font-semibold transition text-sm sm:text-base flex items-center justify-center gap-2">
                                        🍳 Preparing (30 mins)
                                    </button>
                                    
                                    <button onclick="updateOrderStatus(${order.order_id}, 'outfordelivery', 15)" 
                                            class="w-full ${order.status === 'outfordelivery' ? 'bg-blue-600 ring-4 ring-blue-200' : 'bg-blue-500 hover:bg-blue-600'} text-white py-3 rounded-lg font-semibold transition text-sm sm:text-base flex items-center justify-center gap-2">
                                        🛵 Out for Delivery (15 mins)
                                    </button>
                                    
                                    <button onclick="updateOrderStatus(${order.order_id}, 'delivered', 0)" 
                                            class="w-full ${order.status === 'delivered' ? 'bg-green-600 ring-4 ring-green-200' : 'bg-green-500 hover:bg-green-600'} text-white py-3 rounded-lg font-semibold transition text-sm sm:text-base flex items-center justify-center gap-2">
                                        ✅ Delivered
                                    </button>
                                    
                                    <button onclick="updateOrderStatus(${order.order_id}, 'cancelled', 0)" 
                                            class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-semibold transition text-sm sm:text-base flex items-center justify-center gap-2">
                                        ❌ Cancel Order
                                    </button>
                                    
                                    <div class="mt-4 p-3 sm:p-4 bg-blue-50 rounded-lg">
                                        <h5 class="font-bold text-gray-700 mb-2 text-sm sm:text-base">⏰ Custom Time</h5>
                                        <div class="flex gap-2">
                                            <input type="number" id="customTime${order.order_id}" placeholder="Minutes" 
                                                   class="flex-1 p-2 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:outline-none text-sm sm:text-base">
                                            <button onclick="updateCustomTime(${order.order_id})" 
                                                    class="bg-orange-500 hover:bg-orange-600 text-white px-3 sm:px-4 py-2 rounded-lg font-semibold transition text-sm sm:text-base">
                                                Set
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        async function updateOrderStatus(orderId, status, estimatedTime) {
            try {
                const response = await fetch('update_order_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        order_id: orderId,
                        status: status,
                        estimated_time: estimatedTime
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Show success message
                    showSuccessToast(`Order #${orderId} updated to ${status}`);
                    // Reload orders
                    loadOrders();
                } else {
                    alert('Error updating order: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating order. Please try again.');
            }
        }

        function updateCustomTime(orderId) {
            const input = document.getElementById('customTime' + orderId);
            const time = parseInt(input.value);
            
            if (isNaN(time) || time < 0) {
                alert('Please enter valid time in minutes');
                return;
            }
            
            const order = allOrders.find(o => o.order_id === orderId);
            if (order) {
                updateOrderStatus(orderId, order.status, time);
                input.value = '';
            }
        }

        function showError(message) {
            document.getElementById('ordersContainer').innerHTML = `
                <div class="bg-red-100 border-2 border-red-400 text-red-700 px-4 sm:px-6 py-4 sm:py-6 rounded-lg fade-in">
                    <p class="font-bold text-lg sm:text-xl mb-2">⚠️ Error</p>
                    <p class="text-sm sm:text-base">${message}</p>
                    <button onclick="loadOrders()" class="mt-4 bg-red-500 text-white px-4 sm:px-6 py-2 rounded hover:bg-red-600 font-semibold text-sm sm:text-base">
                        🔄 Retry
                    </button>
                </div>
            `;
        }

        function showSuccessToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 fade-in';
            toast.innerHTML = `
                <div class="flex items-center gap-2">
                    <span>✅</span>
                    <span>${message}</span>
                </div>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>
```
