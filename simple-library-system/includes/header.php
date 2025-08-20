<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Library Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="manage_categories.php">Quản lý Danh mục</a></li>
            <li><a href="manage_authors.php">Quản lý Tác giả</a></li>
            <li><a href="manage_books.php">Quản lý Sách</a></li>
            <li><a href="issue_book.php">Mượn/Trả Sách</a></li>
            <li><a href="search_student.php">Tìm Sinh viên</a></li>
            <li><a href="view_student.php">Xem Sinh viên</a></li>
            <li><a href="change_password.php">Đổi Mật khẩu</a></li>
            <li><a href="../logout.php">Đăng xuất</a></li>
        </ul>
    </nav>
    <div class="container">
<?php
// Hiển thị thông báo nếu có
if (isset($_SESSION['message'])) {
    echo '<p class="message">' . htmlspecialchars($_SESSION['message']) . '</p>';
    unset($_SESSION['message']);
}
?>