<?php
require_once '../includes/header.php';

$student = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $student_id = filter_input(INPUT_POST, 'student_id', FILTER_SANITIZE_STRING);
        if (empty($student_id)) throw new Exception("Vui lòng nhập mã sinh viên");
        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$student) throw new Exception("Không tìm thấy sinh viên");
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
}
?>

<h1>Tìm Sinh viên</h1>
<form method="POST">
    <input type="text" name="student_id" placeholder="Mã sinh viên" required>
    <button type="submit">Tìm</button>
</form>

<?php if ($student): ?>
<h2>Kết quả</h2>
<table>
    <tr><th>Mã SV</th><td><?php echo htmlspecialchars($student['student_id']); ?></td></tr>
    <tr><th>Tên</th><td><?php echo htmlspecialchars($student['name']); ?></td></tr>
    <tr><th>Email</th><td><?php echo htmlspecialchars($student['email']); ?></td></tr>
</table>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>