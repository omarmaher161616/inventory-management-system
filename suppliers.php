<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
$controller=new SupplierController(suppliersRepo());$errors=[];$editing=false;$item=['id'=>'','supplier_name'=>'','phone'=>'','email'=>''];
try {
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCsrf();$item=$_POST;$id=filter_var($_POST['id']??'',FILTER_VALIDATE_INT);
        if($id){$controller->updateSupplier((int)$id,$_POST);notify('Supplier updated successfully.');}
        else{$controller->createSupplier($_POST);notify('Supplier registered successfully.');}
        go('suppliers.php');
    }
    $editId=filter_var($_GET['edit']??'',FILTER_VALIDATE_INT);
    if($editId){$found=suppliersRepo()->findById((int)$editId);if(!$found)throw new DomainException('Supplier not found.');$item=$found;$editing=true;}
    $suppliers=$controller->getSuppliers();
}catch(Throwable $e){$errors[] = friendlyError($e);$suppliers=$controller->getSuppliers();$editing=!empty($item['id']);}
renderHeader('Suppliers','suppliers.php');
?>
<div class="page-head"><div><div class="eyebrow">YOUR BUSINESS PARTNERS</div><h1>Suppliers</h1><p>Keep your supplier directory organized.</p></div><span class="count-chip"><?=count($suppliers)?> suppliers</span></div>
<?php foreach($errors as $err):?><div class="notice error"><?=h($err)?></div><?php endforeach;?>
<div class="two-col"><div class="panel form-card"><h2><?=$editing?'Edit Supplier':'Add a Supplier'?></h2><p class="muted">Fields marked * are required.</p>
<form method="post" action="suppliers.php"><input type="hidden" name="csrf" value="<?=h(csrfToken())?>"><input type="hidden" name="id" value="<?=h($item['id']??'')?>">
<label>Supplier name *<input required maxlength="120" name="supplier_name" value="<?=h($item['supplier_name']??'')?>" placeholder="e.g. Northstar Supplies"></label>
<label>Phone<input maxlength="25" name="phone" value="<?=h($item['phone']??'')?>" placeholder="+970 59 123 4567"></label>
<label>Email<input type="email" maxlength="190" name="email" value="<?=h($item['email']??'')?>" placeholder="sales@example.com"></label>
<button class="btn primary wide" type="submit"><?=$editing?'Save Changes':'Add Supplier'?></button><?php if($editing):?><a class="btn secondary wide" href="suppliers.php">Cancel Edit</a><?php endif;?></form></div>
<div class="panel table-wrap"><div class="table-title"><h2>Supplier Directory</h2><span class="muted">Contact details</span></div><table><thead><tr><th>Supplier</th><th>Phone</th><th>Email</th><th></th></tr></thead><tbody>
<?php foreach($suppliers as $s):?><tr><td><strong><?=h($s['supplier_name'])?></strong></td><td><?=h($s['phone']?:'—')?></td><td><?=h($s['email']?:'—')?></td><td><a class="action" href="suppliers.php?edit=<?=h($s['id'])?>">Edit</a></td></tr><?php endforeach;if(!$suppliers):?><tr><td colspan="4" class="empty">No suppliers registered yet.</td></tr><?php endif;?></tbody></table></div></div>
<?php renderFooter(); ?>
