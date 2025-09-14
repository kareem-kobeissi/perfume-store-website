<?php
require_once 'database.php';

class Perfume {
    private $conn;
    private $table = 'perfumes';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Get all perfumes
    public function getAll($category = null, $featured = null) {
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active'";
        
        if ($category) {
            $sql .= " AND c.slug = :category";
        }
        
        if ($featured) {
            $sql .= " AND p.featured = 1";
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($category) {
            $stmt->bindParam(':category', $category);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get single perfume
    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id AND p.status = 'active'";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create perfume
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (name, description, price, sale_price, category_id, image, stock, featured) 
                VALUES (:name, :description, :price, :sale_price, :category_id, :image, :stock, :featured)";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':sale_price' => $data['sale_price'] ?: null,
            ':category_id' => $data['category_id'],
            ':image' => $data['image'],
            ':stock' => $data['stock'],
            ':featured' => $data['featured'] ? 1 : 0
        ]);
    }

    // Update perfume
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET 
                name = :name, 
                description = :description, 
                price = :price, 
                sale_price = :sale_price, 
                category_id = :category_id, 
                stock = :stock, 
                featured = :featured";
        
        if (isset($data['image']) && $data['image']) {
            $sql .= ", image = :image";
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':sale_price' => $data['sale_price'] ?: null,
            ':category_id' => $data['category_id'],
            ':stock' => $data['stock'],
            ':featured' => $data['featured'] ? 1 : 0
        ];
        
        if (isset($data['image']) && $data['image']) {
            $params[':image'] = $data['image'];
        }
        
        return $stmt->execute($params);
    }

    // Delete perfume
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET status = 'inactive' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Get categories
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>