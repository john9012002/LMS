<?php
require_once '../includes/header.php';

$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);

// Lambda filter: Lọc sinh viên có email hợp lệ
$validStudents = array_filter($students, function($student) {
    return filter_var($student['email'], FILTER_VALIDATE_EMAIL);
});
?>

<h1>Danh sách Sinh viên</h1>
<table>
    <tr>
        <th>Mã SV</th>
        <th>Tên</th>
        <th>Email</th>
    </tr>
    <?php foreach ($validStudents as $student): ?>
    <tr>
        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
        <td><?php echo htmlspecialchars($student['name']); ?></td>
        <td><?php echo htmlspecialchars($student['email']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>