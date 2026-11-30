<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$disabled_field = '';
$readonly_field = '';
$dis_readonly_field = '';

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
    $disabled_field = 'disabled="disabled"';
    $readonly_field = 'readonly="readonly"';
    $dis_readonly_field = 'disabled="disabled" readonly="readonly"';
    $view_link = base_url() . 'administrative/Excel_payment_sheet/view_aws_file';
    $put_link = base_url() . 'administrative/Excel_payment_sheet/put';
    $delete_link = base_url() . 'administrative/Excel_payment_sheet/delete';
    $update_status_link = base_url() . 'administrative/Excel_payment_sheet/update_status';
    $filter_link = base_url() . 'administrative/Excel_payment_sheet/filter_data';
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content payment-sheet-header">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <!-- <div>
            <select name="financial_year" id="financial_year" style="width: auto;">
                <option value="">Financial Year</option>
                <option value="1">2021-2022</option>
                <option value="2">2022-2023</option>
            </select>
        </div> -->
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo base_url() . 'administrative/Excel_payment_sheet/post'; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b>New</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <table id="payment_sheet_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>File Name</th>
                <th>Beneficiary A/C No.</th>
                <th>
                    Beneficiary Name
                </th>
                <th>
                Amount
                </th>
                <th>Payment Date</th>
                <th>Invoice No.</th>
                <th>Payment Status</th>
                <th>Remarks</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
        var payment_sheet_list = $('#payment_sheet_list').DataTable({
            responsive: true,
            "processing": true,
            "serverSide": true,
            "pageLength": 20,
            "lengthMenu": [ [20, 40, 50, 100], [20, 40, 50, 100] ],
            "order": [],
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST"
            },
            "columnDefs": [
                {
                    // Disable ordering on all columns EXCEPT 0, 1, 2, 3
                    "targets": [1, 5, 7, 8], // Adjust based on your total number of columns
                    "orderable": false
                }, {"targets": [ 8 ],"width": "7%"},
            ]
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    });


    $("#financial_year").select2({
        width: 'style' // respects the width set via CSS or inline styles
    });
    $(function(){
        $('body').popover({
            selector: '[data-toggle="popover"]',
            trigger: 'hover',
            container:'body',
            html: true,
            animation:false
        }).on('hide.bs.popover', function () {
            if ($(".popover:hover").length) {
            return false;
            }                
        }); 
        
        $('body').on('mouseleave', '.popover', function(){
            $('.popover').popover('hide');
        });
    });
    $(document).on('click', '.list_delete_btn', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');

        swal({
            title: "Are you sure you want to delete payment sheet?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            showLoaderOnConfirm: true
        }, function(isConfirm){
            if(isConfirm){
                $.ajax({
                    url: '<?php echo $delete_link ?>',
                    method: 'POST',
                    data: { id: id },
                    success: function(response) {
                        var response = JSON.parse(response);
                        if(response.is_success){
                            swal("Deleted!", response.msg_string, "success");
                            location.reload();
                        } else {
                            swal("Oops!", response.msg_string, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        swal("Error", "Something went wrong. Try again later.", "error");
                    }
                });
            }
        });
    });

    function downloadFile(url) {
        const iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = url;
        document.body.appendChild(iframe);
    }
    $(document).ready(function() {

        $(document).on('click', '.status-label', function(e) {
            e.stopPropagation(); // prevent immediate document click

            var currentStatus = $(this).text();
            var id = $(this).data('id');

            var selectHtml = `
                <select class="status-select" data-id="${id}">
                    <option value="1" ${currentStatus.trim() == 'Paid' ? 'selected' : ''}>Paid</option>
                    <option value="0" ${currentStatus.trim() == 'Unpaid' ? 'selected' : ''}>Unpaid</option>
                </select>
            `;
            $(this).replaceWith(selectHtml);

        });

        $(document).on('change', '.status-select', function() {
            var newStatus = $(this).val();
            var id = $(this).data('id');
            var selectElement = $(this);

            $.ajax({
                url: '<?= $update_status_link ?>',
                method: 'POST',
                data: {id: id, status: newStatus},
                success: function(response) {
                    response = JSON.parse(response);

                    if(response.is_success){
                        var labelClass = (newStatus == 1) ? 'label-success' : 'label-info';
                        var statusText = (newStatus == 1) ? 'Paid' : 'Unpaid';
                        
                        var newLabel = `<span class="label ${labelClass} status-label" data-id="${id}">${statusText}</span>`;
                        selectElement.replaceWith(newLabel);
                    } else {
                        console.log(response.msg_string);
                    }
                },
                error: function(xhr) {
                    alert('Status update failed.');
                }
            });
        });

        // Handle clicking outside
        $(document).on('click', function(e) {
            var selectElement = $('.status-select');
            if (selectElement.length > 0 && !$(e.target).closest('.select2-container').length) {
                var currentStatus = selectElement.find('option:selected').text();
                var id = selectElement.data('id');
                var currentValue = selectElement.val(); // 1 or 0

                var labelClass = (currentValue == 1) ? 'label-success' : 'label-info';
                var labelHtml = `<span class="label ${labelClass} status-label" data-id="${id}">${currentStatus}</span>`;

                selectElement.next('.select2').remove(); // Remove select2 generated HTML
                selectElement.replaceWith(labelHtml);
            }
        });

        // Prevent click inside select2 from closing it
        $(document).on('click', '.select2-container', function(e) {
            e.stopPropagation();
        });

        });

    // $(".list_edit_btn").on('click', function(e){
    //     e.preventDefault();
    //     var id = $(this).attr('data-id');
    //     $.ajax({
    //         url: '<?php echo $edit_link ?>',
    //         method: 'POST',
    //         data: { id: id },
    //         success: function(response) {
    //             var response = JSON.parse(response);
    //             if(response.is_success){
                   
    //             } else {
    //                 swal("Oops!", response.msg_string, "error");
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             swal("Error", "Something went wrong. Try again later.", "error");
    //         }
    //     });
    // });

</script>