<?php
class Product
{
    public function __construct(private PDO $db) {}

    public function getAll(?int $categoryId = null): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.quantity, c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id";
        if ($categoryId !== null) {
            $sql .= " WHERE p.category_id = :category_id";
        }
        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        if ($categoryId !== null) {
            $stmt->bindValue(":category_id", $categoryId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $sql = "INSERT INTO products (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":name" => $name,
            ":price" => $price,
            ":quantity" => $quantity,
            ":category_id" => $categoryId
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }

    public function categoryExists(int $categoryId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM categories WHERE id = :id");
        $stmt->execute([":id" => $categoryId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
