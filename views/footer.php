
</div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables Core -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<!-- DataTables Bootstrap 5 Integration -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

<!-- JSZip (Required for Excel Export) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/3.2.5/js/dataTables.buttons.min.js"></script>

<!-- DataTables Buttons Bootstrap 5 Integration -->
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.bootstrap5.min.js"></script>

<!-- Excel Export Button -->
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.html5.min.js"></script>

<!-- JavaScript for Bootstrap Validation -->
<script>
(function() {
    'use strict';

    const forms = document.querySelectorAll('.needs-validation');

    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');

        }, false);
    });

})();
</script>

<!-- DataTables Initialisation -->
<script>
$(document).ready(function() {

    // Products DataTable
    if ($('#productsTable').length) {
        $('#productsTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            layout: {
                topStart: 'pageLength',
                topEnd: {
                    search: {
                        placeholder: 'Search products...'
                    }
                },
                bottomStart: 'info',
                bottomEnd: 'paging',
                top2Start: {
                    buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="bi bi-file-earmark-excel"></i> Export to Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Portable Tire Inflator Products'
                    }]
                }
            }
        });
    }

    // Customers DataTable
    if ($('#customersTable').length) {
        $('#customersTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            layout: {
                topStart: 'pageLength',
                topEnd: {
                    search: {
                        placeholder: 'Search customers...'
                    }
                },
                bottomStart: 'info',
                bottomEnd: 'paging',
                top2Start: {
                    buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="bi bi-file-earmark-excel"></i> Export to Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Portable Tire Inflator Customers'
                    }]
                }
            }
        });
    }

    // Staffs DataTable
    if ($('#staffsTable').length) {
        $('#staffsTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            layout: {
                topStart: 'pageLength',
                topEnd: {
                    search: {
                        placeholder: 'Search staffs...'
                    }
                },
                bottomStart: 'info',
                bottomEnd: 'paging',
                top2Start: {
                    buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="bi bi-file-earmark-excel"></i> Export to Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Portable Tire Inflator Staffs'
                    }]
                }
            }
        });
    }

    // Orders DataTable
    if ($('#ordersTable').length) {
        $('#ordersTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            layout: {
                topStart: 'pageLength',
                topEnd: {
                    search: {
                        placeholder: 'Search orders...'
                    }
                },
                bottomStart: 'info',
                bottomEnd: 'paging',
                top2Start: {
                    buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="bi bi-file-earmark-excel"></i> Export to Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Portable Tire Inflator Orders'
                    }]
                }
            }
        });
    }

});
</script>

</body>
</html>
