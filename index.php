<?php
// ============================================
// INDEX.PHP - Frontend E-Commerce
// ============================================
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Toko Online Terpercaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Space Grotesk', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg: #0a0a0f;
            --fg: #f0f0f5;
            --muted: #71717a;
            --accent: #eab308;
            --accent-hover: #facc15;
            --card: #16161d;
            --border: #27272a;
            --success: #22c55e;
            --error: #ef4444;
        }
        
        * { box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--fg);
            min-height: 100vh;
        }
        
        /* Background Pattern */
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(234, 179, 8, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(234, 179, 8, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 40% 80%, rgba(234, 179, 8, 0.03) 0%, transparent 40%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--muted); }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(100%); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(234, 179, 8, 0.3); }
            50% { box-shadow: 0 0 40px rgba(234, 179, 8, 0.5); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        .animate-slide-in {
            animation: slideIn 0.3s ease-out forwards;
        }
        
        .stagger-1 { animation-delay: 0.1s; opacity: 0; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; }
        .stagger-3 { animation-delay: 0.3s; opacity: 0; }
        .stagger-4 { animation-delay: 0.4s; opacity: 0; }
        
        /* Card Styles */
        .product-card {
            background: var(--card);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        
        /* Button Styles */
        .btn-primary {
            background: var(--accent);
            color: var(--bg);
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(234, 179, 8, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--fg);
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            border-color: var(--accent);
            color: var(--accent);
        }
        
        /* Form Styles */
        .form-input {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--fg);
            transition: all 0.2s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.1);
        }
        
        .form-input::placeholder {
            color: var(--muted);
        }
        
        /* Modal */
        .modal-overlay {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            background: var(--card);
            border: 1px solid var(--border);
        }
        
        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: 12px;
            font-weight: 500;
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
        }
        
        .toast-success {
            background: var(--success);
            color: white;
        }
        
        .toast-error {
            background: var(--error);
            color: white;
        }
        
        /* Tab Navigation */
        .nav-tab {
            position: relative;
            padding: 8px 16px;
            color: var(--muted);
            transition: color 0.2s ease;
        }
        
        .nav-tab.active {
            color: var(--accent);
        }
        
        .nav-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent);
        }
        
        /* Badge */
        .badge {
            background: var(--accent);
            color: var(--bg);
            font-size: 12px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
        }
        
        /* Loading */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 400px;
            max-width: 100vw;
            height: 100vh;
            background: var(--card);
            border-left: 1px solid var(--border);
            z-index: 100;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .cart-sidebar.open {
            transform: translateX(0);
        }
        
        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="bg-pattern">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#0a0a0f]/90 backdrop-blur-lg border-b border-[#27272a]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3 cursor-pointer" onclick="showPage('home')">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-yellow-500 to-yellow-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-xl text-white">TokoKu</span>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-1">
                    <button onclick="showPage('home')" class="nav-tab active" data-page="home">Produk</button>
                    <button onclick="showPage('transactions')" class="nav-tab" data-page="transactions" id="nav-transactions" style="display:none">Transaksi</button>
                    <button onclick="showPage('admin')" class="nav-tab" data-page="admin" id="nav-admin" style="display:none">Admin Panel</button>
                </div>
                
                <!-- Right Actions -->
                <div class="flex items-center gap-4">
                    <!-- Cart Button -->
                    <button onclick="toggleCart()" class="relative p-2 rounded-lg hover:bg-[#27272a] transition-colors" id="cart-btn" style="display:none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 badge" id="cart-count" style="display:none">0</span>
                    </button>
                    
                    <!-- Auth Buttons -->
                    <div id="auth-buttons">
                        <button onclick="showModal('login')" class="btn-secondary px-4 py-2 rounded-lg text-sm">
                            Login
                        </button>
                    </div>
                    
                    <!-- User Menu -->
                    <div id="user-menu" class="hidden items-center gap-3">
                        <span class="text-sm text-[#71717a]">Hi, <span id="user-name" class="text-white font-medium"></span></span>
                        <button onclick="logout()" class="text-sm text-[#71717a] hover:text-red-400 transition-colors">
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="pt-20 pb-12 px-4 sm:px-6 max-w-7xl mx-auto">
        <!-- Home Page -->
        <div id="page-home" class="page-content">
            <!-- Hero Section -->
            <section class="py-12 md:py-20 animate-fade-in">
                <div class="text-center max-w-3xl mx-auto">
                    <h1 class="font-display text-4xl md:text-6xl font-bold mb-6 leading-tight">
                        Belanja Mudah,<br>
                        <span class="text-yellow-500">Harga Terjangkau</span>
                    </h1>
                    <p class="text-[#71717a] text-lg mb-8">
                        Temukan berbagai produk elektronik dan aksesoris terbaik dengan kualitas premium dan harga bersahabat.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button onclick="document.getElementById('products-section').scrollIntoView({behavior: 'smooth'})" class="btn-primary px-8 py-3 rounded-xl text-lg">
                            Mulai Belanja
                        </button>
                    </div>
                </div>
            </section>
            
            <!-- Category Filter -->
            <section class="mb-8 animate-fade-in stagger-1">
                <div class="flex flex-wrap gap-3 justify-center">
                    <button onclick="filterCategory('')" class="category-btn active px-4 py-2 rounded-lg bg-[#16161d] border border-[#27272a] text-sm font-medium transition-all hover:border-yellow-500" data-category="">
                        Semua
                    </button>
                    <button onclick="filterCategory('Elektronik')" class="category-btn px-4 py-2 rounded-lg bg-[#16161d] border border-[#27272a] text-sm font-medium transition-all hover:border-yellow-500" data-category="Elektronik">
                        Elektronik
                    </button>
                    <button onclick="filterCategory('Aksesoris')" class="category-btn px-4 py-2 rounded-lg bg-[#16161d] border border-[#27272a] text-sm font-medium transition-all hover:border-yellow-500" data-category="Aksesoris">
                        Aksesoris
                    </button>
                    <button onclick="filterCategory('Storage')" class="category-btn px-4 py-2 rounded-lg bg-[#16161d] border border-[#27272a] text-sm font-medium transition-all hover:border-yellow-500" data-category="Storage">
                        Storage
                    </button>
                </div>
            </section>
            
            <!-- Search Bar -->
            <section class="mb-8 animate-fade-in stagger-2">
                <div class="max-w-md mx-auto">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#71717a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="search-input" placeholder="Cari produk..." 
                               class="form-input w-full pl-12 pr-4 py-3 rounded-xl"
                               onkeyup="searchProducts(this.value)">
                    </div>
                </div>
            </section>
            
            <!-- Products Grid -->
            <section id="products-section" class="animate-fade-in stagger-3">
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Products will be loaded here -->
                </div>
                
                <!-- Loading State -->
                <div id="products-loading" class="flex justify-center py-20">
                    <div class="loading-spinner"></div>
                </div>
            </section>
        </div>
        
        <!-- Transactions Page -->
        <div id="page-transactions" class="page-content hidden">
            <h2 class="font-display text-3xl font-bold mb-8">Riwayat Transaksi</h2>
            <div id="transactions-list" class="space-y-4">
                <!-- Transactions will be loaded here -->
            </div>
        </div>
        
        <!-- Admin Page -->
        <div id="page-admin" class="page-content hidden">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-display text-3xl font-bold">Admin Panel</h2>
                <button onclick="showModal('add-product')" class="btn-primary px-4 py-2 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Produk
                </button>
            </div>
            
            <div id="admin-products" class="grid gap-4">
                <!-- Admin products will be loaded here -->
            </div>
        </div>
    </main>
    
    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cart-sidebar">
        <div class="h-full flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-[#27272a]">
                <h3 class="font-display text-xl font-bold">Keranjang Belanja</h3>
                <button onclick="toggleCart()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Cart items will be loaded here -->
            </div>
            
            <div id="cart-empty" class="flex-1 flex items-center justify-center p-6">
                <div class="text-center">
                    <svg class="w-16 h-16 mx-auto mb-4 text-[#71717a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <p class="text-[#71717a]">Keranjang kosong</p>
                </div>
            </div>
            
            <!-- Cart Footer -->
            <div id="cart-footer" class="p-6 border-t border-[#27272a] hidden">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-[#71717a]">Total</span>
                    <span class="font-display text-2xl font-bold text-yellow-500" id="cart-total">Rp 0</span>
                </div>
                <button onclick="checkout()" class="btn-primary w-full py-3 rounded-xl text-lg">
                    Checkout
                </button>
            </div>
        </div>
    </div>
    
    <!-- Cart Overlay -->
    <div id="cart-overlay" class="fixed inset-0 bg-black/50 z-50 hidden" onclick="toggleCart()"></div>
    
    <!-- Modal Container -->
    <div id="modal-container" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0" onclick="closeModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
            <div class="modal-content w-full max-w-md rounded-2xl p-6 pointer-events-auto animate-fade-in">
                <!-- Modal content will be injected here -->
            </div>
        </div>
    </div>
    
    <!-- Toast Container -->
    <div id="toast-container"></div>
    
    <!-- Checkout Success Modal -->
    <div id="checkout-success" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
            <div class="modal-content w-full max-w-md rounded-2xl p-8 pointer-events-auto text-center animate-fade-in">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-500/20 flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="font-display text-2xl font-bold mb-2">Checkout Berhasil!</h3>
                <p class="text-[#71717a] mb-2">Transaksi Anda telah berhasil diproses.</p>
                <p class="text-sm mb-6">No. Invoice: <span id="invoice-number" class="font-mono text-yellow-500"></span></p>
                <p class="text-2xl font-bold text-yellow-500 mb-6" id="checkout-total"></p>
                <button onclick="closeCheckoutSuccess()" class="btn-primary w-full py-3 rounded-xl">
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // ============================================
        // STATE MANAGEMENT
        // ============================================
        let currentUser = null;
        let cartData = [];
        let currentCategory = '';
        let searchTimeout = null;
        
        // ============================================
        // INITIALIZATION
        // ============================================
        document.addEventListener('DOMContentLoaded', () => {
            checkAuth();
            loadProducts();
        });
        
        // ============================================
        // API HELPER
        // ============================================
        async function api(action, data = {}, method = 'POST') {
            try {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                    }
                };
                
                if (method !== 'GET') {
                    options.body = JSON.stringify(data);
                }
                
                const url = method === 'GET' 
                    ? `api.php?action=${action}&${new URLSearchParams(data).toString()}`
                    : `api.php?action=${action}`;
                
                const response = await fetch(url, options);
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                return { success: false, message: 'Terjadi kesalahan jaringan' };
            }
        }
        
        // ============================================
        // AUTH FUNCTIONS
        // ============================================
        async function checkAuth() {
            const result = await api('check-auth', {}, 'GET');
            
            if (result.logged_in) {
                currentUser = result.user;
                updateUIForLoggedIn();
                loadCart();
            } else {
                updateUIForLoggedOut();
            }
        }
        
        function updateUIForLoggedIn() {
            document.getElementById('auth-buttons').classList.add('hidden');
            document.getElementById('user-menu').classList.remove('hidden');
            document.getElementById('user-menu').classList.add('flex');
            document.getElementById('user-name').textContent = currentUser.username;
            document.getElementById('cart-btn').style.display = 'block';
            
            if (currentUser.role === 'admin') {
                document.getElementById('nav-admin').style.display = 'block';
            }
            document.getElementById('nav-transactions').style.display = 'block';
        }
        
        function updateUIForLoggedOut() {
            document.getElementById('auth-buttons').classList.remove('hidden');
            document.getElementById('user-menu').classList.add('hidden');
            document.getElementById('user-menu').classList.remove('flex');
            document.getElementById('cart-btn').style.display = 'none';
            document.getElementById('nav-admin').style.display = 'none';
            document.getElementById('nav-transactions').style.display = 'none';
            cartData = [];
        }
        
        async function login(event) {
            if (event) event.preventDefault();
            
            const login = document.getElementById('login-input').value.trim();
            const password = document.getElementById('login-password').value;
            
            if (!login || !password) {
                showToast('Semua field wajib diisi', 'error');
                return;
            }
            
            const result = await api('login', { login, password });
            
            if (result.success) {
                currentUser = result.user;
                updateUIForLoggedIn();
                loadCart();
                closeModal();
                showToast('Login berhasil!', 'success');
            } else {
                showToast(result.message, 'error');
            }
        }
        
        async function register(event) {
            if (event) event.preventDefault();
            
            const username = document.getElementById('register-username').value.trim();
            const email = document.getElementById('register-email').value.trim();
            const password = document.getElementById('register-password').value;
            
            if (!username || !email || !password) {
                showToast('Semua field wajib diisi', 'error');
                return;
            }
            
            const result = await api('register', { username, email, password });
            
            if (result.success) {
                showModal('login');
                showToast(result.message, 'success');
            } else {
                showToast(result.message, 'error');
            }
        }
        
        async function logout() {
            const result = await api('logout');
            currentUser = null;
            updateUIForLoggedOut();
            showPage('home');
            showToast('Logout berhasil', 'success');
        }
        
        // ============================================
        // PRODUCTS FUNCTIONS
        // ============================================
        async function loadProducts() {
            const params = {};
            if (currentCategory) params.category = currentCategory;
            
            const searchInput = document.getElementById('search-input');
            if (searchInput && searchInput.value.trim()) {
                params.search = searchInput.value.trim();
            }
            
            const result = await api('products', params, 'GET');
            
            if (result.success) {
                renderProducts(result.products);
            }
            
            document.getElementById('products-loading').style.display = 'none';
        }
        
        function renderProducts(products) {
            const grid = document.getElementById('products-grid');
            
            if (products.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-20">
                        <svg class="w-16 h-16 mx-auto mb-4 text-[#71717a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-[#71717a] text-lg">Tidak ada produk ditemukan</p>
                    </div>
                `;
                return;
            }
            
            grid.innerHTML = products.map((product, index) => `
                <div class="product-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: ${index * 0.05}s">
                    <div class="aspect-square relative overflow-hidden">
                        <img src="${product.image}" alt="${product.name}" 
                             class="w-full h-full object-cover"
                             onerror="this.src='https://placehold.co/300x300/0f172a/eab308?text=Product'">
                        ${product.stock <= 5 && product.stock > 0 ? `<span class="absolute top-3 left-3 badge bg-red-500">Stok Terbatas</span>` : ''}
                        ${product.stock === 0 ? `<span class="absolute top-3 left-3 badge bg-gray-600">Habis</span>` : ''}
                    </div>
                    <div class="p-5">
                        <span class="text-xs text-[#71717a] uppercase tracking-wider">${product.category}</span>
                        <h3 class="font-display font-semibold text-lg mt-1 mb-2 line-clamp-2">${product.name}</h3>
                        <p class="text-sm text-[#71717a] mb-3 line-clamp-2">${product.description || ''}</p>
                        <div class="flex items-end justify-between">
                            <div>
                                <span class="font-display text-xl font-bold text-yellow-500">${formatRupiah(product.price)}</span>
                                <span class="text-xs text-[#71717a] block">Stok: ${product.stock}</span>
                            </div>
                            <button onclick="addToCart(${product.id})" 
                                    class="btn-primary px-4 py-2 rounded-lg text-sm ${product.stock === 0 ? 'opacity-50 cursor-not-allowed' : ''}"
                                    ${product.stock === 0 ? 'disabled' : ''}>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }
        
        function filterCategory(category) {
            currentCategory = category;
            
            // Update active button
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.category === category);
                btn.classList.toggle('border-yellow-500', btn.dataset.category === category);
                btn.classList.toggle('text-yellow-500', btn.dataset.category === category);
            });
            
            loadProducts();
        }
        
        function searchProducts(query) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadProducts();
            }, 300);
        }
        
        // ============================================
        // CART FUNCTIONS
        // ============================================
        async function loadCart() {
            if (!currentUser) return;
            
            const result = await api('cart', {}, 'GET');
            
            if (result.success) {
                cartData = result.cart;
                renderCart();
                updateCartBadge(result.total_items);
            }
        }
        
        function renderCart() {
            const itemsContainer = document.getElementById('cart-items');
            const emptyContainer = document.getElementById('cart-empty');
            const footer = document.getElementById('cart-footer');
            
            if (cartData.length === 0) {
                itemsContainer.innerHTML = '';
                emptyContainer.classList.remove('hidden');
                footer.classList.add('hidden');
                return;
            }
            
            emptyContainer.classList.add('hidden');
            footer.classList.remove('hidden');
            
            const total = cartData.reduce((sum, item) => sum + parseFloat(item.subtotal), 0);
            document.getElementById('cart-total').textContent = formatRupiah(total);
            
            itemsContainer.innerHTML = cartData.map(item => `
                <div class="flex gap-4 p-4 bg-[#0a0a0f] rounded-xl">
                    <img src="${item.image}" alt="${item.name}" class="w-20 h-20 object-cover rounded-lg"
                         onerror="this.src='https://placehold.co/80x80/0f172a/eab308?text=Product'">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-medium text-sm truncate">${item.name}</h4>
                        <p class="text-yellow-500 font-semibold">${formatRupiah(item.price)}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="updateCartQuantity(${item.product_id}, ${item.quantity - 1})" 
                                    class="w-8 h-8 rounded-lg bg-[#27272a] hover:bg-[#3f3f46] transition-colors flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                </svg>
                            </button>
                            <span class="w-8 text-center font-medium">${item.quantity}</span>
                            <button onclick="updateCartQuantity(${item.product_id}, ${item.quantity + 1})" 
                                    class="w-8 h-8 rounded-lg bg-[#27272a] hover:bg-[#3f3f46] transition-colors flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button onclick="removeFromCart(${item.product_id})" class="text-[#71717a] hover:text-red-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            `).join('');
        }
        
        function updateCartBadge(count) {
            const badge = document.getElementById('cart-count');
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        }
        
        async function addToCart(productId) {
            if (!currentUser) {
                showModal('login');
                showToast('Silakan login terlebih dahulu', 'error');
                return;
            }
            
            const result = await api('add-to-cart', { product_id: productId, quantity: 1 });
            
            if (result.success) {
                loadCart();
                showToast(result.message, 'success');
            } else {
                showToast(result.message, 'error');
            }
        }
        
        async function updateCartQuantity(productId, quantity) {
            if (quantity <= 0) {
                removeFromCart(productId);
                return;
            }
            
            const result = await api('update-cart', { product_id: productId, quantity });
            
            if (result.success) {
                loadCart();
            } else {
                showToast(result.message, 'error');
            }
        }
        
        async function removeFromCart(productId) {
            const result = await api('remove-from-cart', { product_id: productId });
            
            if (result.success) {
                loadCart();
                showToast(result.message, 'success');
            }
        }
        
        function toggleCart() {
            const sidebar = document.getElementById('cart-sidebar');
            const overlay = document.getElementById('cart-overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        }
        
        // ============================================
        // CHECKOUT FUNCTIONS
        // ============================================
        async function checkout() {
            if (cartData.length === 0) {
                showToast('Keranjang kosong', 'error');
                return;
            }
            
            const result = await api('checkout', { payment_method: 'cash' });
            
            if (result.success) {
                toggleCart();
                showCheckoutSuccess(result.transaction);
                loadProducts();
                loadCart();
            } else {
                showToast(result.message, 'error');
            }
        }
        
        function showCheckoutSuccess(transaction) {
            document.getElementById('invoice-number').textContent = transaction.invoice_number;
            document.getElementById('checkout-total').textContent = formatRupiah(transaction.total_amount);
            document.getElementById('checkout-success').classList.remove('hidden');
        }
        
        function closeCheckoutSuccess() {
            document.getElementById('checkout-success').classList.add('hidden');
        }
        
        // ============================================
        // TRANSACTIONS FUNCTIONS
        // ============================================
        async function loadTransactions() {
            const result = await api('transactions', {}, 'GET');
            
            if (result.success) {
                renderTransactions(result.transactions);
            }
        }
        
        function renderTransactions(transactions) {
            const container = document.getElementById('transactions-list');
            
            if (transactions.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-20">
                        <svg class="w-16 h-16 mx-auto mb-4 text-[#71717a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-[#71717a]">Belum ada transaksi</p>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = transactions.map(tx => `
                <div class="bg-[#16161d] border border-[#27272a] rounded-xl p-6 hover:border-yellow-500/30 transition-colors">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="font-mono text-yellow-500 text-sm">${tx.invoice_number}</span>
                            <p class="text-[#71717a] text-sm mt-1">${formatDate(tx.created_at)}</p>
                        </div>
                        <span class="badge ${tx.status === 'paid' ? 'bg-green-500' : tx.status === 'pending' ? 'bg-yellow-500' : 'bg-red-500'}">
                            ${tx.status.toUpperCase()}
                        </span>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-sm text-[#71717a]">Total</p>
                            <p class="font-display text-xl font-bold">${formatRupiah(tx.total_amount)}</p>
                        </div>
                        <button onclick="viewTransactionDetail(${tx.id})" class="btn-secondary px-4 py-2 rounded-lg text-sm">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            `).join('');
        }
        
        async function viewTransactionDetail(transactionId) {
            const result = await api('transaction-detail', { transaction_id: transactionId }, 'POST');
            
            if (result.success) {
                const modal = document.getElementById('modal-container');
                modal.querySelector('.modal-content').innerHTML = `
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-display text-xl font-bold">Detail Transaksi</h3>
                        <button onclick="closeModal()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-[#71717a]">Invoice</span>
                            <span class="font-mono text-yellow-500">${result.transaction.invoice_number}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#71717a]">Tanggal</span>
                            <span>${formatDate(result.transaction.created_at)}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#71717a]">Status</span>
                            <span class="badge ${result.transaction.status === 'paid' ? 'bg-green-500' : 'bg-yellow-500'}">${result.transaction.status.toUpperCase()}</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-[#27272a] pt-4 mb-4">
                        <h4 class="font-medium mb-3">Item</h4>
                        <div class="space-y-3">
                            ${result.items.map(item => `
                                <div class="flex justify-between text-sm">
                                    <div>
                                        <p>${item.product_name}</p>
                                        <p class="text-[#71717a]">${item.quantity} x ${formatRupiah(item.price)}</p>
                                    </div>
                                    <span class="font-medium">${formatRupiah(item.subtotal)}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-[#27272a]">
                        <span class="font-medium">Total</span>
                        <span class="font-display text-2xl font-bold text-yellow-500">${formatRupiah(result.transaction.total_amount)}</span>
                    </div>
                `;
                modal.classList.remove('hidden');
            }
        }
        
        // ============================================
        // ADMIN FUNCTIONS
        // ============================================
        async function loadAdminProducts() {
            const result = await api('products', {}, 'GET');
            
            if (result.success) {
                renderAdminProducts(result.products);
            }
        }
        
        function renderAdminProducts(products) {
            const container = document.getElementById('admin-products');
            
            container.innerHTML = products.map(product => `
                <div class="bg-[#16161d] border border-[#27272a] rounded-xl p-4 flex items-center gap-4 hover:border-yellow-500/30 transition-colors">
                    <img src="${product.image}" alt="${product.name}" class="w-16 h-16 object-cover rounded-lg"
                         onerror="this.src='https://placehold.co/64x64/0f172a/eab308?text=Product'">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-medium truncate">${product.name}</h4>
                        <p class="text-sm text-[#71717a]">${formatRupiah(product.price)} | Stok: ${product.stock}</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="editProduct(${product.id})" class="btn-secondary px-3 py-2 rounded-lg text-sm">
                            Edit
                        </button>
                        <button onclick="deleteProduct(${product.id})" class="px-3 py-2 rounded-lg text-sm bg-red-500/20 text-red-400 hover:bg-red-500/30 transition-colors">
                            Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        }
        
        async function saveProduct(event) {
            if (event) event.preventDefault();
            
            const id = document.getElementById('product-id').value;
            const data = {
                name: document.getElementById('product-name').value.trim(),
                description: document.getElementById('product-description').value.trim(),
                price: parseFloat(document.getElementById('product-price').value) || 0,
                stock: parseInt(document.getElementById('product-stock').value) || 0,
                category: document.getElementById('product-category').value.trim() || 'Umum',
                image: document.getElementById('product-image').value.trim() || 'https://placehold.co/300x300/0f172a/eab308?text=Product'
            };
            
            if (!data.name) {
                showToast('Nama produk wajib diisi', 'error');
                return;
            }
            
            if (data.price <= 0) {
                showToast('Harga harus lebih dari 0', 'error');
                return;
            }
            
            let result;
            if (id) {
                data.id = id;
                data.action = 'update';
                result = await api('product', data, 'POST');
            } else {
                data.action = 'create';
                result = await api('product', data, 'POST');
            }
            
            if (result.success) {
                closeModal();
                loadAdminProducts();
                showToast(result.message, 'success');
            } else {
                showToast(result.message, 'error');
            }
        }
        
        async function editProduct(productId) {
            const result = await api('product', { id: productId }, 'GET');
            
            if (result.success) {
                showModal('edit-product');
                setTimeout(() => {
                    document.getElementById('product-id').value = result.product.id;
                    document.getElementById('product-name').value = result.product.name;
                    document.getElementById('product-description').value = result.product.description || '';
                    document.getElementById('product-price').value = result.product.price;
                    document.getElementById('product-stock').value = result.product.stock;
                    document.getElementById('product-category').value = result.product.category;
                    document.getElementById('product-image').value = result.product.image || '';
                }, 50);
            }
        }
        
        async function deleteProduct(productId) {
            if (!confirm('Yakin ingin menghapus produk ini?')) return;
            
            const result = await api('product', { id: productId, action: 'delete' }, 'POST');
            
            if (result.success) {
                loadAdminProducts();
                loadProducts();
                showToast(result.message, 'success');
            } else {
                showToast(result.message, 'error');
            }
        }
        
        // ============================================
        // PAGE NAVIGATION
        // ============================================
        function showPage(page) {
            // Hide all pages
            document.querySelectorAll('.page-content').forEach(p => p.classList.add('hidden'));
            
            // Show selected page
            document.getElementById(`page-${page}`).classList.remove('hidden');
            
            // Update nav tabs
            document.querySelectorAll('.nav-tab').forEach(tab => {
                tab.classList.toggle('active', tab.dataset.page === page);
            });
            
            // Load page data
            switch (page) {
                case 'home':
                    loadProducts();
                    break;
                case 'transactions':
                    loadTransactions();
                    break;
                case 'admin':
                    loadAdminProducts();
                    break;
            }
        }
        
        // ============================================
        // MODAL FUNCTIONS
        // ============================================
        function showModal(type) {
            const modal = document.getElementById('modal-container');
            const content = modal.querySelector('.modal-content');
            
            const modals = {
                'login': `
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-display text-xl font-bold">Login</h3>
                        <button onclick="closeModal()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form onsubmit="login(event)" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Username / Email</label>
                            <input type="text" id="login-input" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Masukkan username atau email" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Password</label>
                            <input type="password" id="login-password" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn-primary w-full py-3 rounded-xl">Login</button>
                        <p class="text-center text-sm text-[#71717a]">
                            Belum punya akun? <button type="button" onclick="showModal('register')" class="text-yellow-500 hover:underline">Daftar</button>
                        </p>
                    </form>
                `,
                'register': `
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-display text-xl font-bold">Daftar Akun</h3>
                        <button onclick="closeModal()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form onsubmit="register(event)" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Username</label>
                            <input type="text" id="register-username" class="form-input w-full px-4 py-3 rounded-xl" placeholder="4-20 karakter" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Email</label>
                            <input type="email" id="register-email" class="form-input w-full px-4 py-3 rounded-xl" placeholder="email@contoh.com" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Password</label>
                            <input type="password" id="register-password" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" class="btn-primary w-full py-3 rounded-xl">Daftar</button>
                        <p class="text-center text-sm text-[#71717a]">
                            Sudah punya akun? <button type="button" onclick="showModal('login')" class="text-yellow-500 hover:underline">Login</button>
                        </p>
                    </form>
                `,
                'add-product': `
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-display text-xl font-bold">Tambah Produk</h3>
                        <button onclick="closeModal()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form onsubmit="saveProduct(event)" class="space-y-4">
                        <input type="hidden" id="product-id" value="">
                        <div>
                            <label class="block text-sm font-medium mb-2">Nama Produk *</label>
                            <input type="text" id="product-name" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Nama produk" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Deskripsi</label>
                            <textarea id="product-description" class="form-input w-full px-4 py-3 rounded-xl resize-none" rows="3" placeholder="Deskripsi produk"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Harga *</label>
                                <input type="number" id="product-price" class="form-input w-full px-4 py-3 rounded-xl" placeholder="0" min="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Stok *</label>
                                <input type="number" id="product-stock" class="form-input w-full px-4 py-3 rounded-xl" placeholder="0" min="0" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Kategori</label>
                            <input type="text" id="product-category" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Kategori">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">URL Gambar</label>
                            <input type="url" id="product-image" class="form-input w-full px-4 py-3 rounded-xl" placeholder="https://...">
                        </div>
                        <button type="submit" class="btn-primary w-full py-3 rounded-xl">Simpan</button>
                    </form>
                `,
                'edit-product': `
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-display text-xl font-bold">Edit Produk</h3>
                        <button onclick="closeModal()" class="p-2 hover:bg-[#27272a] rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form onsubmit="saveProduct(event)" class="space-y-4">
                        <input type="hidden" id="product-id" value="">
                        <div>
                            <label class="block text-sm font-medium mb-2">Nama Produk *</label>
                            <input type="text" id="product-name" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Nama produk" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Deskripsi</label>
                            <textarea id="product-description" class="form-input w-full px-4 py-3 rounded-xl resize-none" rows="3" placeholder="Deskripsi produk"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Harga *</label>
                                <input type="number" id="product-price" class="form-input w-full px-4 py-3 rounded-xl" placeholder="0" min="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Stok *</label>
                                <input type="number" id="product-stock" class="form-input w-full px-4 py-3 rounded-xl" placeholder="0" min="0" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Kategori</label>
                            <input type="text" id="product-category" class="form-input w-full px-4 py-3 rounded-xl" placeholder="Kategori">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">URL Gambar</label>
                            <input type="url" id="product-image" class="form-input w-full px-4 py-3 rounded-xl" placeholder="https://...">
                        </div>
                        <button type="submit" class="btn-primary w-full py-3 rounded-xl">Update</button>
                    </form>
                `
            };
            
            content.innerHTML = modals[type] || '';
            modal.classList.remove('hidden');
        }
        
        function closeModal() {
            document.getElementById('modal-container').classList.add('hidden');
        }
        
        // ============================================
        // UTILITY FUNCTIONS
        // ============================================
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.textContent = message;
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }
        
        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                const cartSidebar = document.getElementById('cart-sidebar');
                if (cartSidebar.classList.contains('open')) {
                    toggleCart();
                }
            }
        });
    </script>
</body>
</html>