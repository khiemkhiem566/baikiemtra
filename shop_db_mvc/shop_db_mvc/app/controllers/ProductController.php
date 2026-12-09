<?php
class ProductController
{
    private Product $productModel;
    private Category $categoryModel;

    public function __construct(PDO $db)
    {
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    public function index(): void
    {
        $categoryId = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT);
        if (!$categoryId || $categoryId < 1) {
            $categoryId = null;
        }

        $products = $this->productModel->getAll($categoryId);
        $categories = $this->categoryModel->getAll();
        $selectedCategory = $categoryId;
        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);

        require __DIR__ . "/../views/products/index.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php");
            exit;
        }

        $name = trim($_POST["name"] ?? "");
        $price = filter_var($_POST["price"] ?? "", FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST["category_id"] ?? "", FILTER_VALIDATE_INT);

        if ($name === "" || mb_strlen($name) > 150 ||
            $price === false || $price < 0 ||
            $quantity === false || $quantity < 0 ||
            $categoryId === false || $categoryId < 1 ||
            !$this->productModel->categoryExists((int)$categoryId)) {
            $_SESSION["message"] = "Vui lòng nhập dữ liệu hợp lệ và chọn danh mục.";
            header("Location: index.php");
            exit;
        }

        $this->productModel->create($name, (float)$price, (int)$quantity, (int)$categoryId);
        $_SESSION["message"] = "Thêm sản phẩm thành công!";
        header("Location: index.php");
        exit;
    }

    public function destroy(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php");
            exit;
        }

        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
        if ($id && $id > 0) {
            $this->productModel->delete((int)$id);
            $_SESSION["message"] = "Đã xóa sản phẩm.";
        } else {
            $_SESSION["message"] = "Mã sản phẩm không hợp lệ.";
        }

        header("Location: index.php");
        exit;
    }
}
