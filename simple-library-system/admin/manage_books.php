<?php
require_once '../includes/header.php';
$bookMgr = new BookManager($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        lockResource('books');
        if (isset($_POST['add_book'])) {
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
            $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
            $author_id = filter_input(INPUT_POST, 'author_id', FILTER_VALIDATE_INT);
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
            if (!$title || !$category_id || !$author_id || !$quantity) throw new Exception("Dữ liệu không hợp lệ");
            $bookMgr->addBook($title, $category_id, $author_id, $quantity);
            $_SESSION['message'] = "Thêm sách thành công";
        } elseif (isset($_POST['update_book'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
            if (!$id || !$title || !$quantity) throw new Exception("Dữ liệu không hợp lệ");
            $stmt = $pdo->prepare("UPDATE books SET title = ?, quantity = ? WHERE id = ?");
            $stmt->execute([$title, $quantity, $id]);
            $_SESSION['message'] = "Cập nhật sách thành công";
        } elseif (isset($_POST['delete_book'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception("ID không hợp lệ");
            $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['message'] = "Xóa sách thành công";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
    header('Location: manage_books.php');
    exit;
}

$books = $bookMgr->getSortedBooks();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$authors = $pdo->query("SELECT * FROM authors")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Quản lý Sách</h1>

<h2>Thêm Sách</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Tiêu đề sách" required>
    <select name="category_id" required>
        <option value="">Chọn danh mục</option>
        <?php foreach ($categories as $category): ?>
        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
        <?php endforeach; ?>
    </select>
    <select name="author_id" required>
        <option value="">Chọn tác giả</option>
        <?php foreach ($authors as $author): ?>
        <option value="<?php echo $author['id']; ?>"><?php echo htmlspecialchars($author['name']); ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="quantity" placeholder="Số lượng" required min="1">
    <button type="submit" name="add_book">Thêm</button>
</form>

<h2>Danh sách Sách</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Tiêu đề</th>
        <th>Số lượng</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($books as $book): ?>
    <tr>
        <td><?php echo $book['id']; ?></td>
        <td><?php echo htmlspecialchars($book['title']); ?></td>
        <td><?php echo $book['quantity']; ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>" required min="1">
                <button type="submit" name="update_book">Cập nhật</button>
            </form>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                <button type="submit" name="delete_book" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>