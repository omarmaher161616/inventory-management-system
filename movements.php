<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
$controller=new StockController(stockRepo(),productsRepo());$errors=[];$item=['product_id'=>'','movement_type'=>'IN','quantity'=>'1'];
try {
    if($_SERVER['REQUEST_METHOD']==='POST') {
        requireCsrf();$item=$_POST;$id=$controller->recordMovement($_POST);
        notify('Stock movement #'.$id.' recorded successfully.');go('movements.php');
    }
}catch(Throwable $e){$errors[]=friendlyError($e);}
try{$products=productsRepo()->findAll();$movements=stockRepo()->getMovements();}catch(Throwable $e){$errors[]=friendlyError($e);$products=[];$movements=[];}
renderHeader('Stock Movements','movements.php');
?>
<div class="page-head"><div><div class="eyebrow">STOCK OPERATIONS</div><h1>Stock Movements</h1><p>Log every stock increase and decrease with a consistent transaction history.</p></div></div>
<?php foreach($errors as $err):?><div class="notice error"><?=h($err)?></div><?php endforeach;?>
<div class="two-col"><div class="panel form-card"><h2>Record Movement</h2><p class="muted">An OUT movement cannot exceed the currently available units.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrfToken())?>"><label>Product *<select required name="product_id"><option value="">Select product</option><?php foreach($products as $p):?><option value="<?=h($p['id'])?>" <?=((string)$item['product_id']===(string)$p['id'])?'selected':''?>><?=h($p['product_name'])?> (<?=h($p['quantity'])?> units)</option><?php endforeach;?></select></label>
<label>Movement type *<select name="movement_type"><option value="IN" <?=$item['movement_type']==='IN'?'selected':''?>>IN — Add units</option><option value="OUT" <?=$item['movement_type']==='OUT'?'selected':''?>>OUT — Remove units</option></select></label>
<label>Quantity *<input required type="number" step="1" min="1" name="quantity" value="<?=h($item['quantity'])?>"></label>
<button class="btn primary wide" type="submit" <?=!$products?'disabled':''?>>Record Stock Movement</button></form></div>
<div class="panel table-wrap"><div class="table-title"><h2>Recent Transactions</h2><span class="muted">Latest 50</span></div><table><thead><tr><th>Product</th><th>Movement</th><th>Units</th><th>Date</th></tr></thead><tbody>
<?php foreach($movements as $m):?><tr><td><strong><?=h($m['product_name'])?></strong><small class="block mono"><?=h($m['product_code'])?></small></td><td><span class="pill <?=$m['movement_type']==='IN'?'good':'warn'?>"><?=h($m['movement_type'])?></span></td><td><strong><?=h($m['quantity'])?></strong></td><td><?=h($m['created_at'])?></td></tr><?php endforeach;if(!$movements):?><tr><td colspan="4" class="empty">No stock movements yet.</td></tr><?php endif;?></tbody></table></div></div>
<?php renderFooter(); ?>
