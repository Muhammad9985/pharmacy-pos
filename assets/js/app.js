/**
 * PharmaPOS - Main Application JavaScript
 */

$(document).ready(function() {
    // Sidebar Toggle
    $('#sidebarToggle').on('click', function() {
        $('body').toggleClass('sidebar-collapsed');
        if ($(window).width() <= 992) {
            $('body').toggleClass('sidebar-open');
        }
    });

    // Initialize DataTables
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            responsive: true,
            pageLength: 25,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
            }
        });
    }

    // Initialize Select2
    if ($('.select2').length) {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    }

    // Flash message auto-hide
    setTimeout(function() {
        $('.flash-message').fadeOut(500, function() {
            $(this).remove();
        });
    }, 4000);

    // CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Confirmation dialogs for delete actions
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        var url = $(this).attr('href') || $(this).data('url');
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });

    // Toast notification function
    window.showToast = function(icon, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
        Toast.fire({ icon: icon, title: message });
    };

    // Load notifications
    loadNotifications();
});

// Load notifications count
function loadNotifications() {
    $.ajax({
        url: window.APP_URL + '/ajax/notifications.php',
        method: 'GET',
        data: { action: 'count' },
        dataType: 'json',
        success: function(response) {
            if (response.count > 0) {
                $('#notifCount').text(response.count).show();
            }
        }
    });
}

// Format currency
function formatCurrency(amount) {
    return 'Rs. ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}
