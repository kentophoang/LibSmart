<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// public/index.php - Điểm vào của ứng dụng
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/CategoryController.php';
require_once __DIR__ . '/../controllers/BookController.php';
require_once __DIR__ . '/../controllers/BorrowController.php';
require_once __DIR__ . '/../controllers/UserController.php';

$action = $_GET['action'] ?? '';
if ($action === '') {
    header('Location: index.php?action=about');
    exit();
} elseif ($action === 'logout') {
    AuthController::logout();
} elseif ($action === 'register') {
    AuthController::register();
} elseif ($action === 'verify') {
    AuthController::verify();
} elseif ($action === 'login') {
    AuthController::login();
} elseif ($action === 'categories') {
    CategoryController::index();
} elseif ($action === 'category_create') {
    CategoryController::create();
} elseif ($action === 'category_edit') {
    CategoryController::edit();
} elseif ($action === 'category_delete') {
    CategoryController::delete();
} elseif ($action === 'books') {
    BookController::index();
} elseif ($action === 'book_create') {
    BookController::create();
} elseif ($action === 'book_edit') {
    BookController::edit();
} elseif ($action === 'book_delete') {
    BookController::delete();
} elseif ($action === 'book_detail') {
    BookController::detail();
} elseif ($action === 'book') {
    BookController::single();
} elseif ($action === 'profile') {
    AuthController::profile();
} elseif ($action === 'profile_update') {
    AuthController::profile_update();
} elseif ($action === 'add_to_cart') {
    BorrowController::add_to_cart();
} elseif ($action === 'remove_from_cart') {
    BorrowController::remove_from_cart();
} elseif ($action === 'cart') {
    BorrowController::cart();
} elseif ($action === 'request_borrow') {
    BorrowController::request_borrow();
} elseif ($action === 'my_borrows') {
    BorrowController::my_borrows();
} elseif ($action === 'admin_borrows') {
    BorrowController::admin_borrows();
} elseif ($action === 'update_borrow_status') {
    BorrowController::update_status();
} elseif ($action === 'borrow_detail') {
    BorrowController::borrow_detail();
} elseif ($action === 'my_fines') {
    BorrowController::my_fines();
} elseif ($action === 'forgot_password') {
    AuthController::forgot_password();
} elseif ($action === 'change_password') {
    AuthController::change_password();
} elseif ($action === 'manager_dashboard') {
    AuthController::manager_dashboard();
} elseif ($action === 'reader_dashboard') {
    AuthController::reader_dashboard();
} elseif ($action === 'borrow_delete') {
    BorrowController::borrow_delete();
} elseif ($action === 'admin_fines') {
    require_once __DIR__ . '/../models/Fine.php';
    // Lấy danh sách phiếu phạt, join với bảng users để lấy username
    global $conn;
    $sql = "SELECT f.*, u.username FROM fines f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC";
    $result = $conn->query($sql);
    $fines = $result->fetch_all(MYSQLI_ASSOC);
    include __DIR__ . '/../views/books/admin_fines.php';
} elseif ($action === 'fine_create') {
    require_once __DIR__ . '/../models/Fine.php';
    require_once __DIR__ . '/../models/User.php';
    $error = '';
    $users = User::all();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = intval($_POST['user_id']);
        $amount = floatval($_POST['amount']);
        $reason = trim($_POST['reason']);
        if ($user_id && $amount > 0 && $reason) {
            $result = Fine::create(null, $user_id, $amount, $reason);
            if ($result) {
                $_SESSION['success_message'] = 'Thêm phiếu phạt thành công!';
                header('Location: ../public/index.php?action=admin_fines');
                exit();
            } else {
                $error = 'Lỗi khi thêm phiếu phạt!';
            }
        } else {
            $error = 'Vui lòng nhập đầy đủ thông tin.';
        }
    }
    include __DIR__ . '/../views/books/fine_create.php';
} elseif ($action === 'fine_edit') {
    require_once __DIR__ . '/../models/Fine.php';
    require_once __DIR__ . '/../models/User.php';
    $error = '';
    $id = intval($_GET['id'] ?? 0);
    $fine = null;
    $users = User::all();
    if ($id) {
        $fine = Fine::find($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = intval($_POST['user_id']);
            $amount = floatval($_POST['amount']);
            $reason = trim($_POST['reason']);
            if ($user_id && $amount > 0 && $reason) {
                $result = Fine::update($id, $user_id, $amount, $reason);
                if ($result) {
                    $_SESSION['success_message'] = 'Cập nhật phiếu phạt thành công!';
                    header('Location: ../public/index.php?action=admin_fines');
                    exit();
                } else {
                    $error = 'Lỗi khi cập nhật phiếu phạt!';
                }
            } else {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            }
        }
    }
    include __DIR__ . '/../views/books/fine_edit.php';
} elseif ($action === 'fine_delete') {
    require_once __DIR__ . '/../models/Fine.php';
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $result = Fine::delete($id);
        if ($result) {
            $_SESSION['success_message'] = 'Xóa phiếu phạt thành công!';
        } else {
            $_SESSION['error_message'] = 'Lỗi khi xóa phiếu phạt!';
        }
    }
    header('Location: ../public/index.php?action=admin_fines');
    exit();
} elseif ($action === 'fine_mark_paid') {
    require_once __DIR__ . '/../models/Fine.php';
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $result = Fine::markAsPaid($id);
        if ($result) {
            $_SESSION['success_message'] = 'Xác nhận đã đóng phạt thành công!';
        } else {
            $_SESSION['error_message'] = 'Lỗi xác nhận đóng phạt!';
        }
    }
    header('Location: index.php?action=admin_fines');
    exit();
} elseif ($action === 'admin_report') {
    BookController::admin_report();
} elseif ($action === 'chatbot') {
    include __DIR__ . '/../views/books/chatbot.php';
} elseif ($action === 'chatbot_api') {
    // Ghi log request đến
    file_put_contents(__DIR__ . '/../chatbot_debug.log', date('Y-m-d H:i:s') . "\nRAW INPUT: " . file_get_contents('php://input') . "\n", FILE_APPEND);

    header('Content-Type: application/json; charset=utf-8');

    // Lấy thông tin sinh viên (tạm thời hard-code, sẽ lấy từ DB khi đăng nhập)
    if (!isset($_SESSION['student_context'])) {
        $_SESSION['student_context'] = [
            'faculty' => 'Công nghệ thông tin',
            'subject' => 'Lập trình hướng đối tượng' // Môn học mặc định
        ];
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $question = trim($input['question'] ?? '');
    
    if (!$question) {
        echo json_encode(['answer' => 'Vui lòng nhập câu hỏi của bạn.']);
        exit();
    }
    
    if (!isset($_SESSION['chat_context'])) {
        $_SESSION['chat_context'] = [];
    }
    $_SESSION['chat_context'][] = ['role' => 'user', 'content' => $question];

    require_once __DIR__ . '/../helpers/gemini_ai.php';

    // === QUY TRÌNH AI 2 BƯỚC ===

    // BƯỚC 1: Phân tích ý định và từ khóa
    $analysis = gemini_get_intent_and_keywords($question, $_SESSION['chat_context']);
    file_put_contents(__DIR__ . '/../chatbot_debug.log', "ANALYSIS: " . json_encode($analysis) . "\n", FILE_APPEND);

    $answer = '';
    $intent = $analysis['intent'];
    $keywords = $analysis['keywords'];

    // BƯỚC 2: Tạo phản hồi dựa trên ý định
    if (($intent === 'study_help' || $intent === 'book_search') && !empty($keywords)) {
        require_once __DIR__ . '/../models/Book.php';
        
        // Tìm sách cho TẤT CẢ các từ khóa
        $all_suggestions = [];
        foreach($keywords as $keyword) {
            $suggestions = Book::findByTopic($keyword);
            if (!empty($suggestions)) {
                $all_suggestions = array_merge($all_suggestions, $suggestions);
            }
        }
        
        // **CẢI TIẾN: Nếu tìm kiếm chuyên sâu không có kết quả, thực hiện tìm kiếm rộng**
        if (empty($all_suggestions)) {
            foreach($keywords as $keyword) {
                // Sử dụng hàm search chung để tìm trong tên sách, tác giả...
                $suggestions = Book::search($keyword); 
                if (!empty($suggestions)) {
                    $all_suggestions = array_merge($all_suggestions, $suggestions);
                }
            }
        }
        
        // Loại bỏ các gợi ý trùng lặp
        $unique_suggestions = array_map("unserialize", array_unique(array_map("serialize", $all_suggestions)));
        
        $answer = gemini_personalized_chat($question, $_SESSION['student_context'], $unique_suggestions, $_SESSION['chat_context']);

    } else {
        // Xử lý các trường hợp khác: chào hỏi, hỏi đáp chung...
        $answer = gemini_general_chat($question, $_SESSION['chat_context']);
    }

    // Lưu lại câu trả lời của AI vào context và giới hạn lịch sử
    $_SESSION['chat_context'][] = ['role' => 'assistant', 'content' => $answer];
    if (count($_SESSION['chat_context']) > 10) { // Tăng giới hạn để nhớ được nhiều hơn
        $_SESSION['chat_context'] = array_slice($_SESSION['chat_context'], -10);
    }
    
    // Đảm bảo không có output nào khác trước khi trả về JSON
    if (ob_get_length()) ob_end_clean();
    echo json_encode(['answer' => $answer]);
    exit();
} elseif ($action === 'user_manage') {
    UserController::manage();
} elseif ($action === 'user_delete') {
    UserController::delete();
} elseif ($action === 'user_edit') {
    UserController::edit();
} elseif ($action === 'about') {
    include __DIR__ . '/../views/auth/about.php';
} else {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'reader') {
        AuthController::reader_dashboard();
    } else {
        AuthController::home(); // This will be the public book list
    }
}