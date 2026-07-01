/**
 * PharmaPOS - POS Module JavaScript
 * Handles search, cart, pricing (batch-wise), and sale completion
 */

const APP_URL = $('#appUrl').val();
const CSRF_TOKEN = $('#csrfToken').val();
let cart = [];
let searchTimeout = null;

$(document).ready(function() {
    // Initialize Select2
    $('#customerSelect').select2({ theme: 'bootstrap-5', width: '100%', placeholder: 'Walk-in Customer' });

    // Product card click - add to cart
    $(document).on('click', '.product-card', function() {
        const itemData = $(this).data('item');
        if (itemData) {
            addToCart(itemData);
        }
    });

    // Category filter
    $('#categoryFilter').on('change', function() {
        const cat = $(this).val().toLowerCase();
        $('.product-card').each(function() {
            if (!cat || $(this).data('category').toLowerCase() === cat) {
                $(this).removeClass('hidden');
            } else {
                $(this).addClass('hidden');
            }
        });
    });

    // Medicine Search (also filters the grid in real-time)
    $('#medicineSearch').on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim().toLowerCase();
        
        if (query.length === 0) {
            // Show all cards, hide search results
            $('.product-card').removeClass('hidden');
            $('#searchResults').hide();
            return;
        }

        // Filter the visible grid
        $('.product-card').each(function() {
            const name = ($(this).data('name') || '').toLowerCase();
            const generic = ($(this).data('generic') || '').toLowerCase();
            if (name.includes(query) || generic.includes(query)) {
                $(this).removeClass('hidden');
            } else {
                $(this).addClass('hidden');
            }
        });

        // Also do AJAX search for items not in grid (out of stock etc)
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => searchMedicines(query), 400);
        }
    });

    // Close search results on outside click
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.pos-search-bar, .pos-search-results').length) {
            $('#searchResults').hide();
        }
    });

    // Discount & payment change events
    $('#discountAmount, #discountType').on('change input', calculateTotals);
    $('#paidAmount').on('input', calculateChange);
    $('input[name="paymentMethod"]').on('change', function() {
        if ($(this).val() === 'Cash') {
            $('#paidAmount').prop('readonly', false).val('');
        } else if ($(this).val() === 'Credit') {
            $('#paidAmount').prop('readonly', true).val('0');
        } else {
            $('#paidAmount').prop('readonly', false).val('');
        }
    });

    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        if (e.key === 'F9') { e.preventDefault(); $('#btnCompleteSale').click(); }
        if (e.key === 'F2') { e.preventDefault(); $('#medicineSearch').focus(); }
        if (e.key === 'Escape') { $('#searchResults').hide(); $('#medicineSearch').val(''); $('.product-card').removeClass('hidden'); }
    });

    // Complete Sale
    $('#btnCompleteSale').on('click', completeSale);
    // Hold Sale
    $('#btnHoldSale').on('click', holdSale);
    // Recall Sale
    $('#btnRecallSale').on('click', openRecallModal);
    // Clear Cart
    $('#btnClearCart').on('click', function() {
        if (cart.length === 0) return;
        Swal.fire({
            title: 'Clear Cart?', text: 'Remove all items?', icon: 'warning',
            showCancelButton: true, confirmButtonText: 'Yes, Clear'
        }).then((r) => { if (r.isConfirmed) { cart = []; renderCart(); } });
    });
});

// ==========================================
// RECALL HELD SALES
// ==========================================

function openRecallModal() {
    $('#recallModal').modal('show');
    $('#heldSalesLoading').show();
    $('#heldSalesEmpty').hide();
    $('#heldSalesTable').hide();

    $.ajax({
        url: APP_URL + '/ajax/pos_held.php?action=list',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#heldSalesLoading').hide();
            if (!response.success || !response.sales || response.sales.length === 0) {
                $('#heldSalesEmpty').show();
                return;
            }
            let html = '';
            response.sales.forEach(function(sale) {
                html += `<tr>
                    <td><strong>${sale.invoice_number}</strong></td>
                    <td>${sale.customer_name || 'Walk-in'}</td>
                    <td><span class="badge bg-info">${sale.item_count} items</span></td>
                    <td>${sale.total_formatted}</td>
                    <td><small>${sale.created_at}</small></td>
                    <td>
                        <button class="btn btn-sm btn-primary btn-recall-sale" data-id="${sale.id}">
                            <i class="fas fa-cart-plus me-1"></i>Load
                        </button>
                    </td>
                </tr>`;
            });
            $('#heldSalesBody').html(html);
            $('#heldSalesTable').show();
        },
        error: function() {
            $('#heldSalesLoading').hide();
            $('#heldSalesEmpty').show();
        }
    });
}

// Load a held sale into cart
$(document).on('click', '.btn-recall-sale', function() {
    const saleId = $(this).data('id');
    const btn = $(this);
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

    $.ajax({
        url: APP_URL + '/ajax/pos_held.php?action=recall&sale_id=' + saleId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                // Clear current cart and load held items
                cart = [];
                response.items.forEach(function(item) {
                    cart.push(item);
                });
                renderCart();

                // Set customer if any
                if (response.customer_id) {
                    $('#customerSelect').val(response.customer_id).trigger('change');
                }

                // Set discount
                if (response.discount_amount > 0) {
                    $('#discountAmount').val(response.discount_amount);
                    $('#discountType').val(response.discount_type);
                }

                calculateTotals();
                $('#recallModal').modal('hide');
                Swal.fire({
                    toast: true, position: 'top-end', icon: 'success',
                    title: 'Sale loaded into cart', showConfirmButton: false, timer: 2000
                });
            } else {
                Swal.fire('Error', response.message, 'error');
                btn.prop('disabled', false).html('<i class="fas fa-cart-plus me-1"></i>Load');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to recall sale.', 'error');
            btn.prop('disabled', false).html('<i class="fas fa-cart-plus me-1"></i>Load');
        }
    });
});

// Search medicines via AJAX
function searchMedicines(query) {
    $.ajax({
        url: APP_URL + '/ajax/pos_search.php',
        method: 'GET',
        data: { q: query },
        dataType: 'json',
        success: function(results) {
            if (results.length === 0) {
                $('#searchResults').html('<p class="text-center text-muted p-3">No medicines found</p>').show();
                return;
            }
            let html = '';
            results.forEach(function(med) {
                const stockDisplay = med.stock_display || '0';
                const priceInfo = med.pricing_mode === 'batch_wise' 
                    ? `Batch Price: Box ${med.batch_price_box || '-'} | Strip ${med.batch_price_strip || '-'} | Tab ${med.batch_price_tablet || '-'}`
                    : `Box: Rs.${med.default_selling_price_box} | Strip: Rs.${med.default_selling_price_strip} | Tab: Rs.${med.default_selling_price_tablet}`;
                
                html += `<div class="search-item" onclick='addToCart(${JSON.stringify(med)})'>
                    <div class="d-flex justify-content-between">
                        <span class="medicine-name">${med.brand_name} ${med.strength || ''}</span>
                        <span class="badge ${med.total_stock > 0 ? 'bg-success' : 'bg-danger'}">${stockDisplay}</span>
                    </div>
                    <div class="medicine-info">
                        ${med.generic_name || ''} | ${med.category || ''} | ${med.barcode || 'No barcode'}
                    </div>
                    <div class="medicine-info text-primary">${priceInfo}</div>
                </div>`;
            });
            $('#searchResults').html(html).show();
        }
    });
}

// Add medicine to cart with batch-wise pricing
function addToCart(medicine) {
    $('#searchResults').hide();
    $('#medicineSearch').val('').focus();

    if (medicine.total_stock <= 0) {
        Swal.fire('Out of Stock', 'This medicine is out of stock.', 'error');
        return;
    }

    // Check if already in cart (same medicine and batch)
    const existingIndex = cart.findIndex(item => item.medicine_id === medicine.id && item.batch_id === medicine.batch_id);
    
    if (existingIndex >= 0) {
        cart[existingIndex].quantity += 1;
    } else {
        cart.push({
            medicine_id: medicine.id,
            brand_name: medicine.brand_name,
            strength: medicine.strength || '',
            batch_id: medicine.batch_id,
            batch_number: medicine.batch_number || '',
            expiry_date: medicine.expiry_date || '',
            unit: 'Tablet',
            quantity: 1,
            strips_per_box: medicine.strips_per_box,
            tablets_per_strip: medicine.tablets_per_strip,
            // Batch-wise prices
            price_box: parseFloat(medicine.batch_price_box) || parseFloat(medicine.default_selling_price_box) || 0,
            price_strip: parseFloat(medicine.batch_price_strip) || parseFloat(medicine.default_selling_price_strip) || 0,
            price_tablet: parseFloat(medicine.batch_price_tablet) || parseFloat(medicine.default_selling_price_tablet) || 0,
            cost_price: parseFloat(medicine.batch_cost_price) || 0,
            discount: 0,
            tax_rate: parseFloat(medicine.tax_rate) || 0,
            tax_applicable: medicine.tax_applicable,
            available_stock: medicine.total_stock,
            pricing_mode: medicine.pricing_mode
        });
    }

    renderCart();
}

// Render cart table
function renderCart() {
    if (cart.length === 0) {
        $('#emptyCart').show();
        $('#cartTable').hide();
        $('#btnCompleteSale').prop('disabled', true);
        $('#cartCount').text('0');
        calculateTotals();
        return;
    }

    $('#emptyCart').hide();
    $('#cartTable').show();
    $('#btnCompleteSale').prop('disabled', false);
    $('#cartCount').text(cart.length);

    let html = '';
    cart.forEach(function(item, index) {
        const unitPrice = getUnitPrice(item);
        const lineTotal = (unitPrice * item.quantity) - item.discount;
        
        html += `<tr>
            <td>
                <strong>${item.brand_name}</strong>
                <small class="d-block text-muted">${item.strength}</small>
            </td>
            <td><small>${item.batch_number}<br>${item.expiry_date}</small></td>
            <td>
                <input type="number" class="form-control form-control-sm qty-input" value="${item.quantity}" min="1" 
                       onchange="updateQty(${index}, this.value)">
            </td>
            <td>
                <select class="form-select form-select-sm unit-select" onchange="updateUnit(${index}, this.value)">
                    <option value="Tablet" ${item.unit === 'Tablet' ? 'selected' : ''}>Tab</option>
                    <option value="Strip" ${item.unit === 'Strip' ? 'selected' : ''}>Strip</option>
                    <option value="Box" ${item.unit === 'Box' ? 'selected' : ''}>Box</option>
                </select>
            </td>
            <td>Rs.${unitPrice.toFixed(2)}</td>
            <td>
                <input type="number" class="form-control form-control-sm disc-input" value="${item.discount}" min="0" step="0.5"
                       onchange="updateDiscount(${index}, this.value)">
            </td>
            <td><strong>Rs.${lineTotal.toFixed(2)}</strong></td>
            <td>
                <button class="btn btn-sm btn-outline-danger" onclick="removeItem(${index})"><i class="fas fa-times"></i></button>
            </td>
        </tr>`;
    });

    $('#cartBody').html(html);
    calculateTotals();
}

// Get unit price based on selected unit (batch-wise)
function getUnitPrice(item) {
    switch(item.unit) {
        case 'Box': return item.price_box;
        case 'Strip': return item.price_strip;
        case 'Tablet': default: return item.price_tablet;
    }
}

// Get cost price per unit for profit calculation
function getCostPerUnit(item) {
    // cost_price is per tablet (base unit)
    switch(item.unit) {
        case 'Box': return item.cost_price * item.strips_per_box * item.tablets_per_strip;
        case 'Strip': return item.cost_price * item.tablets_per_strip;
        case 'Tablet': default: return item.cost_price;
    }
}

// Update quantity
function updateQty(index, qty) {
    qty = parseInt(qty) || 1;
    if (qty < 1) qty = 1;
    cart[index].quantity = qty;
    renderCart();
}

// Update unit
function updateUnit(index, unit) {
    cart[index].unit = unit;
    renderCart();
}

// Update discount
function updateDiscount(index, disc) {
    cart[index].discount = parseFloat(disc) || 0;
    renderCart();
}

// Remove item
function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
}

// Calculate totals
function calculateTotals() {
    let subtotal = 0;
    let totalTax = 0;

    cart.forEach(function(item) {
        const unitPrice = getUnitPrice(item);
        const lineTotal = (unitPrice * item.quantity) - item.discount;
        subtotal += lineTotal;
        
        if (item.tax_applicable) {
            totalTax += lineTotal * (item.tax_rate / 100);
        }
    });

    const discountVal = parseFloat($('#discountAmount').val()) || 0;
    const discountType = $('#discountType').val();
    let discountTotal = discountType === 'percentage' ? (subtotal * discountVal / 100) : discountVal;
    
    const grandTotal = subtotal - discountTotal + totalTax;

    $('#subtotal').text('Rs. ' + subtotal.toFixed(2));
    $('#taxAmount').text('Rs. ' + totalTax.toFixed(2));
    $('#grandTotal').html('<strong>Rs. ' + Math.round(grandTotal) + '</strong>');

    calculateChange();
}

// Calculate change
function calculateChange() {
    const grandTotal = parseFloat($('#grandTotal').text().replace(/[^0-9.]/g, '')) || 0;
    const paid = parseFloat($('#paidAmount').val()) || 0;
    const change = paid - grandTotal;
    $('#changeAmount').val('Rs. ' + (change > 0 ? change.toFixed(2) : '0.00'));
}

// Complete Sale
function completeSale() {
    if (cart.length === 0) return;

    const grandTotal = parseFloat($('#grandTotal').text().replace(/[^0-9.]/g, '')) || 0;
    const paymentMethod = $('input[name="paymentMethod"]:checked').val();
    const paidAmount = parseFloat($('#paidAmount').val()) || 0;

    if (paymentMethod === 'Cash' && paidAmount < grandTotal) {
        Swal.fire('Insufficient Amount', 'Paid amount is less than the total.', 'warning');
        return;
    }

    const saleData = {
        csrf_token: CSRF_TOKEN,
        customer_id: $('#customerSelect').val() || null,
        items: cart.map(item => ({
            medicine_id: item.medicine_id,
            batch_id: item.batch_id,
            batch_number: item.batch_number,
            quantity: item.quantity,
            unit: item.unit,
            unit_price: getUnitPrice(item),
            cost_price: getCostPerUnit(item),
            discount: item.discount,
            tax_rate: item.tax_rate,
            tax_applicable: item.tax_applicable,
            strips_per_box: item.strips_per_box,
            tablets_per_strip: item.tablets_per_strip
        })),
        subtotal: parseFloat($('#subtotal').text().replace(/[^0-9.]/g, '')) || 0,
        discount_amount: parseFloat($('#discountAmount').val()) || 0,
        discount_type: $('#discountType').val(),
        tax_amount: parseFloat($('#taxAmount').text().replace(/[^0-9.]/g, '')) || 0,
        total_amount: grandTotal,
        paid_amount: paidAmount,
        payment_method: paymentMethod,
        sale_status: 'completed'
    };

    $.ajax({
        url: APP_URL + '/ajax/pos_sale.php',
        method: 'POST',
        data: JSON.stringify(saleData),
        contentType: 'application/json',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Sale Completed!',
                    html: `Invoice: <strong>${response.invoice_number}</strong><br>Total: <strong>Rs. ${grandTotal.toFixed(2)}</strong>`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Print Receipt',
                    cancelButtonText: 'New Sale'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open(APP_URL + '/modules/pos/receipt.php?id=' + response.sale_id, '_blank');
                    }
                    // Reset POS
                    cart = [];
                    renderCart();
                    $('#customerSelect').val('').trigger('change');
                    $('#discountAmount').val(0);
                    $('#paidAmount').val(0);
                    $('#medicineSearch').focus();
                });
            } else {
                Swal.fire('Error', response.message || 'Sale failed.', 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Server error. Please try again.', 'error');
        }
    });
}

// Hold Sale
function holdSale() {
    if (cart.length === 0) return;
    
    // Calculate totals directly from cart data
    let subtotal = 0;
    let totalTax = 0;
    cart.forEach(function(item) {
        const unitPrice = getUnitPrice(item);
        const lineTotal = (unitPrice * item.quantity) - item.discount;
        subtotal += lineTotal;
        if (item.tax_applicable) {
            totalTax += lineTotal * (item.tax_rate / 100);
        }
    });
    const discountVal = parseFloat($('#discountAmount').val()) || 0;
    const discountType = $('#discountType').val();
    const discountTotal = discountType === 'percentage' ? (subtotal * discountVal / 100) : discountVal;
    const grandTotal = subtotal - discountTotal + totalTax;

    const saleData = {
        csrf_token: CSRF_TOKEN,
        customer_id: $('#customerSelect').val() || null,
        items: cart.map(item => ({
            medicine_id: item.medicine_id, batch_id: item.batch_id, batch_number: item.batch_number,
            quantity: item.quantity, unit: item.unit, unit_price: getUnitPrice(item),
            cost_price: getCostPerUnit(item), discount: item.discount,
            tax_rate: item.tax_rate, tax_applicable: item.tax_applicable,
            strips_per_box: item.strips_per_box, tablets_per_strip: item.tablets_per_strip
        })),
        subtotal: subtotal,
        discount_amount: discountVal,
        discount_type: discountType,
        tax_amount: totalTax,
        total_amount: grandTotal,
        paid_amount: 0,
        payment_method: 'Cash',
        sale_status: 'held'
    };

    $.ajax({
        url: APP_URL + '/ajax/pos_sale.php',
        method: 'POST',
        data: JSON.stringify(saleData),
        contentType: 'application/json',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Held', 'Sale has been put on hold.', 'info');
                cart = [];
                renderCart();
            }
        }
    });
}
