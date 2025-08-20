<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        lockResource('authors');
        if (isset($_POST['add_author'])) {
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            if (empty($name)) throw new Exception("Tên tác giả không được để trống");
            $stmt = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION['message'] = "Thêm tác giả thành công";
        } elseif (isset($_POST['update_author'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            if (!$id || empty($name)) throw new Exception("Dữ liệu không hợp lệ");
            $stmt = $pdo->prepare("UPDATE authors SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            $_SESSION['message'] = "Cập nhật tác giả thành công";
        } elseif (isset($_POST['delete_author'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception("ID không hợp lệ");
            $stmt = $pdo->prepare("DELETE FROM authors WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['message'] = "Xóa tác giả thành công";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
    header('Location: manage_authors.php');
    exit;
}

$authors = $pdo->query("SELECT * FROM authors")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Quản lý Tác giả</h1>

<h2>Thêm Tác giả</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Tên tác giả" required>
    <button type="submit" name="add_author">Thêm</button>
</form>

<h2>Danh sách Tác giả</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($authors as $author): ?>
    <tr>
        <td><?php echo $author['id']; ?></td>
        <td><?php echo htmlspecialchars($author['name']); ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $author['id']; ?>">
                <input type="text" name="name" value="<?php echo htmlspecialchars($author['name']); ?>" required>
                <button type="submit" name="update_author">Cập nhật</button>
            </form>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $author['id']; ?>">
                <button type="submit" name="delete_author" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>