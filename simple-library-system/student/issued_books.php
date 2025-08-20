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

    // Lambda: Đếm sách đang mượn
    $stmt = $pdo->prepare("SELECT * FROM issued_books WHERE student_id = ? AND returned_at IS NULL");
    $stmt->execute([$_SESSION['student_id']]);
    $issued_books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $borrowed_count = count(array_filter($issued_books, function($book) { // Lambda
        return is_null($book['returned_at']);
    }));
} catch (Exception $e) {
    $_SESSION['message'] = "Lỗi: " . $e->getMessage();
}
?>

<h1>Chào mừng, <?php echo htmlspecialchars($student['name']); ?></h1>
<p><strong>Mã sinh viên:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
<p><strong>Số sách đang mượn:</strong> <?php echo $borrowed_count; ?></p>
<p>
    <a href="profile.php">Cập nhật hồ sơ</a> | 
    <a href="issued_books.php">Xem sách mượn</a> | 
    <a href="change_password.php">Đổi mật khẩu</a> | 
    <a href="../logout.php">Đăng xuất</a>
</p>

<?php require_once '../includes/footer.php'; ?>