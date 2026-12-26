<?php
declare(strict_types=1);
final class StockRepository
{
    public function __construct(private PDO $pdo) {}
    public function recordMovement(int $productId, string $type, int $quantity): int
    {
        if (!in_array($type,['IN','OUT'],true)||$quantity<=0) throw new DomainException('Invalid movement.');
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT id,quantity FROM products WHERE id=? FOR UPDATE');
            $q->execute([$productId]); $p=$q->fetch();
            if (!$p) throw new DomainException('Selected product does not exist.');
            $current=(int)$p['quantity'];
            if ($type==='OUT' && $quantity>$current) throw new DomainException('Insufficient stock. Available: '.$current);
            if ($type==='IN' && $quantity>2147483647-$current) throw new DomainException('Stock quantity is too large.');
            $updated=$type==='IN'?$current+$quantity:$current-$quantity;
            $q=$this->pdo->prepare('UPDATE products SET quantity=? WHERE id=?'); $q->execute([$updated,$productId]);
            $q=$this->pdo->prepare('INSERT INTO stock_movements(product_id,movement_type,quantity) VALUES (?,?,?)');
            $q->execute([$productId,$type,$quantity]); $id=(int)$this->pdo->lastInsertId();
            $this->pdo->commit(); return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
    public function getMovements(): array
    {
        return $this->pdo->query('SELECT m.*,p.product_name,p.product_code FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 50')->fetchAll();
    }
}
