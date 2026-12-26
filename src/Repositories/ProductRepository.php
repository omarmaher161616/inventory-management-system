<?php
declare(strict_types=1);
final class ProductRepository
{
    public function __construct(private PDO $pdo) {}
    public function findAll(): array
    {
        return $this->pdo->query('SELECT p.*, s.supplier_name FROM products p LEFT JOIN suppliers s ON s.id=p.supplier_id ORDER BY p.id DESC')->fetchAll();
    }
    public function findById(int $id): array|false
    {
        $q=$this->pdo->prepare('SELECT * FROM products WHERE id=?'); $q->execute([$id]); return $q->fetch();
    }
    public function create(array $data): int
    {
        $q=$this->pdo->prepare('INSERT INTO products (product_code,product_name,price,minimum_stock,supplier_id) VALUES (?,?,?,?,?)');
        $q->execute([trim($data['product_code']),trim($data['product_name']),$data['price'],(int)$data['minimum_stock'],($data['supplier_id']??'')===''?null:(int)$data['supplier_id']]);
        return (int)$this->pdo->lastInsertId();
    }
    public function update(int $id,array $data): bool
    {
        $q=$this->pdo->prepare('UPDATE products SET product_code=?,product_name=?,price=?,minimum_stock=?,supplier_id=? WHERE id=?');
        $q->execute([trim($data['product_code']),trim($data['product_name']),$data['price'],(int)$data['minimum_stock'],($data['supplier_id']??'')===''?null:(int)$data['supplier_id'],$id]);
        if (!$this->findById($id)) throw new DomainException('Product does not exist.');
        return true;
    }
}
