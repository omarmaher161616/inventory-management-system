<?php
declare(strict_types=1);
final class SupplierController
{
    public function __construct(private SupplierRepository $supplierRepository) {}
    public function getSuppliers(): array {return $this->supplierRepository->findAll();}
    public function createSupplier(array $data): int
    {
        $errors=SupplierValidator::validateSupplier($data); if($errors)throw new InvalidArgumentException(implode(' ',$errors));
        return $this->supplierRepository->create($data);
    }
    public function updateSupplier(int $id,array $data): bool
    {
        $errors=SupplierValidator::validateSupplier($data); if($errors)throw new InvalidArgumentException(implode(' ',$errors));
        return $this->supplierRepository->update($id,$data);
    }
}
