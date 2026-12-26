<?php
declare(strict_types=1);
final class StockController
{
    public function __construct(private StockRepository $stockRepository,private ProductRepository $productRepository) {}
    public function recordMovement(array $data): int
    {
        $errors=StockValidator::validateMovement($data); if($errors)throw new InvalidArgumentException(implode(' ',$errors));
        return $this->stockRepository->recordMovement((int)$data['product_id'],(string)$data['movement_type'],(int)$data['quantity']);
    }
    public function checkStockAvailability(int $productId,int $quantity): bool
    {
        $p=$this->productRepository->findById($productId);
        return $p!==false && $quantity>0 && (int)$p['quantity'] >=$quantity;
    }
}
