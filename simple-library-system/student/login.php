<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_STRING);
        $password = $_POST['password'];
        if (empty($student_id) || empty($password)) {
            throw new Exception("Vui lòng nhập đầy đủ thông tin");
        }
        $stmt = $pdo->prepare("SELECT id, password FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            header('Location: dashboard.php');
            exit;
        }
        throw new Exception("Mã sinh viên hoặc mật khẩu không đúng");
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
}
?>

<h1>Đăng nhập Sinh viên</h1>
<form method="POST" onsubmit="return validateForm(this)">
    <input type="text" name="student_id" placeholder="Mã sinh viên" required>
    <input type="password" name="password" placeholder="Mật khẩu" required>
    <button type="submit">Đăng nhập</button>
</form>
<p><a href="register.php">Chưa có tài khoản? Đăng ký</a> | <a href="recover_password.php">Quên mật khẩu?</a></p>

<?php require_once '../includes/footer.php'; ?>