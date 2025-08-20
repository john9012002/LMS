<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['student_id'])) {
    error_log("Session student_id không tồn tại");
    header('Location: ../index.php');
    exit;
}

$bookManager = null;
$issued_books = [];

try {
    error_log("Kiểm tra $pdo: " . ($pdo !== null ? 'không null' : 'null'));
    if ($pdo !== null) {
        $bookManager = new BookManager($pdo);
        $stmt = $pdo->prepare("SELECT b.title, ib.issued_date FROM issued_books ib JOIN books b ON ib.book_id = b.id WHERE ib.student_id = ? AND ib.returned_at IS NULL");
        $stmt->execute([$_SESSION['student_id']]);
        $issued_books = $stmt->fetchAll();
        error_log("Số sách đang mượn: " . count($issued_books));
        var_dump($_SESSION, $issued_books); exit; // Debug tại đây
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    error_log("Lỗi student dashboard: " . $e->getMessage());
}
?>

<h1>Student Dashboard</h1>
<h2>Sách đang mượn</h2>
<ul>
    <?php foreach ($issued_books as $book): ?>
        <li><?php echo htmlspecialchars($book['title']) . ' - Ngày mượn: ' . $book['issued_date']; ?></li>
    <?php endforeach; ?>
    <?php if (empty($issued_books)): ?>
        <p>Không có sách nào đang mượn.</p>
    <?php endif; ?>
</ul>
<p><a href="issued_books.php">Xem lịch sử mượn sách</a></p>

<?php require_once '../includes/footer.php'; ?>