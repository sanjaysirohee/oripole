<footer class="footer">Copyright &copy; <?php echo date('Y'); ?> OriPole. Powered by Veloxn Private Limited. All Rights Reserved.</footer>
</div>

<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<script src="dist/js/waves.js"></script>
<script src="dist/js/sidebarmenu.js"></script>
<script src="dist/js/custom.min.js"></script>
<script src="assets/node_modules/raphael/raphael-min.js"></script>
<script src="assets/node_modules/morrisjs/morris.min.js"></script>
<script src="assets/node_modules/jquery-sparkline/jquery.sparkline.min.js"></script>
<script src="assets/node_modules/toast-master/js/jquery.toast.js"></script>
<script src="assets/node_modules/peity/jquery.peity.min.js"></script>
<script src="assets/node_modules/peity/jquery.peity.init.js"></script>
<script src="dist/js/dashboard1.js"></script>
<script src="assets/node_modules/sticky-kit-master/dist/sticky-kit.min.js"></script>
<script src="dist/js/pages/custom.min.js"></script>
<script src="assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
<script src="dist/js/pages/mask.init.js"></script>
<script src="assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        if ($('.mydatepicker').length) {
            jQuery('.mydatepicker').datepicker();
        }

        if ($('#myTable').length) {
            $('#myTable').DataTable();
        }

        if ($('#example23').length) {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        }

        if ($('#queryTable').length) {
            $('#queryTable').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100, 200],
                ordering: true,
                searching: true,
                paging: true,
                info: true,
                scrollX: true
            });
        }

        if ($('.summernote').length && $.fn.summernote) {
            $('.summernote').summernote({
                height: 350,
                focus: false
            });
        }
    });
</script>

<script src="https://cdn.ckeditor.com/4.11.1/standard-all/ckeditor.js"></script>
<script>
    if (typeof CKEDITOR !== 'undefined' && document.getElementById('editor1')) {
        CKEDITOR.config.extraPlugins = 'justify';
        CKEDITOR.replace('editor1', {
            height: 300,
            filebrowserUploadUrl: "/upload.php",
            filebrowserUploadMethod: "form"
        });
    }
</script>
</body>

</html>