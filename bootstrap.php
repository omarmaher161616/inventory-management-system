<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
spl_autoload_register(static function(string $class): void {
    $root=__DIR__.'/src/';
    foreach ([$root, $root.'Controllers/', $root.'Repositories/', $root.'Validators/'] as $dir) {
        $file=$dir.$class.'.php'; if (is_file($file)) {require_once $file; return;}
    }
});
function h(mixed $value): string {return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');}
function csrfToken(): string {return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function requireCsrf(): void {
    if (!hash_equals(csrfToken(),(string)($_POST['csrf']??''))) {http_response_code(403);exit('Invalid form token. Reload and try again.');}
}
function db(): PDO {
    static $pdo=null;
    if($pdo===null) $pdo=Database::connect(require __DIR__.'/config.php');
    return $pdo;
}
function productsRepo(): ProductRepository {return new ProductRepository(db());}
function suppliersRepo(): SupplierRepository {return new SupplierRepository(db());}
function stockRepo(): StockRepository {return new StockRepository(db());}
function inventoryRepo(): InventoryRepository {return new InventoryRepository(db());}
function notify(string $msg): void {$_SESSION['flash']=$msg;}
function flash(): ?string {$f=$_SESSION['flash']??null;unset($_SESSION['flash']);return $f;}
function go(string $path): never {header('Location: '.$path, true, 303);exit;}
function renderHeader(string $title,string $active): void {
    $notice=flash();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' | Inventory Flow</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header class="topbar"><div class="topinner"><a class="brand" href="index.php"><span class="mark">◈</span> Inventory<span>Flow</span></a><nav>';
    foreach (['index.php'=>'Dashboard','products.php'=>'Products','suppliers.php'=>'Suppliers','movements.php'=>'Stock Movements'] as $href=>$label) {
        echo '<a class="'.($active===$href?'active':'').'" href="'.$href.'">'.h($label).'</a>';
    }
    echo '</nav></div></header><main class="container">';
    if($notice!==null) echo '<div class="notice success">'.h($notice).'</div>';
}
function renderFooter():void {echo '</main><footer>InventoryFlow • Software Engineering Academic Prototype • Synthetic data only</footer></body></html>';}
function friendlyError(Throwable $e):string {
    if ($e instanceof PDOException) {
        if ($e->getCode()==='23000') return 'A product code already exists, or a referenced record is invalid.';
        return 'Database operation failed. Verify MySQL is running and the database was imported.';
    }
    if ($e instanceof DomainException || $e instanceof InvalidArgumentException) return $e->getMessage();
    return 'An unexpected error occurred. Please try again.';
}
