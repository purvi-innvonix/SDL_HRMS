<?php
$is_admin = $this->auth->is_admin();
$share_base_url = base_url() . "docs/share/";
$search_username = $share_base_url . "search_username/";
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url() . "assets/images/pass_user.png";
$default_group_image = base_url() . "assets/images/pass_group.png";
$save_share_docs = $share_base_url . "post/";
$get_shared_details = $share_base_url . "get_shared_details/";

//Get current user details
$current_user_id = $current_user_data['uacc_id'];
$current_user_first_name = $current_user_data['first_name'];
$current_user_last_name = $current_user_data['last_name'];
$current_user_email = $current_user_data['uacc_email'];
?>
<style type="text/css">
    .select2-result-repository__description {
        text-transform: none !important;
    }

    #share_documents_modal {
        overflow: auto !important;
    }

    #member_permissions_modal .member-permissions-dialog {
        width: 600px;
    }

    #member_permissions_modal .member-permissions-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid #e5e5e5;
    }

    #member_permissions_modal .member-permissions-header h4 {
        margin: 0;
        color: #333;
        font-size: 20px;
        font-weight: 600;
    }

    #member_permissions_modal .member-permissions-title {
        display: block;
        overflow: hidden;
        color: #777;
        font-size: 13px;
        font-weight: normal;
        text-align: left;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #member_permissions_modal .member-permissions-body {
        padding: 18px 20px 20px;
    }

    #member_permissions_modal .member-permissions-list-wrap {
        max-height: 360px;
        overflow-y: auto;
        border: 1px solid #e5e5e5;
        border-radius: 3px;
    }

    #member_permissions_modal .member-permissions-table-view {
        margin: 0;
    }

    #member_permissions_modal .member-permissions-table-view th {
        position: sticky;
        top: 0;
        z-index: 1;
        padding: 10px 14px;
        border-bottom: 1px solid #ddd;
        background: #f7f7f7;
        color: #555;
        font-size: 13px;
        font-weight: 600;
    }

    #member_permissions_modal .member-permissions-table-view td {
        padding: 10px 14px;
        vertical-align: middle;
    }

    #member_permissions_modal .member-email {
        display: block;
        margin-top: 2px;
        color: #777;
        font-size: 12px;
    }

    #member_permissions_modal .member-permissions-footer {
        margin-top: 15px;
        text-align: right;
    }

    #document_history_modal .document-history-dialog {
        width: 560px;
    }

    #document_history_modal .document-history-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid #e5e5e5;
    }

    #document_history_modal .document-history-header h4 {
        margin: 0;
        color: #333;
        font-size: 20px;
        font-weight: 600;
    }

    #document_history_modal .document-history-title {
        display: block;
        margin-top: 5px;
        overflow: hidden;
        color: #777;
        font-size: 13px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #document_history_modal .document-history-body {
        max-height: 380px;
        overflow-y: auto;
        padding: 16px 20px;
        scrollbar-width: thin;
        scrollbar-color: #c5c5c5 transparent;
    }

    #document_history_modal .document-history-body::-webkit-scrollbar {
        width: 6px;
    }

    #document_history_modal .document-history-body::-webkit-scrollbar-track {
        background: transparent;
    }

    #document_history_modal .document-history-body::-webkit-scrollbar-thumb {
        background: #c5c5c5;
        border-radius: 6px;
    }

    #document_history_modal .document-history-list {
        display: block;
    }

    #document_history_modal .document-history-item {
        display: block;
        position: relative;
        width: 100%;
        margin-left: 8px;
        padding: 0 0 18px 25px;
        border-left: 2px solid #e5e5e5;
    }

    #document_history_modal .document-history-item:last-child {
        padding-bottom: 0;
        border-left-color: transparent;
    }

    #document_history_modal .document-history-dot {
        position: absolute;
        top: 2px;
        left: -6px;
        width: 10px;
        height: 10px;
        border: 2px solid #289ab7;
        border-radius: 50%;
        background: #fff;
    }

    #document_history_modal .document-history-action {
        color: #333;
        font-weight: 500;
    }

    #document_history_modal .document-history-date {
        display: block;
        margin-top: 3px;
        color: #585858ff;
        font-size: 12px;
    }

    #document_history_modal .document-history-footer {
        padding: 0 20px 20px;
        text-align: right;
    }
</style>
<!--Share modal documents-->
<div class="modal fade" role="dialog" id="share_documents_modal">
    <div class="modal-dialog share-docs-dialog">
        <div class="modal-content">
            <div class="modal-header share-modal-header">
                <button type="button" class="close share-modal-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <div class="modal-title text-bold">
                    <h1 class='share-modal-menu text-bold'>Share</h1>
                    <h6 class='share-modal-title text-bold'></h6>
                </div>
            </div>
            <hr class='share-modal-hr'>
            <div class="modal-body share-docs-modal-body">
                <form id="form_modal_share_docs" method="post" class="form-horizontal share-docs-frm" autocomplete="off">
                    <div class="form-group col-xs-9 col-md-9 search-user-div">
                        <label for="share_people" class="control-label text-bold">Share with project member</label>
                        <select class="select-remote-data share_people_search" id="share_people_search">
                            <option value="" selected="selected">Enter one name or email address</option>
                        </select>
                        <?php echo form_error('share_people'); ?>
                        <div class="share-select-again_user error"></div>
                    </div>
                    <div class="form-group col-xs-3 col-md-3" style="float: right;margin-top: 30px;">
                        <input type='checkbox' class='case all_pro_user' name="all_pro_user" id="all_pro_user" value="1" /><span class="text-bold" style="margin-left: 8px;">All Users (<span class="countTotalMember"></span>)</span>
                        <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></label>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <div class="panel panel-white panel-height group-panel-height">
                            <div class="panel-heading group-members-heading">
                                <h6 class="panel-title text-bold">Users</h6>
                            </div>
                            <div class="panel-body create-share-list-body">
                                <table class='table share_table_list_username'>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-danger modal-close" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="share-docs-btn" name="share_doc_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="share-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End Share modal documents popup modal-->

<!-- Read-only list of members who have access to a document. -->
<div class="modal fade" role="dialog" id="member_permissions_modal">
    <div class="modal-dialog member-permissions-dialog">
        <div class="modal-content">
            <div class="modal-header member-permissions-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4>Member permissions</h4>
                <span class="member-permissions-title"></span>
            </div>
            <div class="modal-body member-permissions-body">
                <div class="member-permissions-list-wrap">
                    <table class="table member-permissions-table-view">
                        <thead>
                            <tr>
                                <th>Member Name</th>
                                <th>Permission</th>
                            </tr>
                        </thead>
                        <tbody class="member-permissions-table"></tbody>
                    </table>
                </div>
                <p class="member-permissions-empty text-muted" style="display:none;">No members have been granted access.</p>
                <div class="member-permissions-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
</div>

<!-- Read-only create and update timeline for a document or folder. -->
<div class="modal fade" role="dialog" id="document_history_modal">
    <div class="modal-dialog document-history-dialog">
        <div class="modal-content">
            <div class="modal-header document-history-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4>Document history</h4>
                <span class="document-history-title"></span>
            </div>
            <div class="modal-body document-history-body">
                <div class="document-history-list"></div>
                <p class="document-history-empty text-muted" style="display:none;">No history is available.</p>
            </div>
            <div class="document-history-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var pro_id;
    var total_pro_member;
    var other_doc;
    var share_store_users = [];
    var share_store_users_data = [];
    var share_store_groups = [];
    var share_store_groups_data = [];
    var share_delete_ids = [];
    var static_owner_entry = null;
    var getAllUserDbData = null;

    //current user record display
    var current_user_id = "<?php echo $current_user_id; ?>";
    var current_user_first_name = "<?php echo $current_user_first_name; ?>";
    var current_user_last_name = "<?php echo $current_user_last_name; ?>";
    var current_user_email = "<?php echo $current_user_email; ?>";

    function memberPermissionLabel(permission) {
        var labels = {
            1: 'Owner',
            2: 'Can read',
            3: 'Can update',
            4: 'Can insert'
        };
        return labels[parseInt(permission, 10)] || 'Read only';
    }

    $('body').on('click', '.document-history-action-button', function() {
        var docId = $(this).attr('data-id');
        if (!$.isNumeric(docId)) {
            show_stack('error', 'Server encounter an error');
            return;
        }

        $.ajax({
            url: "<?php echo base_url(); ?>docs/create/document_history/",
            type: 'POST',
            data: {
                doc_id: docId
            },
            beforeSend: function() {
                waitingDialog.show('Please Wait...');
            },
            success: function(returnData) {
                if (!returnData.is_success) {
                    show_stack('error', returnData.msg_string || 'Server encounter an error');
                    return;
                }

                var $history = $('.document-history-list').empty();
                var events = returnData.items || [];
                $('.document-history-empty').toggle(events.length === 0);
                events.forEach(function(event) {
                    var $item = $('<div>', {
                        'class': 'document-history-item'
                    });
                    var action = event.action.toLowerCase();
                    var activityText;
                    if (action === 'renamed') {
                        activityText = event.user_name + ' renamed this ' + (returnData.document_type || 'item') + ' from ' + (event.old_item_name || 'Unknown') + ' to ' + (event.new_item_name || event.item_name);
                    } else if (action === 'deleted') {
                        // Friendly message: "Innvonix Admin deleted the test.jpg from Test Folder".
                        // new_item_name holds the clean name (without the "(file)" suffix).
                        var deletedName = event.new_item_name || (event.item_name || '').replace(/\s*\((file|folder)\)\s*$/i, '');
                        activityText = event.user_name + ' deleted the ' + (deletedName || 'item') + ' from ' + (event.parent_name || 'this folder');
                    } else if (action === 'created' && event.parent_name) {
                        // Child item created inside this folder (from document_activity_logs).
                        // Friendly message: "Innvonix Admin created Report.pdf in Test Folder".
                        var createdName = event.new_item_name || (event.item_name || '').replace(/\s*\((file|folder)\)\s*$/i, '');
                        activityText = event.user_name + ' created ' + (createdName || 'an item') + ' in ' + event.parent_name;
                    } else {
                        activityText = event.user_name + ' ' + action + ' ' + event.item_name;
                    }
                    if (action === 'moved') {
                        activityText += ' from ' + (event.source_path || '') + ' to ' + (event.destination_path || '');
                    }
                    $item.append($('<span>', {
                        'class': 'document-history-dot'
                    }));
                    $item.append($('<div>', {
                        'class': 'document-history-action',
                        text: activityText
                    }));
                    $item.append($('<span>', {
                        'class': 'document-history-date',
                        text: event.event_date
                    }));
                    $history.append($item);
                });
                $('.document-history-title').text(returnData.document_name || '');
                $('#document_history_modal').modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
            },
            error: function() {
                show_stack('error', 'Server encounter an error');
            },
            complete: function() {
                waitingDialog.hide();
            }
        });
    });

    // Read-only member list. It uses the same access-checked data source as Share.
    $('body').on('click', '.member-permissions-list', function() {
        var docId = $(this).attr('data-id');
        var documentTitle = $(this).attr('data-title');
        if (!$.isNumeric(docId)) {
            show_stack('error', 'Server encounter an error');
            return;
        }

        var $modal = $('#member_permissions_modal');
        $modal.find('.member-permissions-empty').hide();
        $modal.find('.member-permissions-title').text(documentTitle || '');
        $modal.modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });

        $.ajax({
            url: "<?php echo $get_shared_details; ?>",
            type: 'POST',
            data: {
                share_docs_id: docId
            },
            beforeSend: function() {
                waitingDialog.show('Please Wait...');
            },
            success: function(returnData) {
                if (!returnData.is_success) {
                    show_stack('error', returnData.msg_string || 'Server encounter an error');
                    return;
                }

                var $table = $modal.find('.member-permissions-table').empty();
                var members = returnData.items || [];
                $modal.find('.member-permissions-empty').toggle(members.length === 0);
                members.forEach(function(member) {
                    var $row = $('<tr>');
                    var $member = $('<td>');
                    $('<span>', {
                        'class': 'text-bold',
                        text: member.user_name || ''
                    }).appendTo($member);
                    $member.append('<br>');
                    $('<span>', {
                        'class': 'member-email',
                        text: member.user_email || ''
                    }).appendTo($member);
                    $row.append($member);
                    $row.append($('<td>', {
                        text: memberPermissionLabel(member.doc_permission)
                    }));
                    $table.append($row);
                });
                $('.member-permissions-title').text(documentTitle || '');
            },
            error: function() {
                show_stack('error', 'Server encounter an error');
            },
            complete: function() {
                waitingDialog.hide();
            }
        });
    });

    //Documnets listing when click on share icon ajax call, open modal and get data of shared documents with permission
    $('body').on('click', '.share-docs-list', function() {
        var share_docs_id = $(this).attr("data-id");
        var docs_title = $(this).attr("data-title");
        if ($.isNumeric(share_docs_id)) {
            var url = "<?php echo $get_shared_details; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    share_docs_id: share_docs_id
                },
                beforeSend: function() {
                    waitingDialog.show('Please Wait...');
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $('.share_table_list_username').empty();
                        //$('.share_table_list_groupname').empty();
                        share_store_users = [];
                        share_store_users_data = [];
                        share_delete_ids = [];
                        var totalActiveUserCount = 0;
                        var data = returnData.items;
                        var is_all_user = returnData.is_all_user;
                        getAllUserDbData = returnData.is_all_user;
                        pro_id = returnData.pro_id;
                        total_pro_member = returnData.total_members;
                        totalActiveUserCount = returnData.totalActiveUserCount;
                        other_doc = returnData.other_doc;
                        if (data && data.length > 0) {
                            data.forEach(function(e) {
                                if (e.user_id) {
                                    var userArray = {
                                        "share_user_id": e.user_id,
                                        "user_name": e.user_name,
                                        "user_email": e.user_email,
                                        "user_permission": e.doc_permission
                                    };
                                    if (e.doc_permission != 1) {
                                        share_store_users.push(e.user_id);
                                        share_store_users_data.push(userArray);
                                    }
                                    var view_select = "";
                                    var insert_select = "";
                                    var edit_select = "";
                                    if (e.doc_permission == 2) {
                                        var view_select = "selected='selected'";
                                    } else if (e.doc_permission == 3) {
                                        var edit_select = "selected='selected'";
                                    } else if (e.doc_permission == 4) {
                                        var insert_select = "selected='selected'";
                                    }

                                    if (e.doc_permission == 1) {
                                        static_owner_entry = "<tr><td><span class='text-bold owner_label_name'>" + e.user_name + "</span><br/>" + e.user_email + "</td><td><select class='form-control share_permission'><option selected='selected' disabled='disabled' value='1'>is owner</option></select></td></tr>";
                                        $('.share_table_list_username').append(static_owner_entry);
                                    } else {
                                        $('.share_table_list_username').append("<tr data-type='1' data-id='" + e.user_id + "'><td><span class='text-bold'>" + e.user_name + "</span><br/>" + e.user_email + "</td><td><select class='form-control share_permission dis_tr_" + e.user_id + "' name='share_permission'><option value='2' " + view_select + ">can read</option><option value='4' " + insert_select + ">can insert</option><option  value='3' " + edit_select + ">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                    }
                                }
                            });
                            //All users checkbox selected or not
                            all_users_checkbox();

                            //open popup modal
                            $('.share-modal-title').text(docs_title);
                            if (other_doc == 1) {
                                $('#share_documents_modal .countTotalMember').text(totalActiveUserCount);
                            } else {
                                $('#share_documents_modal .countTotalMember').text(total_pro_member);
                            }
                            if (is_all_user == 1) {
                                $('#share_documents_modal #uniform-all_pro_user span').addClass('checked');
                                $('#share_documents_modal #all_pro_user').prop('checked', true);
                                $(".search-user-div #share_people_search").prop("disabled", true);
                            } else {
                                $('#share_documents_modal #uniform-all_pro_user span').removeClass('checked');
                                $('#share_documents_modal #all_pro_user').prop('checked', false);
                            }
                            $('#share-docs-btn').attr('data-id', share_docs_id);
                            $("#share_documents_modal").modal({
                                backdrop: 'static',
                                keyboard: false,
                                show: true
                            });
                            $("#body").addClass("modal-open-custom");
                        } else {
                            show_stack('error', 'Server encounter an error');
                        }

                    } else {
                        show_stack('error', returnData.msg_string);
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    show_stack('error', 'Server encounter an error');
                },
                complete: function() {
                    waitingDialog.hide();
                }
            });
        } else {
            show_stack('error', 'Server encounter an error');
        }
    });

    // Initialize
    $(".share_people_search").select2({
        dropdownCssClass: "pass_search_select2",
        ajax: {
            url: "<?php echo $search_username; ?>",
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term, // search term
                    pro_id: pro_id,
                    other_doc: other_doc,
                    page: params.page
                };
            },
            processResults: function(data, params) {
                params.page = params.page || 1;
                return {
                    results: data.items,
                };
            },
            cache: true
        },
        escapeMarkup: function(markup) {
            return markup;
        }, // let our custom formatter work
        minimumInputLength: 1,
        templateResult: formatRepo_share, // omitted for brevity, see the source of this page
        templateSelection: formatRepoSelection_share // omitted for brevity, see the source of this page
    });

    function formatRepo_share(repo) {
        if (repo.loading) return repo.text;

        if (repo) {
            var markup = "";
            if (repo.user_id) {
                if (repo.user_image) {
                    var image_path = "<?php echo $user_image_url; ?>" + repo.user_image;
                } else {
                    var image_path = "<?php echo $default_user_image; ?>";
                }
                var markup = "<div data-per='" + repo.doc_permission + "' class='select2-result-repository clearfix select-user-list' data-type='1' data-id='" + repo.user_id + "'>" +
                    "<div class='select2-result-repository__avatar search_img_display'><img class='user_list_image' src='" + image_path + "' /></div>" +
                    "<div class='select2-result-repository__meta'>" +
                    "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.user_name + "</span></div>";
                markup += "<div class='select2-result-repository__description'>" + repo.user_email + "</div>";
                markup += "</div></div>";

            } else {
                var image_path = "<?php echo $default_group_image; ?>";
                var markup = "<div data-per='" + repo.doc_permission + "' class='select2-result-repository clearfix select-user-list' data-type='2' data-id='" + repo.group_id + "'>" +
                    "<div class='select2-result-repository__avatar search_img_display'><img class='user_list_image' src='" + image_path + "' /></div>" +
                    "<div class='select2-result-repository__meta'>" +
                    "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.group_title + "</span></div>";
                markup += "<div class='select2-result-repository__description'>" + repo.total_group_members + " Member(s)</div>";
                markup += "</div></div>";
            }
            return markup;
        }
    }

    function formatRepoSelection_share(repo) {
        return repo.search_title || repo.text;
    }

    //display record to table after autocomplete search
    $('body').on('click', '#select2-share_people_search-results .select2-results__option', function() {
        var $eventSelect = $(".share_people_search");
        var share_user_id = $(this).find("div.select-user-list").attr('data-id');
        var user_type = $(this).find("div.select-user-list").attr('data-type');
        var user_permission = $(this).find("div.select-user-list").attr('data-per');
        if (share_user_id) {
            if (user_type == 1) {
                var user_name = $(this).find("span.repository__title").text();
                var user_email = $(this).find("div.select2-result-repository__description").text();
                var user_image = $(this).find('img').attr('src');
                $('.share-select-again_user').text("");

                if (share_user_id && user_name && user_email) {
                    var userStoreArray = {
                        "share_user_id": share_user_id,
                        "user_name": user_name,
                        "user_email": user_email,
                        "user_image": user_image,
                        "user_permission": user_permission
                    };

                    if ($.inArray(share_user_id, share_store_users) >= 0) {
                        $('.share-select-again_user').text('User is already selected for share document');
                    } else if (share_user_id == current_user_id) {
                        $('.share-select-again_user').text('Selected user is owner of document');
                    } else if (user_permission != 1) {
                        share_store_users.push(share_user_id);
                        share_store_users_data.push(userStoreArray);
                    }
                } else {
                    show_stack('error', 'Server encounter an error');
                }
            } else {
                show_stack('error', 'Server encounter an error');
            }

            $('.share_table_list_username').empty();
            $('.share_table_list_username').append(static_owner_entry);

            //from userdata array append user data
            if (share_store_users_data && share_store_users_data.length > 0) {
                share_store_users_data.reverse();
                share_store_users_data.forEach(function(e) {
                    var dis_view_user = "";
                    var dis_insert_user = "";
                    var dis_edit_user = "";
                    if (e.user_permission == 2) {
                        var dis_view_user = "selected='selected'";
                    } else if (e.user_permission == 3) {
                        var dis_edit_user = "selected='selected'";
                    } else if (e.user_permission == 4) {
                        var dis_insert_user = "selected='selected'";
                    }

                    var disp_close = "<i class='icon-cancel-circle2 shareBtnDelete'></i>";
                    $('.share_table_list_username').append("<tr data-type='1' data-id='" + e.share_user_id + "'><td><span class='text-bold'>" + e.user_name + "</span><br/>" + e.user_email + "</td><td><select class='form-control share_permission dis_tr_" + e.share_user_id + "' name='share_permission' data-placeholder='Select share permission'><option " + dis_view_user + " value='2'>can read</option><option " + dis_insert_user + " value='4'>can insert</option><option " + dis_edit_user + " value='3'>can update</option></select></td><td>" + disp_close + "</td></tr>");
                });
            }
            $eventSelect.select2("close");
            $eventSelect.select2('data');
            all_users_checkbox();

        } else {
            show_stack('error', 'Server encounter an error');
        }
    });

    //on all user check box click
    $('body').on('change', '#all_pro_user', function() {
        if ($(this).prop("checked") == true) {
            $(".search-user-div #share_people_search").prop("disabled", true);
            var url = "<?php echo $search_username; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    "all_user": true,
                    "pro_id": pro_id,
                    other_doc: other_doc
                },
                beforeSend: function() {
                    waitingDialog.show('Please Wait...');
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        var get_items = returnData.items;
                        if (get_items && get_items.length > 0) {
                            $('.share_table_list_username').empty();
                            $('.share_table_list_username').append(static_owner_entry);
                            get_items.forEach(function(e) {
                                if (e.user_id) {
                                    var check_user_id = e.user_id;
                                    var check_user_name = e.user_name;
                                    var check_user_email = e.user_email;
                                    var check_user_permission = e.user_permission;
                                    var view_select = "";
                                    var insert_select = "";
                                    var edit_select = "";
                                    var result = "";
                                    if ($.inArray(check_user_id, share_store_users) >= 0) {
                                        var get_pre_val = $.map(share_store_users_data, function(value, key) {
                                            if (value.share_user_id == check_user_id) {
                                                var get_user_permission = value.user_permission
                                                if (get_user_permission == 2) {
                                                    var view_select = "selected='selected'";
                                                } else if (get_user_permission == 3) {
                                                    var edit_select = "selected='selected'";
                                                } else if (get_user_permission == 4) {
                                                    var insert_select = "selected='selected'";
                                                }
                                                $('.share_table_list_username').append("<tr data-id='" + check_user_id + "'><td><span class='text-bold'>" + check_user_name + "</span><br/>" + check_user_email + "</td><td><select class='form-control share_permission dis_tr_" + check_user_id + "' name='share_permission'><option value='2' " + view_select + ">can read</option><option value='4' " + insert_select + ">can insert</option><option  value='3' " + edit_select + ">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                            }
                                        });
                                    } else {
                                        var userArray = {
                                            "share_user_id": check_user_id,
                                            "user_name": check_user_name,
                                            "user_email": check_user_email,
                                            "user_permission": 2
                                        };
                                        share_store_users.push(check_user_id);
                                        share_store_users_data.push(userArray);
                                        $('.share_table_list_username').append("<tr data-type='1' data-id='" + check_user_id + "'><td><span class='text-bold'>" + check_user_name + "</span><br/>" + check_user_email + "</td><td><select class='form-control share_permission dis_tr_" + check_user_id + "' name='share_permission'><option value='2'>can read</option><option value='4'>can insert</option><option  value='3'>can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                    }
                                }
                            });
                        }
                    } else {
                        show_stack('error', returnData.msg_string);
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    show_stack('error', 'Server encounter an error');
                },
                complete: function() {
                    waitingDialog.hide();
                }
            });
        } else {
            share_store_users = [];
            share_store_users_data = [];
            share_delete_ids = [];
            $(".search-user-div #share_people_search").prop("disabled", false);
            $('.share_table_list_username').empty();
            $('.share_table_list_username').append(static_owner_entry);
        }
    });

    //clear records when close popup
    $('#share_documents_modal').on('hidden.bs.modal', function() {
        $("#body").css("padding-right", "0px");
        $('.share_table_list_username').empty();
        //$('.share_table_list_groupname').empty();
        $('.share-select-again_user').text('');
        share_store_users = [];
        share_store_users_data = [];
        share_delete_ids = [];
        pro_id = null;
        total_pro_member = null;
        other_doc = null;
        $('#all_pro_user').prop('checked', false).uniform('refresh');
    });

    /*Remove tr on close button click in Share documnets list*/
    $('body').on('click', '.shareBtnDelete', function() {
        $this = $(this);
        var row_user_id = $this.closest("tr").attr("data-id");
        if (row_user_id && row_user_id.length > 0) {
            share_store_users_data = share_store_users_data.filter(function(obj) {
                return obj.share_user_id !== row_user_id;
            });
            share_store_users = jQuery.grep(share_store_users, function(value) {
                return value != row_user_id;
            });
            if ($.inArray(row_user_id, share_delete_ids) >= 0) {} else {
                share_delete_ids.push(row_user_id);
            }
            $this.closest('tr').remove();
        } else {
            show_stack('error', 'Server encounter an error');
        }
        all_users_checkbox();
    });

    //save share documents details
    $('body').on('click', '#share-docs-btn', function() {
        var share_user_record_store = [];
        var share_del_record = [];
        var share_pass_del_record = [];
        var allUserCheck = 0;
        var shareDeletePre = false;
        //var share_group_record_store = [];
        var doc_id = $(this).attr("data-id");
        if (doc_id) {
            if (share_store_users && share_store_users.length > 0) {
                share_store_users.forEach(function(e) {
                    var doc_permission = $('.dis_tr_' + e).val();
                    var user_selected_val = {
                        "uacc_id": e,
                        "doc_permission": doc_permission
                    };
                    share_user_record_store.push(user_selected_val);
                });
            }
            var myJSON_uers = JSON.stringify(share_user_record_store);
            if (share_delete_ids) {
                var dele_ids = share_delete_ids.filter(function(obj) {
                    return share_store_users.indexOf(obj) == -1;
                });
                if ($.inArray(dele_ids, share_del_record) >= 0) {} else {
                    share_del_record.push(dele_ids);
                }
            }

            if (share_del_record) {
                share_del_record.forEach((number, index) => {
                    share_pass_del_record = number;
                });
            }

            if ($("#all_pro_user").prop("checked") == true) {
                allUserCheck = 1;
            }
            if (getAllUserDbData == 1 && allUserCheck == 0) {
                shareDeletePre = true;
            }
            $.ajax({
                url: '<?php echo $save_share_docs; ?>',
                type: 'POST',
                data: {
                    doc_id: doc_id,
                    pro_id: pro_id,
                    other_doc: other_doc,
                    share_user_data: myJSON_uers,
                    share_del_record: share_pass_del_record,
                    allUserCheck: allUserCheck,
                    shareDeletePre: shareDeletePre
                },
                dataType: "json",
                beforeSend: function() {
                    $('#share-docs-btn').attr('disabled', 'disabled');
                    $('.modal-close').attr('disabled', 'disabled');
                    $('#share-btn-loader').show();
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $('#share_documents_modal').modal('toggle');
                        show_stack('success', returnData.msg_string);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        $('#share_documents_modal').modal('toggle');
                        show_stack('error', returnData.msg_string);
                    }
                },
                complete: function() {
                    $("#share-docs-btn").removeAttr("disabled");
                    $(".modal-close").removeAttr("disabled");
                    $('#share-btn-loader').hide();
                }
            });
        } else {
            show_stack('error', 'Server encounter an error');
        }
    });

    //on change dropdown value update array permission value
    $(document).on('change', ".share_permission", function() {
        var selected_user_permission_val = this.value;
        var user_id = $(this).closest('tr').attr('data-id');
        //search array value using user id, if user-type is user
        if ($.isNumeric(user_id)) {
            var store_drop_user_data = $.map(share_store_users_data, function(value, key) {
                if (value.share_user_id == user_id) {
                    var result = {
                        'share_user_id': value.share_user_id,
                        'user_name': value.user_name,
                        'user_email': value.user_email,
                        'user_permission': value.user_permission
                    };
                    return result;
                }
            });
            //replace array value using user id
            var newItem = {
                user_permission: selected_user_permission_val,
                share_user_id: store_drop_user_data[0].share_user_id,
                user_name: store_drop_user_data[0].user_name,
                user_email: store_drop_user_data[0].user_email,
            }
            var share_user_id = newItem.share_user_id;
            var index = share_store_users_data.findIndex(item => item.share_user_id === share_user_id);
            share_store_users_data.splice(index, 1, newItem);
        } else {
            show_stack('error', 'Server encounter an error');
        }
    });

    function all_users_checkbox() {
        if (share_store_users.length === total_pro_member) {
            $('#all_pro_user').prop('checked', true).uniform('refresh');
            $(".search-user-div #share_people_search").prop("disabled", true);
        } else {
            $('#all_pro_user').prop('checked', false).uniform('refresh');
            $(".search-user-div #share_people_search").prop("disabled", false);
        }
    }
</script>
