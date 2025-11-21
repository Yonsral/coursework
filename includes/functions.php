<?php
// includes/functions.php
// Tệp chứa các hàm tiện ích (utility functions) dùng chung toàn dự án

// --- Khởi tạo session ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*-------------------------------------------
| 1️⃣ Kiểm tra trạng thái đăng nhập
-------------------------------------------*/
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/*-------------------------------------------
| 2️⃣ Kiểm tra quyền admin
-------------------------------------------*/
function is_admin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/*-------------------------------------------
| 3️⃣ Bắt buộc đăng nhập để truy cập trang
-------------------------------------------*/
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

/*-------------------------------------------
| 4️⃣ Bắt buộc quyền admin để truy cập trang
-------------------------------------------*/
function require_admin(): void {
    if (!is_logged_in() || !is_admin()) {
        http_response_code(403);
        echo "<h3 style='color:red;text-align:center;margin-top:50px;'>⛔ Access Denied. Admins only.</h3>";
        exit;
    }
}

/*-------------------------------------------
| 5️⃣ Sinh token CSRF (bảo vệ form)
-------------------------------------------*/
function generate_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/*-------------------------------------------
| 6️⃣ Kiểm tra token CSRF khi submit form
-------------------------------------------*/
function check_csrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/*-------------------------------------------
| 7️⃣ Escape dữ liệu khi hiển thị HTML
-------------------------------------------*/
function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/*-------------------------------------------
| 8️⃣ Thông báo flash message (tùy chọn)
-------------------------------------------*/
function set_flash(string $type, string $message): void {
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string {
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

/*-------------------------------------------
| 9️⃣ Redirect nhanh (tùy chọn)
-------------------------------------------*/
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - USER MANAGEMENT
-------------------------------------------*/

/**
 * Lấy tất cả người dùng
 */
function get_all_users() {
    global $pdo;
    return $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
}

/**
 * Lấy người dùng theo ID
 */
function get_user_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Xóa người dùng theo ID
 */
function delete_user($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    return $stmt->execute([$id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - POST MANAGEMENT
-------------------------------------------*/

/**
 * Lấy tất cả bài đăng (kèm thông tin user và module)
 */
function get_all_posts() {
    global $pdo;
    return $pdo->query("
        SELECT p.*, u.username, m.module_name 
        FROM posts p 
        JOIN users u ON p.user_id=u.user_id 
        JOIN modules m ON p.module_id=m.module_id 
        ORDER BY p.created_at DESC
    ")->fetchAll();
}

/**
 * Lấy bài đăng theo ID
 */
function get_post_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE post_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Xóa bài đăng theo ID (kèm xóa file ảnh nếu có)
 */
function delete_post($id) {
    global $pdo;
    // Lấy thông tin ảnh
    $stmt = $pdo->prepare("SELECT image_path FROM posts WHERE post_id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    
    // Xóa file ảnh nếu tồn tại
    if ($row && $row['image_path'] && file_exists(__DIR__ . '/../' . $row['image_path'])) {
        @unlink(__DIR__ . '/../' . $row['image_path']);
    }
    
    // Xóa bài đăng từ DB
    $stmt = $pdo->prepare("DELETE FROM posts WHERE post_id = ?");
    return $stmt->execute([$id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - COMMENT MANAGEMENT
-------------------------------------------*/

/**
 * Lấy tất cả bình luận (kèm thông tin user và post)
 */
function get_all_comments() {
    global $pdo;
    return $pdo->query("
        SELECT c.*, u.username, p.title 
        FROM comments c 
        JOIN users u ON c.user_id=u.user_id 
        JOIN posts p ON c.post_id=p.post_id 
        ORDER BY c.created_at DESC
    ")->fetchAll();
}

/**
 * Lấy bình luận theo ID
 */
function get_comment_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM comments WHERE comment_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Xóa bình luận theo ID
 */
function delete_comment($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM comments WHERE comment_id = ?");
    return $stmt->execute([$id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - CONTACT MANAGEMENT
-------------------------------------------*/

/**
 * Lấy tất cả tin nhắn liên hệ
 */
function get_all_contact_messages() {
    global $pdo;
    return $pdo->query("SELECT * FROM contact_messages ORDER BY sent_at DESC")->fetchAll();
}

/**
 * Lấy tin nhắn liên hệ theo ID
 */
function get_contact_message_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE message_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Xóa tin nhắn liên hệ theo ID
 */
function delete_contact_message($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE message_id = ?");
    return $stmt->execute([$id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - MODULE MANAGEMENT
-------------------------------------------*/

/**
 * Lấy tất cả modules
 */
function get_all_modules() {
    global $pdo;
    return $pdo->query("SELECT * FROM modules ORDER BY module_name")->fetchAll();
}

/**
 * Lấy module theo ID
 */
function get_module_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE module_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Thêm module mới
 */
function create_module($name) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO modules (module_name) VALUES (?)");
    return $stmt->execute([$name]);
}

/**
 * Xóa module theo ID
 */
function delete_module($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM modules WHERE module_id = ?");
    return $stmt->execute([$id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - POST QUERIES
-------------------------------------------*/

/**
 * Tìm kiếm bài viết theo keyword và module
 */
function search_posts($keyword = '', $module_id = '') {
    global $pdo;
    $where = [];
    $params = [];
    
    if ($keyword !== '') {
        $where[] = "(p.title LIKE ? OR p.content LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
    }
    if ($module_id !== '') {
        $where[] = "p.module_id = ?";
        $params[] = $module_id;
    }
    
    $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $sql = "SELECT p.*, u.username, m.module_name 
            FROM posts p 
            JOIN users u ON p.user_id = u.user_id
            JOIN modules m ON p.module_id = m.module_id
            $where_sql
            ORDER BY p.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Lấy chi tiết bài viết (kèm user và module)
 */
function get_post_detail($id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.username, m.module_name 
        FROM posts p 
        JOIN users u ON p.user_id=u.user_id 
        JOIN modules m ON p.module_id=m.module_id 
        WHERE p.post_id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Tạo bài viết mới
 */
function create_post($title, $content, $image_path, $user_id, $module_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, image_path, user_id, module_id) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$title, $content, $image_path, $user_id, $module_id]);
}

/**
 * Cập nhật bài viết
 */
function update_post($id, $title, $content, $image_path, $module_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image_path=?, module_id=? WHERE post_id=?");
    return $stmt->execute([$title, $content, $image_path, $module_id, $id]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - COMMENT QUERIES
-------------------------------------------*/

/**
 * Lấy tất cả bình luận của một bài viết
 */
function get_post_comments($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.*, u.username 
        FROM comments c 
        JOIN users u ON c.user_id = u.user_id 
        WHERE c.post_id = ? 
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$post_id]);
    return $stmt->fetchAll();
}

/**
 * Thêm bình luận mới
 */
function create_comment($post_id, $user_id, $comment_text) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment_text) VALUES (?, ?, ?)");
    return $stmt->execute([$post_id, $user_id, $comment_text]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - USER AUTHENTICATION
-------------------------------------------*/

/**
 * Lấy người dùng theo email
 */
function get_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

/**
 * Đăng ký người dùng mới
 */
function register_user($username, $email, $password_hash) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    return $stmt->execute([$username, $email, $password_hash]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - CONTACT QUERIES
-------------------------------------------*/

/**
 * Thêm tin nhắn liên hệ mới
 */
function create_contact_message($name, $email, $message) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name,email,message) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $email, $message]);
}

/*-------------------------------------------
| 🔟 DATABASE FUNCTIONS - DASHBOARD STATS
-------------------------------------------*/

/**
 * Lấy tổng số người dùng
 */
function count_users() {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
}

/**
 * Lấy tổng số bài viết
 */
function count_posts() {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
}

/**
 * Lấy tổng số modules
 */
function count_modules() {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();
}

/**
 * Lấy tổng số tin nhắn liên hệ
 */
function count_contact_messages() {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
}

