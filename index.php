<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
try {
    $stats=(new InventoryController(inventoryRepo()))->getInventorySummary();
    $products=(new ProductController(productsRepo(),suppliersRepo()))->getProducts();
    $low=(new InventoryController(inventoryRepo()))->getLowStockProducts();
    $error=null;
} catch(Throwable $e) {$error=friendlyError($e);$stats=['total_products'=>0,'total_units'=>0,'low_stock'=>0,'out_of_stock'=>0];$products=[];$low=[];}
renderHeader('Dashboard','index.php');
?>
<section class="hero"><div><div class="eyebrow">INVENTORY OVERVIEW</div><h1>Keep every item in sight.</h1><p>Manage products, watch inventory levels, and record stock movement from one place.</p></div><div class="hero-actions"><a class="btn primary" href="products.php">+ New Product</a><a class="btn light" href="movements.php">Record Movement →</a></div></section>
<?php if($error): ?><div class="notice error"><?=h($error)?></div><?php endif; ?>
<section class="stat-grid">
 <div class="stat"><span class="stat-icon purple">◈</span><div class="muted">Total Products</div><div class="number"><?=h($stats['total_products'])?></div><small>Registered items</small></div>
 <div class="stat"><span class="stat-icon green">↗</span><div class="muted">Total Units</div><div class="number"><?=h($stats['total_units'])?></div><small>Current stock</small></div>
 <div class="stat"><span class="stat-icon amber">!</span><div class="muted">Low Stock</div><div class="number"><?=h($stats['low_stock'])?></div><small>At or below threshold</small></div>
 <div class="stat"><span class="stat-icon red">×</span><div class="muted">Out of Stock</div><div class="number"><?=h($stats['out_of_stock'])?></div><small>Require replenishment</small></div>
</section>
<div class="section-head"><div><h2>Current inventory</h2><p>Live balances from the database</p></div><a href="products.php">Manage products →</a></div>
<div class="panel table-wrap"><table><thead><tr><th>Product</th><th>Code</th><th>Supplier</th><th>Quantity</th><th>Min. stock</th><th>Status</th></tr></thead><tbody>
<?php foreach($products as $p): $qty=(int)$p['quantity'];$min=(int)$p['minimum_stock'];$status=$qty===0?'Out of stock':($qty<=$min?'Low stock':'In stock');$cl=$qty===0?'bad':($qty<=$min?'warn':'good'); ?>
<tr><td><strong><?=h($p['product_name'])?></strong></td><td class="mono"><?=h($p['product_code'])?></td><td><?=h($p['supplier_name']??'—')?></td><td><strong><?=h($qty)?></strong></td><td><?=h($min)?></td><td><span class="pill <?=$cl?>"><?=h($status)?></span></td></tr>
<?php endforeach; if(!$products): ?><tr><td colspan="6" class="empty">No products yet. Add your first product to start tracking inventory.</td></tr><?php endif;?></tbody></table></div>
<?php if($low): ?><div class="section-head"><div><h2>Needs attention</h2><p>Products approaching minimum stock</p></div></div><div class="alert-grid"><?php foreach($low as $p):?><div class="alert-card"><strong><?=h($p['product_name'])?></strong><span><?=h($p['quantity'])?> left · Minimum <?=h($p['minimum_stock'])?></span></div><?php endforeach;?></div><?php endif;?>
<?php renderFooter(); ?>
