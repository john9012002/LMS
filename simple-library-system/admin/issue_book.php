<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        lockResource('issued_books');
        if (isset($_POST['issue_book'])) {
            $student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
            $book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
            if (!$student_id || !$book_id) throw new Exception("Dữ liệu không hợp lệ");
            
            // Kiểm tra số lượng sách
            $stmt = $pdo->prepare("SELECT quantity FROM books WHERE id = ?");
            $stmt->execute([$book_id]);
            $quantity = $stmt->fetchColumn();
            if ($quantity <= 0) throw new Exception("Sách đã hết");
            
            // Callback để xử lý mượn sách
            processIssueBook($book_id, $student_id, function($success) use ($pdo, $book_id, $student_id) {
                if ($success) {
                    $stmt = $pdo->prepare("INSERT INTO issued_books (student_id, book_id, issue_date) VALUES (?, ?, CURDATE())");
                    $stmt->execute([$student_id, $book_id]);
                    $pdo->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?")->execute([$book_id]);
                }
            });
            $_SESSION['message'] = "Mượn sách thành công";
        } elseif (isset($_POST['return_book'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception("ID không hợp lệ");
            $stmt = $pdo->prepare("UPDATE issued_books SET returned_at = NOW() WHERE id = ?");
            $stmt->execute([$id]);
            $stmt = $pdo->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = (SELECT book_id FROM issued_books WHERE id = ?)");
            $stmt->execute([$id]);
            $_SESSION['message'] = "Trả sách thành công";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
    header('Location: issue_book.php');
    exit;
}

$issued_books = $pdo->query("SELECT ib.*, b.title, s.student_id AS student_code FROM issued_books ib 
                             JOIN books b ON ib.book_id = b.id 
                             JOIN students s ON ib.student_id = s.id 
                             WHERE ib.returned_at IS NULL")->fetchAll(PDO::FETCH_ASSOC);
$books = $pdo->query("SELECT * FROM books WHERE quantity > 0")->fetchAll(PDO::FETCH_ASSOC);
$students = $pdo->query("SELECT id, student_id FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Mượn/Trả Sách</h1>

<h2>Mượn Sách</h2>
<form method="POST">
    <select name="student_id" required>
        <option value="">Chọn sinh viên</option>
        <?php foreach ($students as $student): ?>
        <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['student_id']); ?></option>
        <?php endforeach; ?>
    </select>
    <select name="book_id" required>
        <option value="">Chọn sách</option>
        <?php foreach ($books as $book): ?>
        <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title']); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" name="issue_book">Mượn</button>
</form>

<h2>Sách đang mượn</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Sinh viên</th>
        <th>Sách</th>
        <th>Ngày mượn</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($issued_books as $issue): ?>
    <tr>
        <td><?php echo $issue['id']; ?></td>
        <td><?php echo htmlspecialchars($issue['student_code']); ?></td>
        <td><?php echo htmlspecialchars($issue['title']); ?></td>
        <td><?php echo $issue['issue_date']; ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $issue['id']; ?>">
                <button type="submit" name="return_book">Trả</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>