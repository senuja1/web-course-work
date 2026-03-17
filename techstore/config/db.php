<?php
// ============================================================
// TechStore.lk - Database Configuration
// /config/db.php
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'techstore_db');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'TechStore.lk');

/* Main site URLs */
define('SITE_URL', 'http://localhost/TECHSTORE/techstore');
define('ADMIN_URL', 'http://localhost/TECHSTORE/admin');

/* Image storage paths */
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/TECHSTORE/uploads/products/');
define('UPLOAD_URL', 'http://localhost/TECHSTORE/uploads/products/');

/* Default image */
define('DEFAULT_IMAGE', 'http://localhost/TECHSTORE/uploads/products/default.jpg');

define('SHIPPING_FEE', 350.00);
define('TAX_RATE', 0.00);

// ============================================================
// PDO Database Connection (Singleton)
// ============================================================

class Database {

    private static $instance = null;
    private $pdo;

    private function __construct() {

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        } catch (PDOException $e) {

            die("<h2>Database Connection Failed</h2>" . $e->getMessage());

        }
    }

    public static function getInstance(){

        if(self::$instance === null){

            self::$instance = new self();

        }

        return self::$instance;
    }

    public function getConnection(){

        return $this->pdo;

    }
}


// ============================================================
// Helper Functions
// ============================================================

function db(){

    return Database::getInstance()->getConnection();

}

function formatPrice($price){

    return 'Rs. ' . number_format($price,2);

}

function sanitize($input){

    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');

}

function generateOrderNumber(){

    return 'TS' . date('Ymd') . strtoupper(substr(uniqid(), -6));

}

function generateSlug($text){

    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/','',$text);
    $text = preg_replace('/[\s-]+/','-',$text);

    return trim($text,'-');

}


/* Product image loader */

function getProductImage($image){

    if($image && file_exists(UPLOAD_PATH . $image)){

        return UPLOAD_URL . $image;

    }

    return DEFAULT_IMAGE;

}


function getCartCount($userId){

    $pdo = db();

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=?");

    $stmt->execute([$userId]);

    return (int)$stmt->fetchColumn();

}


function isLoggedIn(){

    return isset($_SESSION['user_id']);

}

function isAdminLoggedIn(){

    return isset($_SESSION['admin_id']);

}


function requireAdminLogin(){

    if(!isAdminLoggedIn()){

        header("Location: ".ADMIN_URL."/login.php");

        exit();

    }

}


function redirect($url){

    header("Location: $url");

    exit();

}


function setFlash($type,$message){

    $_SESSION['flash']=[

        'type'=>$type,

        'message'=>$message

    ];

}


function getFlash(){

    if(isset($_SESSION['flash'])){

        $flash=$_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;

    }

    return null;

}


/* Category loader */

function getCategories(){

    $pdo = db();

    $stmt = $pdo->query("SELECT * FROM categories WHERE is_active=1 ORDER BY name");

    return $stmt->fetchAll();

}


/* Featured products */

function getFeaturedProducts($limit=8){

    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT p.*,c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id=c.id
        WHERE p.is_featured=1
        ORDER BY p.created_at DESC
        LIMIT ?
    ");

    $stmt->execute([$limit]);

    return $stmt->fetchAll();

}


/* Product badge */

function getBadge($product){

    if($product['sale_price']){

        $discount = round((1-$product['sale_price']/$product['price'])*100);

        return "<span class='badge badge-sale'>-{$discount}%</span>";

    }

    if($product['is_featured']){

        return "<span class='badge badge-featured'>Featured</span>";

    }

    if($product['stock'] <=5 && $product['stock']>0){

        return "<span class='badge badge-low'>Low Stock</span>";

    }

    return '';

}