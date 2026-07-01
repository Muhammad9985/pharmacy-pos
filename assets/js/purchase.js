/**
 * Purchase Module - JavaScript
 * Handles dynamic item rows with batch-wise pricing
 */

let itemRowIndex = 0;

$(document).ready(function() {
    addItemRow(); // Start with one row

    $('#addItemRow').on('click', addItemRow);
    $('#purchaseDiscount').on('input', calculatePurchaseTotals);
    $('#btnSavePurchase').on('click', savePurchase);
});

function addItemRow() {
    let options = '<option value="">Select Medicine</option>';
    medicinesData.forEach(m => {
        options += `<option value="${m.id}" data-strips="${m.strips_per_box}" data-tablets="${m.tablets_per_strip}" data-markup="${m.markup_percentage}">${m.brand_name} ${m.strength || ''}</option>`;
    });

    const html = `<tr id="row_${itemRowIndex}">
        <td><select class="form-select form-select-sm medicine-select" data-row="${itemRowIndex}">${options}</select></td>
        <td><input type="text" class="form-control form-control-sm" id="batch_${itemRowIndex}" placeholder="Batch #"></td>
        <td><input type="date" class="form-control form-control-sm" id="expiry_${itemRowIndex}"></td>
        <td><input type="number" class="form-control form-control-sm qty-box" id="qty_${itemRowIndex}" value="1" min="1" data-row="${itemRowIndex}"></td>
        <td><input type="number" step="0.01" class="form-control form-control-sm pp-box" id="pp_${itemRowIndex}" value="0" data-row="${itemRowIndex}"></td>
        <td><input type="number" step="0.01" class="form-control form-control-sm sp-box" id="spbox_${itemRowIndex}" value="0"></td>
        <td><input type="number" step="0.01" class="form-control form-control-sm sp-strip" id="spstrip_${itemRowIndex}" value="0"></td>
        <td><input type="number" step="0.01" class="form-control form-control-sm sp-tab" id="sptab_${itemRowIndex}" value="0"></td>
        <td><input type="text" class="form-control form-control-sm row-total" id="total_${itemRowIndex}" readonly value="0.00"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${itemRowIndex})"><i class="fas fa-times"></i></button></td>
    </tr>`;

    $('#itemsBody').append(html);
    
    // Bind events for new row
    $(`#qty_${itemRowIndex}, #pp_${itemRowIndex}`).on('input', function() {
        calculateRowTotal($(this).data('row'));
    });

    // Auto-calculate selling prices based on markup when purchase price changes
    $(`#pp_${itemRowIndex}`).on('change', function() {
        const row = $(this).data('row');
        autoCalcSellingPrices(row);
    });

    itemRowIndex++;
}

function autoCalcSellingPrices(row) {
    const select = $(`#row_${row} .medicine-select`);
    const selected = select.find(':selected');
    const markup = parseFloat(selected.data('markup')) || 0;
    const strips = parseInt(selected.data('strips')) || 1;
    const tablets = parseInt(selected.data('tablets')) || 10;
    const ppBox = parseFloat($(`#pp_${row}`).val()) || 0;

    if (markup > 0 && ppBox > 0) {
        const spBox = ppBox + (ppBox * markup / 100);
        const spStrip = spBox / strips;
        const spTab = spStrip / tablets;
        $(`#spbox_${row}`).val(spBox.toFixed(2));
        $(`#spstrip_${row}`).val(spStrip.toFixed(2));
        $(`#sptab_${row}`).val(spTab.toFixed(2));
    }
}

function calculateRowTotal(row) {
    const qty = parseInt($(`#qty_${row}`).val()) || 0;
    const price = parseFloat($(`#pp_${row}`).val()) || 0;
    const total = qty * price;
    $(`#total_${row}`).val(total.toFixed(2));
    calculatePurchaseTotals();
}

function calculatePurchaseTotals() {
    let subtotal = 0;
    $('.row-total').each(function() {
        subtotal += parseFloat($(this).val()) || 0;
    });
    const discount = parseFloat($('#purchaseDiscount').val()) || 0;
    const grandTotal = subtotal - discount;
    $('#purchaseSubtotal').val(subtotal.toFixed(2));
    $('#purchaseTotal').val(grandTotal.toFixed(2));
}

function removeRow(row) {
    $(`#row_${row}`).remove();
    calculatePurchaseTotals();
}

function savePurchase() {
    const supplierId = $('#supplier_id').val();
    const invoiceNumber = $('#invoice_number').val().trim();
    const invoiceDate = $('#invoice_date').val();

    if (!supplierId || !invoiceNumber || !invoiceDate) {
        Swal.fire('Error', 'Please fill supplier, invoice number, and date.', 'error');
        return;
    }

    // Collect items
    const items = [];
    $('#itemsBody tr').each(function() {
        const row = $(this);
        const medicineId = row.find('.medicine-select').val();
        if (!medicineId) return;

        const rowId = row.attr('id').replace('row_', '');
        items.push({
            medicine_id: medicineId,
            batch_number: $(`#batch_${rowId}`).val(),
            expiry_date: $(`#expiry_${rowId}`).val(),
            quantity: parseInt($(`#qty_${rowId}`).val()) || 0,
            purchase_price: parseFloat($(`#pp_${rowId}`).val()) || 0,
            selling_price_box: parseFloat($(`#spbox_${rowId}`).val()) || 0,
            selling_price_strip: parseFloat($(`#spstrip_${rowId}`).val()) || 0,
            selling_price_tablet: parseFloat($(`#sptab_${rowId}`).val()) || 0,
            total: parseFloat($(`#total_${rowId}`).val()) || 0,
            strips_per_box: parseInt(row.find('.medicine-select :selected').data('strips')) || 1,
            tablets_per_strip: parseInt(row.find('.medicine-select :selected').data('tablets')) || 10
        });
    });

    if (items.length === 0) {
        Swal.fire('Error', 'Please add at least one item.', 'error');
        return;
    }

    const data = {
        csrf_token: $('input[name="csrf_token"]').val(),
        supplier_id: supplierId,
        invoice_number: invoiceNumber,
        invoice_date: invoiceDate,
        payment_status: $('#payment_status').val(),
        subtotal: parseFloat($('#purchaseSubtotal').val()) || 0,
        discount: parseFloat($('#purchaseDiscount').val()) || 0,
        total: parseFloat($('#purchaseTotal').val()) || 0,
        paid_amount: parseFloat($('#purchasePaid').val()) || 0,
        notes: $('#notes').val(),
        items: items
    };

    $.ajax({
        url: window.location.pathname.replace('add.php', '') + '../../ajax/purchase_save.php',
        method: 'POST',
        data: JSON.stringify(data),
        contentType: 'application/json',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    window.location.href = window.location.pathname.replace('add.php', 'index.php');
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Server error occurred.', 'error');
        }
    });
}
