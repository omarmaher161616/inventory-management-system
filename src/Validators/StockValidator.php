<?php
declare(strict_types=1);
final class StockValidator
{
    public static function validateMovement(array $data): array
    {
        $errors = [];
        $id = (string)($data['product_id'] ?? '');
        $qty = (string)($data['quantity'] ?? '');
        if (!ctype_digit($id) || (int)$id <= 0) $errors[] = 'Select a valid product.';
        if (!in_array($data['movement_type'] ?? '', ['IN','OUT'], true)) $errors[] = 'Select IN or OUT.';
        if (!ctype_digit($qty) || (int)$qty <= 0 || (float)$qty > 2147483647) $errors[] = 'Quantity must be a positive whole number.';
        return $errors;
    }
}
