<?php
declare(strict_types=1);
final class InventoryController
{
    public function __construct(private InventoryRepository $inventoryRepository) {}
    public function getInventorySummary(): array {return $this->inventoryRepository->getInventorySummary();}
    public function getLowStockProducts(): array {return $this->inventoryRepository->getLowStockProducts();}
}
