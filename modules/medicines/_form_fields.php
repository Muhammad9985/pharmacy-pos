<h5 class="mb-3 text-primary"><i class="fas fa-info-circle me-1"></i> Basic Information</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Brand Name <span class="text-danger">*</span></label>
        <input type="text" name="brand_name" class="form-control" value="<?= sanitize($data['brand_name'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Generic Name</label>
        <select name="generic_id" class="form-select select2">
            <option value="">Select Generic</option>
            <?php foreach($generics as $g): ?>
            <option value="<?= $g['id'] ?>" <?= ($data['generic_id'] ?? '') == $g['id'] ? 'selected' : '' ?>><?= sanitize($g['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Strength</label>
        <input type="text" name="strength" class="form-control" placeholder="e.g. 500mg" value="<?= sanitize($data['strength'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
            <option value="">Select</option>
            <?php foreach($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($data['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= sanitize($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Dosage Form</label>
        <select name="dosage_form_id" class="form-select">
            <option value="">Select</option>
            <?php foreach($dosageForms as $d): ?>
            <option value="<?= $d['id'] ?>" <?= ($data['dosage_form_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= sanitize($d['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Manufacturer</label>
        <select name="manufacturer_id" class="form-select select2">
            <option value="">Select</option>
            <?php foreach($manufacturers as $m): ?>
            <option value="<?= $m['id'] ?>" <?= ($data['manufacturer_id'] ?? '') == $m['id'] ? 'selected' : '' ?>><?= sanitize($m['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Default Supplier</label>
        <select name="supplier_id" class="form-select select2">
            <option value="">Select</option>
            <?php foreach($suppliers as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($data['supplier_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= sanitize($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<h5 class="mb-3 text-primary"><i class="fas fa-exchange-alt me-1"></i> Unit Conversion</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Purchase Unit</label>
        <select name="purchase_unit" class="form-select">
            <option value="Box" <?= ($data['purchase_unit'] ?? '') == 'Box' ? 'selected' : '' ?>>Box</option>
            <option value="Strip" <?= ($data['purchase_unit'] ?? '') == 'Strip' ? 'selected' : '' ?>>Strip</option>
            <option value="Tablet" <?= ($data['purchase_unit'] ?? '') == 'Tablet' ? 'selected' : '' ?>>Tablet/Piece</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Strips per Box <span class="text-danger">*</span></label>
        <input type="number" name="strips_per_box" class="form-control" value="<?= $data['strips_per_box'] ?? 1 ?>" min="1" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Tablets per Strip <span class="text-danger">*</span></label>
        <input type="number" name="tablets_per_strip" class="form-control" value="<?= $data['tablets_per_strip'] ?? 10 ?>" min="1" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Pricing Mode</label>
        <select name="pricing_mode" class="form-select">
            <option value="batch_wise" <?= ($data['pricing_mode'] ?? '') == 'batch_wise' ? 'selected' : '' ?>>Batch-Wise</option>
            <option value="uniform" <?= ($data['pricing_mode'] ?? '') == 'uniform' ? 'selected' : '' ?>>Uniform</option>
        </select>
    </div>
</div>

<h5 class="mb-3 text-primary"><i class="fas fa-tags me-1"></i> Default Pricing</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Markup %</label>
        <input type="number" step="0.01" name="markup_percentage" class="form-control" value="<?= $data['markup_percentage'] ?? 0 ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Selling Price / Box</label>
        <input type="number" step="0.01" name="default_selling_price_box" class="form-control" value="<?= $data['default_selling_price_box'] ?? 0 ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Selling Price / Strip</label>
        <input type="number" step="0.01" name="default_selling_price_strip" class="form-control" value="<?= $data['default_selling_price_strip'] ?? 0 ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Selling Price / Tablet</label>
        <input type="number" step="0.01" name="default_selling_price_tablet" class="form-control" value="<?= $data['default_selling_price_tablet'] ?? 0 ?>">
    </div>
</div>

<h5 class="mb-3 text-primary"><i class="fas fa-barcode me-1"></i> Identification & Stock</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Barcode</label>
        <input type="text" name="barcode" class="form-control" value="<?= sanitize($data['barcode'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">SKU</label>
        <input type="text" name="sku" class="form-control" value="<?= sanitize($data['sku'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Min Stock</label>
        <input type="number" name="min_stock_level" class="form-control" value="<?= $data['min_stock_level'] ?? 10 ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Max Stock</label>
        <input type="number" name="max_stock_level" class="form-control" value="<?= $data['max_stock_level'] ?? 1000 ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Reorder Level</label>
        <input type="number" name="reorder_level" class="form-control" value="<?= $data['reorder_level'] ?? 20 ?>">
    </div>
</div>

<h5 class="mb-3 text-primary"><i class="fas fa-cog me-1"></i> Other Settings</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Storage Instructions</label>
        <textarea name="storage_instructions" class="form-control" rows="2"><?= sanitize($data['storage_instructions'] ?? '') ?></textarea>
    </div>
    <div class="col-md-2">
        <label class="form-label">Tax Rate %</label>
        <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?= $data['tax_rate'] ?? 0 ?>">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="prescription_required" class="form-check-input" id="rxReq" <?= !empty($data['prescription_required']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="rxReq">Prescription Required</label>
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="tax_applicable" class="form-check-input" id="taxApp" <?= !empty($data['tax_applicable']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="taxApp">Tax Applicable</label>
        </div>
    </div>
</div>
