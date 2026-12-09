<?php
session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../app/models/Category.php";
require_once __DIR__ . "/../app/models/Product.php";
require_once __DIR__ . "/../app/controllers/ProductController.php";

try {
    $db = (new Database())->connect();
    $controller = new ProductController($db);

    $action = $_GET["action"] ?? "index";

    switch ($action) {
        case "store":
            $controller->store();
            break;
        case "delete":
            $controller->destroy();
            break;
        default:
            $controller->index();
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo "<h3>Lỗi kết nối hoặc truy vấn cơ sở dữ liệu</h3>";
    echo "<p>Hãy kiểm tra đã tạo database shop_db và chạy file database.sql chưa.</p>";
}
