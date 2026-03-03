<?php
// ============================================
// API.PHP - Backend API E-Commerce
// ============================================

require_once 'config.php';

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request method and action
 $method = $_SERVER['REQUEST_METHOD'];
 $action = $_GET['action'] ?? '';

// Get JSON input
 $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

// ============================================
// ROUTER
// ============================================
switch ($action) {
    // Authentication
    case 'register':
        handleRegister($input);
        break;
    case 'login':
        handleLogin($input);
        break;
    case 'logout':
        handleLogout();
        break;
    case 'check-auth':
        checkAuth();
        break;
        
    // Products (CRUD)
    case 'products':
        handleProducts($method, $input);
        break;
    case 'product':
        handleProduct($method, $input);
        break;
        
    // Cart
    case 'cart':
        handleCart($method, $input);
        break;
    case 'add-to-cart':
        addToCart($input);
        break;
    case 'update-cart':
        updateCart($input);
        break;
    case 'remove-from-cart':
        removeFromCart($input);
        break;
        
    // Checkout & Transactions
    case 'checkout':
        handleCheckout($input);
        break;
    case 'transactions':
        getTransactions();
        break;
    case 'transaction-detail':
        getTransactionDetail($input);
        break;
        
    default:
        response(['success' => false, 'message' => 'Action tidak valid'], 404);
}

// ============================================
// AUTHENTICATION HANDLERS
// ============================================

function handleRegister($input) {
    global $pdo;
    
    // Validasi input
    $username = sanitize($input['username'] ?? '');
    $email = sanitize($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    // Validasi field wajib
    if (empty($username) || empty($email) || empty($password)) {
        response(['success' => false, 'message' => 'Semua field wajib diisi']);
    }
    
    // Validasi username (hanya alfanumerik dan underscore)
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        response(['success' => false, 'message' => 'Username harus 4-20 karakter (alfanumerik/underscore)']);
    }
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        response(['success' => false, 'message' => 'Format email tidak valid']);
    }
    
    // Validasi password (min 6 karakter)
    if (strlen($password) < 6) {
        response(['success' => false, 'message' => 'Password minimal 6 karakter']);
    }
    
    try {
        // Cek username/email sudah ada
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            response(['success' => false, 'message' => 'Username atau email sudah terdaftar']);
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user baru
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword]);
        
        response([
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login.'
        ]);
        
    } catch (PDOException $e) {
        error_log("Register Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Terjadi kesalahan server']);
    }
}

function handleLogin($input) {
    global $pdo;
    
    $login = sanitize($input['login'] ?? '');
    $password = $input['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        response(['success' => false, 'message' => 'Username/Email dan password wajib diisi']);
    }
    
    try {
        // Cari user by username atau email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($password, $user['password'])) {
            response(['success' => false, 'message' => 'Username/Email atau password salah']);
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        // Generate CSRF token
        generateCSRF();
        
        response([
            'success' => true,
            'message' => 'Login berhasil!',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'csrf_token' => $_SESSION['csrf_token']
        ]);
        
    } catch (PDOException $e) {
        error_log("Login Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Terjadi kesalahan server']);
    }
}

function handleLogout() {
    session_destroy();
    response(['success' => true, 'message' => 'Logout berhasil']);
}

function checkAuth() {
    if (isLoggedIn()) {
        response([
            'success' => true,
            'logged_in' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'],
                'role' => $_SESSION['role']
            ],
            'csrf_token' => $_SESSION['csrf_token'] ?? ''
        ]);
    } else {
        response([
            'success' => true,
            'logged_in' => false
        ]);
    }
}

// ============================================
// PRODUCTS HANDLERS (CRUD)
// ============================================

function handleProducts($method, $input) {
    global $pdo;
    
    if ($method === 'GET') {
        try {
            $category = sanitize($_GET['category'] ?? '');
            $search = sanitize($_GET['search'] ?? '');
            
            $sql = "SELECT * FROM products WHERE stock > 0";
            $params = [];
            
            if ($category) {
                $sql .= " AND category = ?";
                $params[] = $category;
            }
            
            if ($search) {
                $sql .= " AND (name LIKE ? OR description LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            
            $sql .= " ORDER BY created_at DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $products = $stmt->fetchAll();
            
            response([
                'success' => true,
                'products' => $products
            ]);
            
        } catch (PDOException $e) {
            error_log("Get Products Error: " . $e->getMessage());
            response(['success' => false, 'message' => 'Gagal mengambil data produk']);
        }
    }
}

function handleProduct($method, $input) {
    global $pdo;
    
    // CREATE - Admin only
    if ($method === 'POST' && isset($input['action']) && $input['action'] === 'create') {
        if (!isAdmin()) {
            response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }
        createProduct($input);
    }
    
    // UPDATE - Admin only
    if ($method === 'PUT' || ($method === 'POST' && isset($input['action']) && $input['action'] === 'update')) {
        if (!isAdmin()) {
            response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }
        updateProduct($input);
    }
    
    // DELETE - Admin only
    if ($method === 'DELETE' || ($method === 'POST' && isset($input['action']) && $input['action'] === 'delete')) {
        if (!isAdmin()) {
            response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }
        deleteProduct($input);
    }
    
    // GET single product
    if ($method === 'GET') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            getProductById($id);
        }
    }
}

function createProduct($input) {
    global $pdo;
    
    $name = sanitize($input['name'] ?? '');
    $description = sanitize($input['description'] ?? '');
    $price = (float)($input['price'] ?? 0);
    $stock = (int)($input['stock'] ?? 0);
    $image = sanitize($input['image'] ?? 'https://placehold.co/300x300/0f172a/eab308?text=Product');
    $category = sanitize($input['category'] ?? 'Umum');
    
    // Validasi
    if (empty($name)) {
        response(['success' => false, 'message' => 'Nama produk wajib diisi']);
    }
    if ($price <= 0) {
        response(['success' => false, 'message' => 'Harga harus lebih dari 0']);
    }
    if ($stock < 0) {
        response(['success' => false, 'message' => 'Stok tidak boleh negatif']);
    }
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, description, price, stock, image, category) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $description, $price, $stock, $image, $category]);
        
        response([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'product_id' => $pdo->lastInsertId()
        ]);
        
    } catch (PDOException $e) {
        error_log("Create Product Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal menambahkan produk']);
    }
}

function updateProduct($input) {
    global $pdo;
    
    $id = (int)($input['id'] ?? 0);
    $name = sanitize($input['name'] ?? '');
    $description = sanitize($input['description'] ?? '');
    $price = (float)($input['price'] ?? 0);
    $stock = (int)($input['stock'] ?? 0);
    $image = sanitize($input['image'] ?? '');
    $category = sanitize($input['category'] ?? '');
    
    if ($id <= 0) {
        response(['success' => false, 'message' => 'ID produk tidak valid']);
    }
    
    try {
        // Cek produk ada
        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            response(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
        // Build update query
        $updates = [];
        $params = [];
        
        if (!empty($name)) { $updates[] = "name = ?"; $params[] = $name; }
        if (!empty($description)) { $updates[] = "description = ?"; $params[] = $description; }
        if ($price > 0) { $updates[] = "price = ?"; $params[] = $price; }
        if ($stock >= 0) { $updates[] = "stock = ?"; $params[] = $stock; }
        if (!empty($image)) { $updates[] = "image = ?"; $params[] = $image; }
        if (!empty($category)) { $updates[] = "category = ?"; $params[] = $category; }
        
        if (empty($updates)) {
            response(['success' => false, 'message' => 'Tidak ada data yang diupdate']);
        }
        
        $params[] = $id;
        $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        response(['success' => true, 'message' => 'Produk berhasil diupdate']);
        
    } catch (PDOException $e) {
        error_log("Update Product Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengupdate produk']);
    }
}

function deleteProduct($input) {
    global $pdo;
    
    $id = (int)($input['id'] ?? 0);
    
    if ($id <= 0) {
        response(['success' => false, 'message' => 'ID produk tidak valid']);
    }
    
    try {
        // Cek produk ada di cart
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE product_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            // Hapus dari cart dulu
            $stmt = $pdo->prepare("DELETE FROM cart WHERE product_id = ?");
            $stmt->execute([$id]);
        }
        
        // Hapus produk
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            response(['success' => true, 'message' => 'Produk berhasil dihapus']);
        } else {
            response(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
    } catch (PDOException $e) {
        error_log("Delete Product Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal menghapus produk']);
    }
}

function getProductById($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if ($product) {
            response(['success' => true, 'product' => $product]);
        } else {
            response(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
    } catch (PDOException $e) {
        error_log("Get Product Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengambil data produk']);
    }
}

// ============================================
// CART HANDLERS
// ============================================

function handleCart($method, $input) {
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    getCart();
}

function getCart() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, p.name, p.price, p.image, p.stock, p.description,
                   (c.quantity * p.price) as subtotal
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $items = $stmt->fetchAll();
        
        // Hitung total
        $total = array_sum(array_column($items, 'subtotal'));
        
        response([
            'success' => true,
            'cart' => $items,
            'total' => $total,
            'total_items' => count($items)
        ]);
        
    } catch (PDOException $e) {
        error_log("Get Cart Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengambil data keranjang']);
    }
}

function addToCart($input) {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    $productId = (int)($input['product_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 1);
    
    if ($productId <= 0) {
        response(['success' => false, 'message' => 'Produk tidak valid']);
    }
    
    if ($quantity <= 0) {
        response(['success' => false, 'message' => 'Jumlah harus lebih dari 0']);
    }
    
    try {
        // Cek produk ada dan stok cukup
        $stmt = $pdo->prepare("SELECT id, name, stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            response(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
        // Cek jumlah di cart sekarang
        $stmt = $pdo->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $productId]);
        $currentCart = $stmt->fetch();
        $currentQty = $currentCart ? $currentCart['quantity'] : 0;
        
        // Validasi stok
        if (($currentQty + $quantity) > $product['stock']) {
            response([
                'success' => false, 
                'message' => "Stok tidak mencukupi. Tersedia: {$product['stock']}, Di keranjang: {$currentQty}"
            ]);
        }
        
        // Insert atau update cart
        if ($currentCart) {
            $stmt = $pdo->prepare("
                UPDATE cart SET quantity = quantity + ? 
                WHERE user_id = ? AND product_id = ?
            ");
            $stmt->execute([$quantity, $_SESSION['user_id'], $productId]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO cart (user_id, product_id, quantity) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$_SESSION['user_id'], $productId, $quantity]);
        }
        
        response(['success' => true, 'message' => 'Produk ditambahkan ke keranjang']);
        
    } catch (PDOException $e) {
        error_log("Add to Cart Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal menambahkan ke keranjang']);
    }
}

function updateCart($input) {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    $productId = (int)($input['product_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 0);
    
    if ($productId <= 0) {
        response(['success' => false, 'message' => 'Produk tidak valid']);
    }
    
    try {
        // Jika quantity 0, hapus dari cart
        if ($quantity <= 0) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$_SESSION['user_id'], $productId]);
            response(['success' => true, 'message' => 'Produk dihapus dari keranjang']);
        }
        
        // Cek stok
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            response(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
        if ($quantity > $product['stock']) {
            response(['success' => false, 'message' => "Stok tidak mencukupi. Tersedia: {$product['stock']}"]);
        }
        
        // Update cart
        $stmt = $pdo->prepare("
            UPDATE cart SET quantity = ? 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$quantity, $_SESSION['user_id'], $productId]);
        
        response(['success' => true, 'message' => 'Keranjang diupdate']);
        
    } catch (PDOException $e) {
        error_log("Update Cart Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengupdate keranjang']);
    }
}

function removeFromCart($input) {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    $productId = (int)($input['product_id'] ?? 0);
    
    if ($productId <= 0) {
        response(['success' => false, 'message' => 'Produk tidak valid']);
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $productId]);
        
        response(['success' => true, 'message' => 'Produk dihapus dari keranjang']);
        
    } catch (PDOException $e) {
        error_log("Remove from Cart Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal menghapus dari keranjang']);
    }
}

// ============================================
// CHECKOUT & TRANSACTIONS HANDLERS
// ============================================

function handleCheckout($input) {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    $paymentMethod = sanitize($input['payment_method'] ?? 'cash');
    $notes = sanitize($input['notes'] ?? '');
    
    try {
        $pdo->beginTransaction();
        
        // =====================================
        // MENCEGAH DOUBLE ORDER
        // =====================================
        // 1. Lock row user untuk mencegah concurrent checkout
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? FOR UPDATE");
        $stmt->execute([$_SESSION['user_id']]);
        
        // 2. Cek apakah ada checkout dalam proses (pending) dalam 5 menit terakhir
        $stmt = $pdo->prepare("
            SELECT id FROM transactions 
            WHERE user_id = ? AND status = 'pending' 
            AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
        ");
        $stmt->execute([$_SESSION['user_id']]);
        
        if ($stmt->fetch()) {
            $pdo->rollBack();
            response([
                'success' => false, 
                'message' => 'Anda memiliki transaksi yang sedang diproses. Silakan tunggu atau batalkan transaksi sebelumnya.'
            ]);
        }
        
        // Ambil item dari cart dengan lock
        $stmt = $pdo->prepare("
            SELECT c.*, p.name, p.price, p.stock 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?
            FOR UPDATE
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $cartItems = $stmt->fetchAll();
        
        if (empty($cartItems)) {
            $pdo->rollBack();
            response(['success' => false, 'message' => 'Keranjang kosong']);
        }
        
        // Validasi stok sekali lagi
        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['stock']) {
                $pdo->rollBack();
                response([
                    'success' => false, 
                    'message' => "Stok {$item['name']} tidak mencukupi. Tersedia: {$item['stock']}"
                ]);
            }
        }
        
        // Hitung total
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item['quantity'] * $item['price'];
        }
        
        // Generate invoice number
        $invoiceNumber = generateInvoice();
        
        // Insert transaksi
        $stmt = $pdo->prepare("
            INSERT INTO transactions (invoice_number, user_id, total_amount, payment_method, notes, status) 
            VALUES (?, ?, ?, ?, ?, 'paid')
        ");
        $stmt->execute([$invoiceNumber, $_SESSION['user_id'], $totalAmount, $paymentMethod, $notes]);
        $transactionId = $pdo->lastInsertId();
        
        // Insert transaction items
        $stmt = $pdo->prepare("
            INSERT INTO transaction_items (transaction_id, product_id, product_name, price, quantity, subtotal) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($cartItems as $item) {
            $subtotal = $item['quantity'] * $item['price'];
            $stmt->execute([
                $transactionId,
                $item['product_id'],
                $item['name'],
                $item['price'],
                $item['quantity'],
                $subtotal
            ]);
            
            // Update stok produk
            $updateStock = $pdo->prepare("
                UPDATE products SET stock = stock - ? WHERE id = ?
            ");
            $updateStock->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Hapus cart
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        
        $pdo->commit();
        
        response([
            'success' => true,
            'message' => 'Checkout berhasil!',
            'transaction' => [
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount,
                'transaction_id' => $transactionId
            ]
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Checkout Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal memproses checkout. Silakan coba lagi.']);
    }
}

function getTransactions() {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    try {
        if (isAdmin()) {
            // Admin lihat semua transaksi
            $stmt = $pdo->prepare("
                SELECT t.*, u.username, u.email 
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                ORDER BY t.created_at DESC
            ");
        } else {
            // User lihat transaksinya sendiri
            $stmt = $pdo->prepare("
                SELECT * FROM transactions 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            $stmt->execute([$_SESSION['user_id']]);
        }
        
        $transactions = $stmt->fetchAll();
        
        response([
            'success' => true,
            'transactions' => $transactions
        ]);
        
    } catch (PDOException $e) {
        error_log("Get Transactions Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengambil data transaksi']);
    }
}

function getTransactionDetail($input) {
    global $pdo;
    
    if (!isLoggedIn()) {
        response(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
    }
    
    $transactionId = (int)($input['transaction_id'] ?? 0);
    
    if ($transactionId <= 0) {
        response(['success' => false, 'message' => 'ID transaksi tidak valid']);
    }
    
    try {
        // Get transaction
        if (isAdmin()) {
            $stmt = $pdo->prepare("
                SELECT t.*, u.username, u.email 
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                WHERE t.id = ?
            ");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
        }
        
        $stmt->execute(isAdmin() ? [$transactionId] : [$transactionId, $_SESSION['user_id']]);
        $transaction = $stmt->fetch();
        
        if (!$transaction) {
            response(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
        }
        
        // Get items
        $stmt = $pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = ?");
        $stmt->execute([$transactionId]);
        $items = $stmt->fetchAll();
        
        response([
            'success' => true,
            'transaction' => $transaction,
            'items' => $items
        ]);
        
    } catch (PDOException $e) {
        error_log("Get Transaction Detail Error: " . $e->getMessage());
        response(['success' => false, 'message' => 'Gagal mengambil detail transaksi']);
    }
}
?>