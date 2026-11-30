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
    $getBatchDetails = base_url() . 'administrative/Excel_payment_sheet/get_batch_details';
    $vendorList = getVendorDetails();

}
?>
<style>
    .vendor-list-row.shown i.letter-arrow-exp-icon:before {
        content: '\e9c5' !important;
    }
    .vendor-name{
        display: flex;
        align-items: center;
    }
    .vendor-name-label{
        margin-bottom:2px;
        margin-right:5px;
    }
    .vendor-name-div{
        width:50%;
    }
    .status-label, .status-select{
        cursor : pointer;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content payment-sheet-header">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>

        <div class="col-md-6 vendor-name">
            <label class="control-label vendor-name-label" for="vendor_name_index">Company Name :</label>
            <div class="vendor-name-div">
                <select name="vendor_name_index" id="vendor_name_index" class="form-control">
                    <option value="">Select Company Name</option>
                    <?php foreach ($vendorList as $vendor): ?>
                        <option value="<?php echo $vendor->id; ?>" data-firstname="<?php echo $vendor->first_name; ?>" 
                            data-lastname="<?php echo $vendor->last_name; ?>" <?php echo ($field_value == $vendor->id) ? 'selected' : ''; ?>>
                            <?php echo $vendor->company_name ;  ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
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
                <th>Sr. No</th>
                <th>File Name</th>
                <!-- <th>Beneficiary A/C No.</th> -->
                <!-- <th>Beneficiary Name</th> -->
                <!-- <th>Amount</th> -->
                <th>Payment Date</th>
                <th>Paid Date</th>
                <th>Total Amount</th>
                <!-- <th>Invoice No.</th> -->
                <th>Payment Status</th>
                <!-- <th>Remarks</th> -->
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
        // var payment_sheet_list = $('#payment_sheet_list').DataTable({
        //     responsive: true,
        //     "processing": true,
        //     "serverSide": true,
        //     "pageLength": 20,
        //     "lengthMenu": [ [20, 40, 50, 100], [20, 40, 50, 100] ],
        //     "order": [],
        //     "ajax": {
        //         "url": "<?=$filter_link?>",
        //         "type": "POST"
        //     }, 
        //     'createdRow': function( row, data, dataIndex ) {
        //         $(row).addClass('vendor-list-row');
        //     },
        //     "columnDefs": [
        //         {
        //             "targets": [0,1 ,2,3 ,4],
        //             "orderable": false
        //         },
        //         {
        //             "targets": [4],
        //             "class": "text-center",
        //             "orderable": true
        //         }
        //     ]
        // });
        initializePaymentSheetTable();

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $('body').addClass('sidebar-xs');

        $('#vendor_name_index').select2({
            placeholder: "Select Company or Vendor Name",
            allowClear: true, 
            templateResult: function(data) {
                if (!data.id) return data.text;

                var $option = $(data.element);
                var company = data.text;
                var firstName = $option.data('firstname') || '';
                var lastName = $option.data('lastname') || '';

                var fullName = `${firstName} ${lastName}`.trim();

                return $(`
                    <div style="line-height: 1.2;">
                        <div>${company}</div>
                        <div style="font-size: 12px; color: #777;">${fullName}</div>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;

                var $option = $(data.element);
                var company = data.text;
                var firstName = $option.data('firstname') || '';
                var lastName = $option.data('lastname') || '';
                var fullName = `${firstName} ${lastName}`.trim();

                return `${company} (${fullName})`;
            },
            matcher: function(params, data) {
                if ($.trim(params.term) === '') {
                    return data;
                }

                const term = params.term.toLowerCase();

                const $option = $(data.element);
                const company = data.text.toLowerCase();
                const firstName = ($option.data('firstname') || '').toLowerCase();
                const lastName = ($option.data('lastname') || '').toLowerCase();

                if (company.includes(term) || firstName.includes(term) || lastName.includes(term)) {
                    return data;
                }

                return null;
            }
        });

        $('#vendor_name_index').on('change', function() {
            var vendorId = $(this).val();

            if ($.fn.DataTable.isDataTable('#payment_sheet_list')) {
                $('#payment_sheet_list').DataTable().destroy();
            }

            // Reinitialize with selected vendor ID
            payment_sheet_list = initializePaymentSheetTable(vendorId);
        });
    });


    function initializePaymentSheetTable(vendorId = '') {
        return $("#payment_sheet_list").DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            pageLength: 20,
            lengthMenu: [ [20, 40, 50, 100], [20, 40, 50, 100] ],
            order: [],
            ajax: {
                url: "<?=$filter_link?>",
                type: 'POST',
                data: function(d) {
                    d.vendor_id = vendorId;
                }
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('vendor-list-row');
            },
            columnDefs: [
                {
                    targets: [0, 1, 2, 3, 4, 5,6],
                    orderable: false
                },
                {
                    targets: [3,5,6], 
                    className: 'text-center',
                    orderable: true
                },
                {
                    targets: [4], // total amount
                    className: 'text-right'
                }
            ]
        });
    }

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
            e.stopPropagation();

            var currentStatus = $(this).text().trim();
            var id = $(this).data('id');

            // Map status labels to values
            var statusOptions = {
                "Paid": 1,
                "Unpaid": 0,
                "Draft": 2
            };

            var currentValue = statusOptions[currentStatus];

            let selectHtml = `<select class="status-select" data-id="${id}">`;

            // Only allow going from Draft -> Paid/Unpaid, not the reverse
            if (currentValue == 2) { // Draft
                selectHtml += `<option value="2" selected disabled>Draft</option>`;
                // selectHtml += `<option value="1">Paid</option>`;
                // selectHtml += `<option value="0">Unpaid</option>`;
            } else {
                // Paid or Unpaid – restrict from going back to Draft
                selectHtml += `<option value="1" ${currentValue == 1 ? 'selected' : ''}>Paid</option>`;
                selectHtml += `<option value="0" ${currentValue == 0 ? 'selected' : ''}>Unpaid</option>`;
            }

            selectHtml += `</select>`;

            $(this).replaceWith(selectHtml);
        });


        $(document).on('change', '.status-select', function() {
            var newStatus = $(this).val();
            var id = $(this).data('id');
            var selectElement = $(this);

            swal({
                title: "Are you sure you want to Change the payment status?",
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
                        url: '<?= $update_status_link ?>',
                        method: 'POST',
                        data: {id: id, status: newStatus},
                        success: function(response) {
                            response = JSON.parse(response);
                            if (response.is_success != false) {
                                let labelClass = 'label-default';
                                let statusText = 'Draft';
        
                                if (newStatus == 1) {
                                    labelClass = 'label-success';
                                    statusText = 'Paid';
                                    $('#payment_sheet_list').DataTable().ajax.reload();
                                } else if (newStatus == 0) {
                                    labelClass = 'label-info';
                                    statusText = 'Unpaid';
                                }
        
                                var newLabel = `<span class="label ${labelClass} status-label" data-id="${id}">${statusText}</span>`;
                                selectElement.replaceWith(newLabel);
                                swal("Status Updated!", response.message, "success");
                                setTimeout(function() {
                                    swal.close();
                                    $('#payment_sheet_list').DataTable().ajax.reload();
                                }, 2000);
                            } else {
                                console.log(response.message);
                            }
                        },
                        error: function(xhr) {
                            alert('Status update failed.');
                        }
                    });
                }
            });
        });


        // Handle clicking outside
        $(document).on('click', function(e) {
            var selectElement = $('.status-select');
            if (selectElement.length > 0 && !$(e.target).closest('.select2-container').length) {
                var currentStatus = selectElement.find('option:selected').text().trim();
                var id = selectElement.data('id');
                var currentValue = selectElement.val();

                let labelClass = 'label-default';

                if (currentValue == 1) {
                    labelClass = 'label-success';
                } else if (currentValue == 0) {
                    labelClass = 'label-info';
                }

                var labelHtml = `<span class="label ${labelClass} status-label" data-id="${id}">${currentStatus}</span>`;

                selectElement.next('.select2').remove(); // Remove select2 wrapper if exists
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

    
    $('#payment_sheet_list tbody').on('click', '.letter-arrow-expand-link', function () {
        var $this = $(this);
        var batchSlug = $this.data('batch-slug');
        var tr = $this.closest('tr');
        var row = $('#payment_sheet_list').DataTable().row(tr);
        var icon = $this.find('.letter-arrow-exp-icon');

        if (row.child.isShown()) {
            // Collapse the row
            row.child.hide();
            tr.removeClass('shown');
            icon.removeClass('icon-arrow-down22').addClass('icon-arrow-right22');
        } else {
            // Expand and load data
            if (batchSlug) {
                $.ajax({
                    url: "<?= $getBatchDetails ?>",
                    type: "POST",
                    data: { batch_slug: batchSlug },
                    beforeSend: function () {
                        waitingDialog.show('Loading...');
                    },
                    success: function (returnData) {
                        returnData = JSON.parse(returnData);
                        
                        if (returnData.success && Array.isArray(returnData.data)) {
                            let html = '<div class="panel-body letters-his-panel">';
                            html += '<table class="table table-bordered table-sm mb-0">';
                            html += '<thead><tr><th>Contact Person</th><th>Company Name</th><th>Beneficiary Name</th><th>Account No.</th><th class="text-right">Amount</th><th class="text-center">Payment Date</th><th>IFSC</th><th>Invoice</th><th>Remarks</th></tr></thead><tbody>';

                            let totalAmount = 0;

                            // Loop through the data array and build the table rows
                            returnData.data.forEach(function (item) {
                                let amount = parseFloat(item.amount) || 0;
                                totalAmount += amount;

                                let remarks = "<span data-container='body' data-html='true' data-trigger='hover' data-toggle='popover' data-placement='top' data-content='" + item.remarks + "'>" + item.remarks + "</span>";
                                html += '<tr>';
                                html += '<td>' + (item.contact_name ? item.contact_name : '-') + '</td>';
                                html += '<td>' + (item.company_name ? item.company_name : '-') + '</td>';
                                html += '<td>' + item.beneficiary_name + '</td>';
                                html += '<td>' + item.beneficiary_account_number + '</td>';
                                html += '<td class="text-right">' + amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td>';
                                html += '<td class="text-center">' + item.payment_date + '</td>';
                                html += '<td>' + item.ifsc_code + '</td>';
                                html += '<td>' + (item.invoice_number || '-') + '</td>';
                                html += '<td>' + remarks + '</td>';
                                html += '</tr>';
                            });

                            // Add total row
                            html += '<tr>';
                            html += '<td colspan="4" class="text-right"><strong> Total  : </strong></td>';
                            html += '<td class="text-right"><strong>' + '₹ '+totalAmount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</strong></td>';
                            html += '<td colspan="5"></td>';
                            html += '</tr>';

                            html += '</tbody></table></div>';
                            row.child(html).show();
                            tr.addClass('shown');
                            icon.removeClass('icon-arrow-right22').addClass('icon-arrow-down22');
                        } else {
                            row.child('<div class="panel-body">No records found.</div>').show();
                            tr.addClass('shown');
                            icon.removeClass('icon-arrow-right22').addClass('icon-arrow-down22');
                        }
                    },
                    error: function () {
                        show_stack('error', 'Server encountered an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        }
    });





</script>