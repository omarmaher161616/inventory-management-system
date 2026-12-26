<?php
declare(strict_types=1);
final class ProductController
{
    public function __construct(private ProductRepository $productRepository,private SupplierRepository $supplierRepository) {}
    public function getProducts(): array {return $this->productRepository->findAll();}
    public function createProduct(array $data): int
    {
        $errors=ProductValidator::validateProduct($data); if ($errors) throw new InvalidArgumentException(implode(' ', $errors));
        $this->checkSupplier($data); return $this->productRepository->create($data);
    }
    public function updateProduct(int $id,array $data): bool
    {
        $errors=ProductValidator::validateProduct($data); if ($errors) throw new InvalidArgumentException(implode(' ', $errors));
        $this->checkSupplier($data); return $this->productRepository->update($id,$data);
    }
    private function checkSupplier(array $data): void
    {
        $id=(string)($data['supplier_id']??'');
        if ($id!=='' && !$this->supplierRepository->findById((int)$id)) throw new DomainException('Selected supplier does not exist.');
    }
}
