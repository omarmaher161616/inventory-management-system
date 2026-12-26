<?php
declare(strict_types=1);
final class SupplierValidator
{
    public static function validateSupplier(array $data): array
    {
        $errors = [];
        $name = trim((string)($data['supplier_name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        if (strlen($name) < 2 || strlen($name) > 120) $errors[] = 'Supplier name must be 2–120 characters.';
        if ($phone !== '' && !preg_match('/^\+?[0-9\s().-]{7,25}$/', $phone)) $errors[] = 'Enter a valid contact phone number.';
        if ($email !== '' && (strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) $errors[] = 'Enter a valid email address.';
        return $errors;
    }
}
