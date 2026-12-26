<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
$controller=new ProductController(productsRepo(),suppliersRepo());$errors=[];$editing=false;
$item=['id'=>'','product_code'=>'','product_name'=>'','price'=>'0.00','minimum_stock'=>'0','supplier_id'=>''];
try {
    if($_SERVER['REQUEST_METHOD']==='POST') {
        requireCsrf();$item=$_POST;$id=filter_var($_POST['id']??'',FILTER_VALIDATE_INT);
        if($id){$controller->updateProduct((int)$id,$_POST);notify('Product updated successfully.');}
        else{$controller->createProduct($_POST);notify('Product added. Use Stock Movements to add units.');}
        go('products.php');
    }
    $editId=filter_var($_GET['edit']??'',FILTER_VALIDATE_INT);
    if($editId){$found=productsRepo()->findById((int)$editId);if(!$found)throw new DomainException('Product not found.');$item=$found;$editing=true;}
}catch(Throwable $e){$errors[]=friendlyError($e);$editing=!empty($item['id']);}
try{$products=$controller->getProducts();$suppliers=suppliersRepo()->findAll();}catch(Throwable $e){$errors[]=friendlyError($e);$products=[];$suppliers=[];}
renderHeader('Products','products.php');
?>
<div class="page-head"><div><div class="eyebrow">PRODUCT CATALOG</div><h1>Products</h1><p>Register items and maintain accurate product information.</p></div><a href="movements.php" class="btn secondary">Stock Movements →</a></div>
<?php foreach($errors as $err):?><div class="notice error"><?=h($err)?></div><?php endforeach;?>
<div class="two-col"><div class="panel form-card"><h2><?=$editing?'Edit Product':'Add a Product'?></h2><p class="muted">Stock begins at zero and changes only through recorded movements.</p>
<form method="post" action="products.php"><input type="hidden" name="csrf" value="<?=h(csrfToken())?>"><input type="hidden" name="id" value="<?=h($item['id']??'')?>">
<label>Product name *<input required maxlength="140" name="product_name" value="<?=h($item['product_name'])?>" placeholder="e.g. Wireless Keyboard"></label>
<label>Product code *<input required maxlength="40" name="product_code" value="<?=h($item['product_code'])?>" placeholder="e.g. KB-001"></label>
<div class="form-row"><label>Price *<input type="number" step="0.01" min="0" required name="price" value="<?=h($item['price'])?>"></label><label>Minimum stock *<input type="number" min="0" step="1" required name="minimum_stock" value="<?=h($item['minimum_stock'])?>"></label></div>
<label>Supplier<select name="supplier_id"><option value="">No supplier</option><?php foreach($suppliers as $s):?><option value="<?=h($s['id'])?>" <?=((string)($item['supplier_id']??'')===(string)$s['id'])?'selected':''?>><?=h($s['supplier_name'])?></option><?php endforeach;?></select></label>
<button class="btn primary wide" type="submit"><?=$editing?'Save Changes':'Add Product'?></button><?php if($editing):?><a class="btn secondary wide" href="products.php">Cancel Edit</a><?php endif;?></form></div>
<div class="panel table-wrap"><div class="table-title"><h2>Product Catalog</h2><span class="muted"><?=count($products)?> products</span></div><table><thead><tr><th>Name / Code</th><th>Price</th><th>Stock</th><th>Supplier</th><th></th></tr></thead><tbody>
<?php foreach($products as $p):?><tr><td><strong><?=h($p['product_name'])?></strong><small class="block mono"><?=h($p['product_code'])?></small></td><td>$<?=h(number_format((float)$p['price'],2))?></td><td><strong><?=h($p['quantity'])?></strong></td><td><?=h($p['supplier_name']??'—')?></td><td><a class="action" href="products.php?edit=<?=h($p['id'])?>">Edit</a></td></tr><?php endforeach;if(!$products):?><tr><td colspan="5" class="empty">No products registered yet.</td></tr><?php endif;?></tbody></table></div></div>
<?php renderFooter(); ?>
