<?php
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        lockResource('categories'); // Simulate mutex
        if (isset($_POST['add_category'])) {
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            if (empty($name)) throw new Exception("Tên danh mục không được để trống");
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION['message'] = "Thêm danh mục thành công";
        } elseif (isset($_POST['update_category'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            if (!$id || empty($name)) throw new Exception("Dữ liệu không hợp lệ");
            $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            $_SESSION['message'] = "Cập nhật danh mục thành công";
        } elseif (isset($_POST['delete_category'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception("ID không hợp lệ");
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['message'] = "Xóa danh mục thành công";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Lỗi: " . $e->getMessage();
    }
    header('Location: manage_categories.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Quản lý Danh mục</h1>

<h2>Thêm Danh mục</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Tên danh mục" required>
    <button type="submit" name="add_category">Thêm</button>
</form>

<h2>Danh sách Danh mục</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($categories as $category): ?>
    <tr>
        <td><?php echo $category['id']; ?></td>
        <td><?php echo htmlspecialchars($category['name']); ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                <button type="submit" name="update_category">Cập nhật</button>
            </form>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                <button type="submit" name="delete_category" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>