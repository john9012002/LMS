<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        if (empty($name) || empty($email) || empty($password)) {
            throw new Exception("Vui lòng điền đầy đủ thông tin");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email không hợp lệ");
        }
        if (strlen($password) < 6) {
            throw new Exception("Mật khẩu phải có ít nhất 6 ký tự");
        }

        // Tạo student_id duy nhất
        lockResource('students'); // Simulated mutex lock
        $student_id = generateStudentID();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        while ($stmt->fetchColumn() > 0) {
            $student_id = generateStudentID(); // Thử lại nếu trùng
            $stmt->execute([$student_id]);
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO students (student_id, name, email, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$student_id, $name, $email, $hashed_password]);
        $_SESSION['message'] = "Đăng ký thành công! Mã sinh viên: $student_id";
        header('Location: login.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
}
?>

<h1>Đăng ký Sinh viên</h1>
<form method="POST" onsubmit="return validateForm(this)">
    <input type="text" name="name" placeholder="Họ và tên" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mật khẩu (tối thiểu 6 ký tự)" required>
    <button type="submit">Đăng ký</button>
</form>
<p><a href="login.php">Đã có tài khoản? Đăng nhập</a></p>

<?php require_once '../includes/footer.php'; ?>