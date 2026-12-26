<?php
declare(strict_types=1);
final class InventoryRepository
{
    public function __construct(private PDO $pdo) {}
    public function getInventorySummary(): array
    {
        $q=$this->pdo->query('SELECT COUNT(*) total_products,COALESCE(SUM(quantity),0) total_units,COALESCE(SUM(CASE WHEN quantity=0 THEN 1 ELSE 0 END),0) out_of_stock,COALESCE(SUM(CASE WHEN quantity>0 AND quantity<=minimum_stock THEN 1 ELSE 0 END),0) low_stock FROM products');
        return $q->fetch();
    }
    public function getLowStockProducts(): array
    {
        return $this->pdo->query('SELECT id,product_code,product_name,quantity,minimum_stock FROM products WHERE quantity>0 AND quantity<=minimum_stock ORDER BY quantity ASC')->fetchAll();
    }
}
