<!-- Vendor scripts -->
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/pacejs/pace.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/datatables/datatables.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/summernote/dist/summernote-bs4.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/popper/popper.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/bootstrap3-typeahead/bootstrap3-typeahead.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/custom/js/custom.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/nestable/jquery.nestable.js"></script>



<!-- <script>
    $(document).ready(function () {

        $('.summernote').summernote();

    });
</script> -->


<script>
    ClassicEditor
        .create(document.querySelector('#addJob'))
        .catch(error => {
            console.error(error);
    });
</script>

<script>
    ClassicEditor
        .create(document.querySelector('#reply'))
        .catch(error => {
            console.error(error);
    });
</script>

<script>
    $(document).ready(function () {

        $('#tableExample1').DataTable({
            "dom": 't'
        });

        $('#tableExample2').DataTable({
            "dom": "<'row'<'col-sm-6'l><'col-sm-6'f>>t<'row'<'col-sm-6'i><'col-sm-6'p>>",
            "lengthMenu": [[6, 25, 50, -1], [6, 25, 50, "All"]],
            "iDisplayLength": 6,
        });

        $('#tableExample3').DataTable({
            dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>tp",
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            buttons: [
                {extend: 'copy', className: 'btn-sm'},
                {extend: 'csv', title: 'ExampleFile', className: 'btn-sm'},
                // {extend: 'pdf', title: 'ExampleFile', className: 'btn-sm'},
                {extend: 'print', className: 'btn-sm'}
            ]
        });

    });

    // $(document).ready(function () {

    // $('.summernote').summernote();

    // });
</script>

<!-- App scripts -->
<script src="<?php echo base_url(); ?>master_assets/assets/scripts/luna.js"></script>

<script>
    $(document).ready(function () {

        // Log for nestable list
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target),
                    output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            } else {
                output.val('JSON browser support required for this demo.');
            }
        };

        // Activate Nestable for list 1
        $('#nestable').nestable({
            group: 1
        }).on('change', updateOutput);


        // Output initial serialised data
        updateOutput($('#nestable').data('output', $('#nestable-output')));

    });
</script>
</body>


<!-- Mirrored from webapplayers.com/luna_admin-v1.4/tableStyles.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Jul 2023 12:54:24 GMT -->
</html>