<?php
declare(strict_types=1);
final class SupplierRepository
{
    public function __construct(private PDO $pdo) {}
    public function findAll(): array {return $this->pdo->query('SELECT * FROM suppliers ORDER BY id DESC')->fetchAll();}
    public function findById(int $id): array|false {$q=$this->pdo->prepare('SELECT * FROM suppliers WHERE id=?');$q->execute([$id]);return $q->fetch();}
    public function create(array $data): int
    {
        $q=$this->pdo->prepare('INSERT INTO suppliers(supplier_name,phone,email) VALUES (?,?,?)');
        $q->execute([trim($data['supplier_name']),trim($data['phone']??'')?:null,trim($data['email']??'')?:null]);
        return (int)$this->pdo->lastInsertId();
    }
    public function update(int $id,array $data): bool
    {
        $q=$this->pdo->prepare('UPDATE suppliers SET supplier_name=?,phone=?,email=? WHERE id=?');
        $q->execute([trim($data['supplier_name']),trim($data['phone']??'')?:null,trim($data['email']??'')?:null,$id]);
        if (!$this->findById($id)) throw new DomainException('Supplier does not exist.');
        return true;
    }
}
