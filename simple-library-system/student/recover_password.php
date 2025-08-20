<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        if (empty($email)) {
            throw new Exception("Vui lòng nhập email");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email không hợp lệ");
        }

        $stmt = $pdo->prepare("SELECT id, student_id FROM students WHERE email = ?");
        $stmt->execute([$email]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$student) {
            throw new Exception("Email không tồn tại");
        }

        // Simulate gửi email reset password (thực tế cần PHPMailer hoặc mail server)
        $reset_token = bin2hex(random_bytes(16)); // Tạo token ngẫu nhiên
        // Lưu token vào DB hoặc gửi qua email (giả lập)
        $_SESSION['message'] = "Link khôi phục mật khẩu đã được gửi đến $email (giả lập). Token: $reset_token";
        // Thực tế: Gửi email với link dạng: reset_password.php?token=$reset_token
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
}
?>

<h1>Khôi phục Mật khẩu</h1>
<form method="POST" onsubmit="return validateForm(this)">
    <input type="email" name="email" placeholder="Nhập email của bạn" required>
    <button type="submit">Gửi link khôi phục</button>
</form>
<p><a href="login.php">Quay lại Đăng nhập</a></p>

<?php require_once '../includes/footer.php'; ?>