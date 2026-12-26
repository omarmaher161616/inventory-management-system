<?php
declare(strict_types=1);
require dirname(__DIR__).'/bootstrap.php';
$validProduct=['product_name'=>'Wireless Keyboard','product_code'=>'KB-001','price'=>'29.99','minimum_stock'=>'5','supplier_id'=>''];
$validSupplier=['supplier_name'=>'Northstar Supplies','phone'=>'0591234567','email'=>'sales@example.com'];
$validMove=['product_id'=>'1','movement_type'=>'IN','quantity'=>'5'];
$tests=[
    'valid product'=>ProductValidator::validateProduct($validProduct)===[],
    'empty product name rejected'=>ProductValidator::validateProduct(array_replace($validProduct,['product_name'=>'']))!==[],
    'negative price rejected'=>ProductValidator::validateProduct(array_replace($validProduct,['price'=>'-2']))!==[],
    'invalid product code rejected'=>ProductValidator::validateProduct(array_replace($validProduct,['product_code'=>'bad code']))!==[],
    'valid supplier'=>SupplierValidator::validateSupplier($validSupplier)===[],
    'invalid supplier email rejected'=>SupplierValidator::validateSupplier(array_replace($validSupplier,['email'=>'wrong']))!==[],
    'valid stock movement'=>StockValidator::validateMovement($validMove)===[],
    'zero stock movement rejected'=>StockValidator::validateMovement(array_replace($validMove,['quantity'=>'0']))!==[],
    'invalid stock type rejected'=>StockValidator::validateMovement(array_replace($validMove,['movement_type'=>'TRANSFER']))!==[],
    'invalid product ID rejected'=>StockValidator::validateMovement(array_replace($validMove,['product_id'=>'abc']))!==[],
];
$passed=0;
foreach($tests as $name=>$success){echo ($success?'PASS':'FAIL').' | '.$name.PHP_EOL;if($success)$passed++;}
echo PHP_EOL.$passed.'/'.count($tests).' passed.'.PHP_EOL;
exit($passed===count($tests)?0:1);
