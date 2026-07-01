<?php
$pageTitle = 'Sales Returns';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_returns');

$pdo = getDBConnection();
$saleId = (int)($_GET['sale_id'] ?? 0);
if (!$saleId) { setFlashMessage('error', 'Sale ID required.'); redirect('modules/pos/sales_list.php'); }

$sale = $pdo->prepare("SELECT s.*, c.name as customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id WHERE s.id = ?");
$sale->execute([$saleId]); $sale = $sale->fetch();
if (!$sale) { redirect('modules/pos/sales_list.php'); }

$items = $pdo->prepare("SELECT si.*, m.brand_name, m.strength, m.strips_per_box, m.tablets_per_strip FROM sale_items si JOIN medicines m ON si.medicine_id = m.id WHERE si.sale_id = ?");
$items->execute([$saleId]); $items = $items->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-undo me-2"></i>Create Return for <?= $sale['invoice_number'] ?></h4>
            <a href="<?= APP_URL ?>/modules/pos/sales_list.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a></div>
        <div class="card mb-3"><div class="card-body row">
            <div class="col-md-3"><strong>Invoice:</strong> <?= $sale['invoice_number'] ?></div>
            <div class="col-md-3"><strong>Date:</strong> <?= formatDate($sale['sale_date']) ?></div>
            <div class="col-md-3"><strong>Customer:</strong> <?= sanitize($sale['customer_name'] ?? 'Walk-in') ?></div>
            <div class="col-md-3"><strong>Total:</strong> <?= formatCurrency($sale['total_amount']) ?></div>
        </div></div>
        <div class="card"><div class="card-body">
            <form id="returnForm"><input type="hidden" name="sale_id" value="<?= $saleId ?>"><input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                <div class="mb-3"><label class="form-label">Reason</label><select name="reason" id="retReason" class="form-select"><option>Customer Return</option><option>Damaged</option><option>Wrong Medicine</option><option>Expired</option><option>Other</option></select></div>
                <table class="table table-bordered"><thead><tr><th><input type="checkbox" id="selAll"></th><th>Medicine</th><th>Batch</th><th>Sold</th><th>Return Qty</th><th>Unit</th><th>Price</th><th>Amount</th></tr></thead><tbody>
                    <?php foreach($items as $item): ?>
                    <tr><td><input type="checkbox" class="retCheck" data-id="<?= $item['id'] ?>" data-med="<?= $item['medicine_id'] ?>" data-batch="<?= $item['batch_id'] ?>" data-unit="<?= $item['unit'] ?>" data-price="<?= $item['unit_price'] ?>" data-max="<?= $item['quantity'] ?>"></td>
                        <td><?= sanitize($item['brand_name']) ?> <?= $item['strength'] ?></td><td><?= $item['batch_number'] ?></td><td><?= $item['quantity'] ?> <?= $item['unit'] ?></td>
                        <td><input type="number" class="form-control form-control-sm retQty" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['quantity'] ?>" style="width:70px" disabled></td>
                        <td><?= $item['unit'] ?></td><td><?= formatCurrency($item['unit_price']) ?></td><td class="retAmt">-</td></tr>
                    <?php endforeach; ?>
                </tbody><tfoot><tr><td colspan="7" class="text-end"><strong>Total Return:</strong></td><td><strong id="retTotal">Rs. 0.00</strong></td></tr></tfoot></table>
                <div class="text-end"><button type="button" class="btn btn-danger" id="btnReturn" disabled><i class="fas fa-undo me-1"></i>Process Return</button></div>
            </form>
        </div></div>
    </div>
</div>
<?php $extraJS = '<script>
$("#selAll").on("change",function(){$(".retCheck").prop("checked",$(this).is(":checked")).trigger("change");});
$(".retCheck").on("change",function(){$(this).closest("tr").find(".retQty").prop("disabled",!$(this).is(":checked"));calc();});
$(".retQty").on("input",calc);
function calc(){var t=0,has=false;$(".retCheck:checked").each(function(){has=true;var r=$(this).closest("tr"),q=parseInt(r.find(".retQty").val())||0,p=parseFloat($(this).data("price"));var a=q*p;r.find(".retAmt").text("Rs. "+a.toFixed(2));t+=a;});$(".retCheck:not(:checked)").each(function(){$(this).closest("tr").find(".retAmt").text("-");});$("#retTotal").text("Rs. "+t.toFixed(2));$("#btnReturn").prop("disabled",!has);}
$("#btnReturn").on("click",function(){
    var items=[];$(".retCheck:checked").each(function(){var r=$(this).closest("tr");items.push({sale_item_id:$(this).data("id"),medicine_id:$(this).data("med"),batch_id:$(this).data("batch"),quantity:parseInt(r.find(".retQty").val()),unit:$(this).data("unit"),unit_price:parseFloat($(this).data("price"))});});
    if(!items.length)return;
    Swal.fire({title:"Confirm Return?",icon:"warning",showCancelButton:true,confirmButtonText:"Process"}).then(r=>{if(r.isConfirmed){
        $.ajax({url:"'.APP_URL.'/ajax/sales_return.php",method:"POST",contentType:"application/json",data:JSON.stringify({sale_id:'.$saleId.',csrf_token:$("[name=csrf_token]").val(),reason:$("#retReason").val(),items:items}),success:function(r){if(r.success)Swal.fire("Done",r.message+" #"+r.return_number,"success").then(()=>location.href="'.APP_URL.'/modules/sales_returns/index.php");else Swal.fire("Error",r.message,"error");},error:function(){Swal.fire("Error","Server error","error");}});
    }});
});
</script>'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
