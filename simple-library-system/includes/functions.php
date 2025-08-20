<?php
require_once 'config.php';

// Class quản lý sách
class BookManager {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Thêm sách
    public function addBook($title, $category_id, $author_id, $quantity) {
        try {
            if (empty($title) || !is_numeric($category_id) || !is_numeric($author_id) || !is_numeric($quantity)) {
                throw new Exception("Dữ liệu sách không hợp lệ");
            }
            $stmt = $this->pdo->prepare("INSERT INTO books (title, category_id, author_id, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $category_id, $author_id, $quantity]);
            assert($stmt->rowCount() > 0, "Thêm sách thất bại"); // Assert
        } catch (PDOException $e) {
            throw new Exception("Lỗi thêm sách: " . $e->getMessage());
        }
    }

    // Lấy danh sách sách, sắp xếp bằng lambda
    public function getSortedBooks() {
        try {
            $stmt = $this->pdo->query("SELECT b.*, c.name AS category_name, a.name AS author_name 
                                       FROM books b 
                                       LEFT JOIN categories c ON b.category_id = c.id 
                                       LEFT JOIN authors a ON b.author_id = a.id");
            $books = $stmt->fetchAll();
            usort($books, function($a, $b) { // Lambda function
                return strcmp($a['title'], $b['title']);
            });
            return $books;
        } catch (PDOException $e) {
            throw new Exception("Lỗi lấy danh sách sách: " . $e->getMessage());
        }
    }

    // Reflection: Lấy danh sách phương thức
    public function inspectMethods() {
        try {
            $reflection = new ReflectionClass($this);
            $methods = $reflection->getMethods();
            return array_map(function($method) { // Lambda
                return $method->getName();
            }, $methods);
        } catch (ReflectionException $e) {
            throw new Exception("Lỗi reflection: " . $e->getMessage());
        }
    }
}

// Tạo student_id duy nhất
function generateStudentID() {
    return 'STU' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT); // Cải thiện: 4 chữ số, thêm số 0
}

// Callback: Xử lý mượn sách (simulate async)
function processIssueBook($book_id, $student_id, $callback) {
    try {
        if (!is_numeric($book_id) || !is_numeric($student_id)) {
            throw new Exception("Dữ liệu không hợp lệ");
        }
        $success = true; // Giả lập logic xử lý
        $callback($success);
    } catch (Exception $e) {
        $callback(false, $e->getMessage());
    }
}

// Simulated Mutex lock
function lockResource($resource) {
    $lockDir = __DIR__ . '/../locks';
    $lockFile = "$lockDir/$resource.lock";

    try {
        // Kiểm tra và tạo thư mục locks
        if (!is_dir($lockDir)) {
            if (!mkdir($lockDir, 0777, true)) {
                throw new Exception("Không thể tạo thư mục locks tại $lockDir");
            }
        }

        // Kiểm tra quyền ghi
        if (!is_writable($lockDir)) {
            throw new Exception("Thư mục $lockDir không có quyền ghi");
        }

        // Tạo hoặc mở tệp lock
        $fp = @fopen($lockFile, 'w');
        if ($fp === false) {
            throw new Exception("Không thể tạo/mở tệp lock: $lockFile");
        }

        // Thực hiện khóa
        if (flock($fp, LOCK_EX)) {
            sleep(1); // Giữ lock trong 1 giây để simulate
            flock($fp, LOCK_UN);
        } else {
            throw new Exception("Không thể khóa tài nguyên $resource");
        }
        fclose($fp);
    } catch (Exception $e) {
        if (isset($fp) && is_resource($fp)) {
            fclose($fp);
        }
        throw $e; // Ném lại ngoại lệ để xử lý ở cấp cao hơn
    }
}
// Error handler với lambda
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Lỗi [$errno] $errstr tại $errfile:$errline");
    echo "Lỗi hệ thống: Vui lòng thử lại sau";
});

// Hàm validate input chung
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>