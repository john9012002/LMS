<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

$bookManager = null;
$books = [];
$authors = [];

try {
    if ($pdo !== null) {
        $bookManager = new BookManager($pdo);
        $books = $bookManager->getSortedBooks();
        $stmt = $pdo->prepare("SELECT a.id, a.name, b.title 
                              FROM authors a 
                              JOIN book_authors ba ON a.id = ba.author_id 
                              JOIN books b ON ba.book_id = b.id");
        $stmt->execute();
        $authors = $stmt->fetchAll();
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Lỗi: " . $e->getMessage();
}
?>

<h1>Admin Dashboard</h1>
<p>Tổng số sách: <?php echo count($books); ?></p>
<h2>Danh sách tác giả và sách</h2>
<ul>
    <?php foreach ($authors as $author): ?>
        <li><?php echo htmlspecialchars($author['name']) . ' - ' . htmlspecialchars($author['title']); ?></li>
    <?php endforeach; ?>
    <?php if (empty($authors)): ?>
        <p>Chưa có thông tin tác giả.</p>
    <?php endif; ?>
</ul>
<p><a href="manage_books.php">Quản lý Sách</a></p>

<?php require_once '../includes/footer.php'; ?>