<script>
document.addEventListener("DOMContentLoaded", function () {
    const tableEl = document.querySelector('#kt_ecommerce_products_table');
    if (!tableEl) {
        return;
    }

    const table = new DataTable(tableEl, {
        info: false,
        order: [],
        pageLength: 10,
        autoWidth: false,
        columnDefs: [{ orderable: false, targets: -1 }],
        language: {
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            lengthMenu: 'Tampilkan _MENU_ data',
            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        }
    });

    document.querySelectorAll('[data-kt-ecommerce-product-filter="search"]').forEach(function (input) {
        input.addEventListener('keyup', function () {
            table.search(this.value).draw();
        });
    });
});
</script>
