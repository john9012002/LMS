<?php
session_start();
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if ($pdo === null) {
            throw new Exception("Không thể kết nối database");
        }

        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $password = $_POST['password'];
        $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);

        if (empty($username) || empty($password) || empty($role)) {
            throw new Exception("Vui lòng nhập đầy đủ thông tin");
        }

        if ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT id, password FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                error_log("Đăng nhập admin thành công: admin_id = " . $user['id']);
                header('Location: admin/dashboard.php');
                exit;
            }
        } elseif ($role === 'student') {
            $stmt = $pdo->prepare("SELECT id, password FROM students WHERE student_id = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            error_log("Kiểm tra student: student_id=$username, user=" . json_encode($user));
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['student_id'] = $user['id'];
                error_log("Đăng nhập student thành công: student_id = " . $user['id']);
                header('Location: student/dashboard.php');
                exit;
            }
        }
        throw new Exception("Thông tin đăng nhập không đúng");
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log("Lỗi đăng nhập: " . $e->getMessage());
    }
} else {
    error_log("Không phải yêu cầu POST: " . $_SERVER['REQUEST_METHOD']);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>
    <div class="container">
        <h1>Đăng nhập</h1>
        <?php if (isset($error)): ?>
            <p class="message error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" onsubmit="return validateForm(this)">
            <input type="text" name="username" placeholder="Tên đăng nhập/Mã SV" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <select name="role" required>
                <option value="">Chọn vai trò</option>
                <option value="admin">Admin</option>
                <option value="student">Sinh viên</option>
            </select>
            <button type="submit">Đăng nhập</button>
        </form>
        <p><a href="student/register.php">Đăng ký sinh viên</a> | <a href="student/recover_password.php">Quên mật khẩu</a></p>
    </div>
</body>
</html>