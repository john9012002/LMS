<?php
require_once '../includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        throw new Exception("Không tìm thấy thông tin sinh viên");
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        if (empty($name) || empty($email)) {
            throw new Exception("Vui lòng điền đầy đủ thông tin");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email không hợp lệ");
        }
        lockResource('students');
        $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, profile_updated_at = NOW() WHERE id = ?");
        $stmt->execute([$name, $email, $_SESSION['student_id']]);
        $_SESSION['message'] = "Cập nhật hồ sơ thành công";
        header('Location: profile.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Lỗi: " . $e->getMessage();
}
?>

<h1>Cập nhật Hồ sơ</h1>
<form method="POST" onsubmit="return validateForm(this)">
    <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" placeholder="Họ và tên" required>
    <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" placeholder="Email" required>
    <button type="submit">Cập nhật</button>
</form>
<p><a href="dashboard.php">Quay lại Dashboard</a></p>

<?php require_once '../includes/footer.php'; ?>