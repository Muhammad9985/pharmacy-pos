<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_settings');

$pdo = getDBConnection();
$backups = $pdo->query("SELECT bl.*, u.full_name as by_name FROM backup_logs bl LEFT JOIN users u ON bl.created_by = u.id ORDER BY bl.created_at DESC")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-database me-2"></i>Database Backup</h4>
            <button class="btn btn-primary" id="btnBackup"><i class="fas fa-download me-1"></i>Create Backup</button></div>
        <div class="table-card"><table class="table table-hover datatable">
            <thead><tr><th>#</th><th>Filename</th><th>Size</th><th>Type</th><th>Status</th><th>By</th><th>Date</th><th>Action</th></tr></thead>
            <tbody><?php foreach($backups as $i => $b): ?>
            <tr><td><?= $i+1 ?></td><td><code><?= sanitize($b['filename']) ?></code></td><td><?= round(($b['file_size'] ?? 0)/1024, 1) ?> KB</td><td><?= $b['backup_type'] ?></td><td><span class="badge bg-success"><?= $b['status'] ?></span></td><td><?= sanitize($b['by_name'] ?? 'System') ?></td><td><?= formatDateTime($b['created_at']) ?></td>
                <td><a href="<?= APP_URL ?>/ajax/backup.php?action=download&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-success"><i class="fas fa-download"></i></a></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </div>
</div>
<?php $extraJS = '<script>
$("#btnBackup").on("click", function(){
    var btn=$(this);
    Swal.fire({title:"Create Backup?",icon:"question",showCancelButton:true,confirmButtonText:"Yes"}).then(r=>{
        if(r.isConfirmed){
            btn.prop("disabled",true).html("<i class=\"fas fa-spinner fa-spin me-1\"></i>Creating...");
            $.get("'.APP_URL.'/ajax/backup.php?action=create",function(r){
                if(r.success){Swal.fire("Done",r.message,"success").then(()=>location.reload());}
                else{Swal.fire("Error",r.message,"error");btn.prop("disabled",false).html("<i class=\"fas fa-download me-1\"></i>Create Backup");}
            },"json").fail(function(){Swal.fire("Error","Server error","error");btn.prop("disabled",false);});
        }
    });
});
</script>'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
