<?php
$pageTitle = 'Doctors';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_doctors');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (validateCSRF($_POST['csrf_token'] ?? '')) {
        $pdo->prepare("INSERT INTO doctors (name, specialization, hospital, phone, pmdc_no) VALUES (?, ?, ?, ?, ?)")
            ->execute([sanitize($_POST['name']), sanitize($_POST['specialization'] ?? ''), sanitize($_POST['hospital'] ?? ''), sanitize($_POST['phone'] ?? ''), sanitize($_POST['pmdc_no'] ?? '')]);
        logAudit('create', 'doctors', $pdo->lastInsertId());
        setFlashMessage('success', 'Doctor added.');
    }
    header("Location: " . APP_URL . "/modules/doctors/index.php"); exit;
}

$doctors = $pdo->query("SELECT * FROM doctors WHERE status = 'active' ORDER BY name")->fetchAll();
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-success flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header">
            <h4><i class="fas fa-user-doctor me-2"></i>Doctors</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal"><i class="fas fa-plus me-1"></i>Add Doctor</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Name</th><th>Specialization</th><th>Hospital</th><th>Phone</th><th>PMDC No</th></tr></thead>
                <tbody><?php foreach($doctors as $i => $d): ?>
                <tr><td><?= $i+1 ?></td><td><?= sanitize($d['name']) ?></td><td><?= sanitize($d['specialization']) ?></td><td><?= sanitize($d['hospital']) ?></td><td><?= sanitize($d['phone']) ?></td><td><?= sanitize($d['pmdc_no']) ?></td></tr>
                <?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addDoctorModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST"><?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title">Add Doctor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Specialization</label><input type="text" name="specialization" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Hospital/Clinic</label><input type="text" name="hospital" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
            <div class="mb-3"><label class="form-label">PMDC No</label><input type="text" name="pmdc_no" class="form-control"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
</div></div></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
