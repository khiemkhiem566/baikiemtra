HƯỚNG DẪN CHẠY BÀI SHOP_DB MVC

1. Giải nén thư mục shop_db_mvc vào:
   C:\xampp\htdocs\

2. Mở XAMPP, bật Apache và MySQL.

3. Mở trình duyệt:
   http://localhost/phpmyadmin

4. Chọn tab Import (Nhập), chọn file:
   shop_db_mvc\database\database.sql
   Sau đó nhấn Import/Go.

5. Mở website:
   http://localhost/shop_db_mvc/public/

CHỨC NĂNG ĐÃ CÓ
- Tạo database shop_db, bảng categories và products.
- Có 3 danh mục và 4 sản phẩm mẫu.
- Thêm sản phẩm bằng form, danh mục lấy từ database.
- Hiển thị danh sách sản phẩm kèm tên danh mục bằng INNER JOIN.
- Lọc sản phẩm theo danh mục.
- Xóa sản phẩm.
- Giao diện Bootstrap 5.

CẤU TRÚC MVC
- app/models: truy vấn dữ liệu (PDO).
- app/controllers: xử lý yêu cầu.
- app/views: giao diện.
- config: kết nối database.
- public: điểm truy cập website.
- database: câu lệnh SQL tạo bảng và dữ liệu mẫu.

Nếu MySQL có mật khẩu, sửa biến $password trong config/database.php.
