<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        if (empty($current_password) || empty($new_password)) throw new Exception("Vui lòng nhập đầy đủ thông tin");
        
        $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!password_verify($current_password, $admin['password'])) {
            throw new Exception("Mật khẩu hiện tại không đúng");
        }
        
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $stmt->execute([$new_hashed_password, $_SESSION['admin_id']]);
        $_SESSION['message'] = "Đổi mật khẩu thành công";
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
    header('Location: change_password.php');
    exit;
}
?>

<h1>Đổi Mật khẩu</h1>
<form method="POST">
    <input type="password" name="current_password" placeholder="Mật khẩu hiện tại" required>
    <input type="password" name="new_password" placeholder="Mật khẩu mới" required>
    <button type="submit">Đổi mật khẩu</button>
</form>

<?php require_once '../includes/footer.php'; ?>