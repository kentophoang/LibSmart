# LibSmart - AI-Integrated Library Management System

[🇻🇳 Đọc bằng Tiếng Việt](#-tiếng-việt) | [🇬🇧 Read in English](#-english)

---

## 🇬🇧 English

LibSmart is an online Library Management System developed using PHP with the MVC architecture. The system's highlight is the integration of an AI virtual assistant (Google Gemini) to help users search for books, along with an automated email notification system.

### 🌟 Key Features
*   **Role-based Access Control:** Supports multiple roles including Admin, Manager, and Reader with separate dashboards.
*   **Book & Category Management:** Add, edit, delete books, and categorize them. Upload and manage book cover images.
*   **Borrow/Return System:** Book borrowing cart, tracking borrow/return history, approving borrow requests.
*   **Fine Management:** Automatically tracks and records fines for overdue book returns.
*   **AI Virtual Assistant (Chatbot):** Integrates Google Gemini AI to answer queries and assist users in finding materials smartly.
*   **Email Notifications:** Sends account verification emails, password resets, and borrow/return notifications (using PHPMailer).

### 🛠 Tech Stack
*   **Backend:** PHP (MVC Model)
*   **Database:** MySQL
*   **Frontend:** HTML, CSS, JavaScript
*   **Third-party Libraries (Vendor):**
    *   `PHPMailer`: For sending emails.
    *   `Google Gemini API`: For AI Chatbot integration.
    *   `Composer`: For dependency management.

### 📂 Folder Structure
```text
LibSmart/
├── config/             # Configuration files (Database, Gemini API, Mailer)
├── controllers/        # Business logic handling (Auth, Book, Borrow, Category, User)
├── models/             # Database interaction (Book, Borrow, Category, Fine, User)
├── views/              # User interfaces (Auth, Books, Categories, Partials)
├── helpers/            # Helper functions (Gemini AI, Notifications)
├── public/             # Web root containing index.php, CSS, Uploads
├── vendor/             # Composer libraries (PHPMailer, autoload)
├── libsmart.sql        # SQL script to import the database
└── init_db.php         # Database initialization script
```

### 🚀 Installation Guide

1. **Clone the repository:**
   Download the source code to your local server environment (e.g., `htdocs` for XAMPP).

2. **Install dependencies:**
   Open the terminal at the project root directory and run the following command:
   ```bash
   composer install
   ```

3. **Database Configuration:**
   * Create a new database in MySQL (e.g., `libsmart`).
   * Import the `libsmart.sql` file into the newly created database (Or run via `init_db.php`).
   * Open the `config/db.php` file and update the database connection details (DB Name, Username, Password).

4. **API & Email Configuration:**
   * Open the `config/gemini.php` file and enter your Google Gemini API key.
   * Open the `config/mailer.php` file and set up your SMTP account details for email notifications.

5. **Run the application:**
   * Point your server's document root (Virtual Host) to the `public/` directory.
   * Or access it directly via: `http://localhost/LibSmart/public/index.php`.

### 🤖 Testing the AI Chatbot
You can check if the Gemini API configuration is working correctly by accessing the test file:
`http://localhost/LibSmart/test_gemini.php` (Check `chatbot_debug.log` for details if the API doesn't respond).

---

## 🇻🇳 Tiếng Việt

LibSmart là một hệ thống quản lý thư viện trực tuyến (Library Management System) được phát triển bằng PHP theo mô hình MVC. Điểm nổi bật của hệ thống là sự tích hợp trợ lý ảo AI (Google Gemini) để hỗ trợ người dùng tìm kiếm sách, cùng với hệ thống thông báo qua email tự động.

### 🌟 Tính Năng Chính
*   **Phân Quyền Người Dùng:** Hỗ trợ nhiều vai trò bao gồm Admin, Manager (Quản lý) và Reader (Độc giả) với các Dashboard riêng biệt.
*   **Quản Lý Sách & Danh Mục:** Thêm, sửa, xóa sách, phân loại sách theo danh mục. Tải lên và quản lý ảnh bìa sách.
*   **Hệ Thống Mượn/Trả Sách:** Giỏ hàng mượn sách, theo dõi lịch sử mượn trả, phê duyệt yêu cầu mượn sách.
*   **Quản Lý Tiền Phạt:** Tự động theo dõi và ghi nhận các khoản phạt khi trả sách quá hạn.
*   **Trợ Lý Ảo AI (Chatbot):** Tích hợp Google Gemini AI giúp giải đáp thắc mắc và hỗ trợ người dùng tìm kiếm tài liệu thông minh.
*   **Thông Báo Email:** Gửi email xác thực tài khoản, lấy lại mật khẩu và thông báo mượn/trả sách (sử dụng PHPMailer).

### 🛠 Công Nghệ Sử Dụng
*   **Backend:** PHP (Mô hình MVC)
*   **Database:** MySQL
*   **Frontend:** HTML, CSS, JavaScript
*   **Thư viện bên thứ 3 (Vendor):**
    *   `PHPMailer`: Hỗ trợ gửi email.
    *   `Google Gemini API`: Tích hợp Chatbot AI.
    *   `Composer`: Quản lý các dependencies.

### 📂 Cấu Trúc Thư Mục
```text
LibSmart/
├── config/             # Các tệp cấu hình (Database, Gemini API, Mailer)
├── controllers/        # Xử lý logic nghiệp vụ (Auth, Book, Borrow, Category, User)
├── models/             # Tương tác với cơ sở dữ liệu (Book, Borrow, Category, Fine, User)
├── views/              # Giao diện người dùng (Auth, Books, Categories, Partials)
├── helpers/            # Các hàm hỗ trợ (AI Gemini, Gửi thông báo)
├── public/             # Thư mục gốc chứa file index.php, CSS, Uploads
├── vendor/             # Các thư viện Composer (PHPMailer, autoload)
├── libsmart.sql        # File script để import Database
└── init_db.php         # Script khởi tạo Database
```

### 🚀 Hướng Dẫn Cài Đặt

1. **Clone repository:**
   Tải mã nguồn về thư mục môi trường server cục bộ của bạn (VD: `htdocs` của XAMPP).

2. **Cài đặt thư viện:**
   Mở terminal tại thư mục gốc của dự án và chạy lệnh sau để cài đặt các thư viện cần thiết:
   ```bash
   composer install
   ```

3. **Cấu hình Cơ Sở Dữ Liệu:**
   * Tạo một database mới trong MySQL (VD: `libsmart`).
   * Import file `libsmart.sql` vào database vừa tạo. (Hoặc có thể chạy qua file `init_db.php`)
   * Mở file `config/db.php` và cập nhật thông tin kết nối CSDL (Tên DB, Username, Password).

4. **Cấu hình API & Email:**
   * Mở file `config/gemini.php` và nhập khóa API Google Gemini của bạn.
   * Mở file `config/mailer.php` và thiết lập thông tin tài khoản SMTP để gửi thông báo email.

5. **Chạy ứng dụng:**
   * Trỏ document root của server (Virtual Host) vào thư mục `public/`.
   * Hoặc truy cập trực tiếp qua đường dẫn: `http://localhost/LibSmart/public/index.php`.

### 🤖 Kiểm Tra Chatbot AI
Bạn có thể kiểm tra cấu hình Gemini API có hoạt động đúng hay không bằng cách truy cập vào file test:
`http://localhost/LibSmart/test_gemini.php` (Bạn có thể xem chi tiết lỗi trong file `chatbot_debug.log` nếu API không phản hồi).
