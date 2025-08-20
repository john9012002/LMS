<?php
require_once '../includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        if (empty($current_password) || empty($new_password)) {
            throw new Exception("Vui lòng nhập đầy đủ thông tin");
        }
        if (strlen($new_password) < 6) {
            throw new Exception("Mật khẩu mới phải có ít nhất 6 ký tự");
        }

        $stmt = $pdo->prepare("SELECT password FROM students WHERE id = ?");
        $stmt->execute([$_SESSION['student_id']]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!password_verify($current_password, $student['password'])) {
            throw new Exception("Mật khẩu hiện tại không đúng");
        }

        lockResource('students');
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE students SET password = ? WHERE id = ?");
        $stmt->execute([$new_hashed_password, $_SESSION['student_id']]);
        $_SESSION['message'] = "Đổi mật khẩu thành công";
        header('Location: change_password.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
}
?>

<h1>Đổi Mật khẩu</h1>
<form method="POST" onsubmit="return validateForm(this)">
    <input type="password" name="current_password" placeholder="Mật khẩu hiện tại" required>
    <input type="password" name="new_password" placeholder="Mật khẩu mới" required>
    <button type="submit">Đổi mật khẩu</button>
</form>
<p><a href="dashboard.php">Quay lại Dashboard</a></p>

<?php require_once '../includes/footer.php'; ?>