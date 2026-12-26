<?php
declare(strict_types=1);
final class ProductValidator
{
    public static function validateProduct(array $data): array
    {
        $errors = [];
        $name = trim((string)($data['product_name'] ?? ''));
        $code = trim((string)($data['product_code'] ?? ''));
        $price = trim((string)($data['price'] ?? ''));
        $min = (string)($data['minimum_stock'] ?? '');
        if (strlen($name) < 2 || strlen($name) > 140) $errors[] = 'Product name must be 2–140 characters.';
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]{1,39}$/', $code)) $errors[] = 'Product code must be 2–40 letters, digits, - or _.';
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $price) || (float)$price > 9999999999.99) $errors[] = 'Price must be a non-negative number with at most two decimals.';
        if (!ctype_digit($min) || (float)$min > 2147483647) $errors[] = 'Minimum stock must be a non-negative whole number.';
        $supplier = (string)($data['supplier_id'] ?? '');
        if ($supplier !== '' && (!ctype_digit($supplier) || (int)$supplier < 1)) $errors[] = 'Choose a valid supplier.';
        return $errors;
    }
}
