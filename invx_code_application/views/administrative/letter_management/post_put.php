<?php
    $cnt_settings = array();
    $is_cnt_settings = $is_update = FALSE;
    $child = NULL;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
    }
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
    }
    $is_admin = $this->auth->is_admin();
    $back = base_url()."administrative/letter_type/";
    $denial_url = base_url('assets/fonts/daniel.css');
    $custom_tiny = base_url('assets/css/tiny_style.css');
    ?>
<style type="text/css">
    .textleft{
        text-align: left !important;
    }
    .page-header-default{
        margin-bottom: 10px;
    }
    #mceu_43-body #mceu_4-open{
        width: 65px !important;
    }
    #mceu_37, .mce-flow-layout-item.mce-first #mceu_51-body #mceu_21{
        display: none;
    }
    /*Media Hide*/
    /*.mce-container-body.mce-stack-layout #mceu_64{
        display: none;
    }*/
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel">
            <div class="panel-body" style="padding: 0px;">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="form-group">
                        <label class="control-label col-lg-1 col-md-3 col-sm-3 col-xs-12 textleft" for="letter_type">Letter Type<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="letter_type" id="letter_type" required="" data-parsley-errors-container="#type-error" data-placeholder="Select letter type" data-parsley-required-message="Please select letter type">
                                <?php
                                $designation_list = $letter_type_list;
                                if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                    $user_group = set_value('letter_type');
                                    if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['letter_type'] : NULL);
                                    }
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select letter type</option>";
                                    foreach ($designation_list as $key => $value) {
                                        echo "<option " . (( (isset($user_group) && intval($user_group) == intval($value['id']))) || intval($get_letter_type_id) == intval($value['id'])  ? "selected='selected'" : "") . "value='" . $value['id'] . "'>" . ucfirst($value['title']) . "</option>";
                                    }
                                } else {
                                    echo "<option value='' >Select Letter type</option>";
                                }
                                ?>
                            </select>
                            <?php echo form_error('letter_type'); ?>
                            <div id="type-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('title');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['title'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-1 col-md-3 col-sm-3 col-xs-12 textleft" for="title">Title:<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="title" placeholder="Title" name="title"  type="text" required="required" data-parsley-required-message="Please enter title" class="form-control col-md-7 col-xs-12" />
                            <?php echo form_error('title'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('message');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['message'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-1 col-md-3 col-sm-3 col-xs-12 textleft" for="message">Content:<span class="required">*</span>
                        </label>
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                            <textarea id="message"  name="message" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                            <input name="image" type="file" id="upload" class="hidden" onchange="">
                            <?php echo form_error('message'); ?>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" >
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<!-- for datatable code -->
<script type="text/javascript">
    $(document).ready(function () {
        var denial_url = "<?php echo $denial_url; ?>";
        var custom_tiny = "<?php echo $custom_tiny; ?>";
        tinymce.init({
            selector: '.tinymce_basic',
            height: 500,
            theme: 'modern',
            plugins: [
                'advlist autolink lists link image code charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert |  fontselect | fontsizeselect | styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code',
            toolbar2: 'preview media | forecolor backcolor emoticons | codesample | candidate_button | employee_button | common_button ',
            fontsize_formats: "7px 8px 9px 10px 11px 12px 14px 16px 18px 20px 22px 24px 36px",
            pagebreak_split_block: true,           
            content_css: [
                custom_tiny,
                denial_url,
            ],
            fix_list_elements : true,
            content_style:[
                            "@import url('"+denial_url+"'); body { font-family: Daniel, arial; }",
                          ],
            paste_data_images: true,
            font_formats: "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Calibri=Calibri;Comic Sans MS=comic sans ms,sans-serif;Daniel=Daniel,arial;Georgia=georgia,palatino; Helvetica=helvetica;Tahoma=tahoma,arial,helvetica,sans-serif;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana,geneva;", 
            image_advtab: true,
            media_poster: false,
            file_picker_callback: function(callback, value, meta) {
              if (meta.filetype == 'image') {
                $('#upload').trigger('click');
                $('#upload').on('change', function() {
                  var file = this.files[0];
                  var reader = new FileReader();
                  reader.onload = function(e) {
                    callback(e.target.result, {
                      alt: ''
                    });
                  };
                  reader.readAsDataURL(file);
                });
              }
            },
            setup: function(editor) {
                editor.addButton('candidate_button', {
                  type: 'menubutton',
                  text: 'Candidate Attribute',
                  icon: false,
                    menu: [
                        {
                            text: 'First Name',
                            onclick: function() {
                              editor.insertContent('{cand_first_name}');
                            }
                        },
                        {
                            text: 'Middle Name',
                            onclick: function() {
                              editor.insertContent('{cand_middle_name}');
                            }
                        },
                        {
                            text: 'Last Name',
                            onclick: function() {
                              editor.insertContent('{cand_last_name}');
                            }
                        },
                        {
                            text: 'Address',
                            onclick: function() {
                              editor.insertContent('{cand_perm_address}');
                            }
                        },
                        {
                            text: 'Email',
                            onclick: function() {
                              editor.insertContent('{cand_email}');
                            },
                        },
                        {
                            text: 'Offered Salary',
                            onclick: function() {
                              editor.insertContent('{cand_offered_salary}');
                            },
                        },
                        {
                            text: 'CTC PA',
                            onclick: function() {
                              editor.insertContent('{cand_ctc_pa}');
                            },
                        },
                        {
                            text: 'Salary Breakup',
                            onclick: function() {
                              editor.insertContent('{cand_salary_breakup}');
                            }
                        },
                        {
                            text: 'Designation',
                            onclick: function() {
                              editor.insertContent('{cand_designation}');
                            },
                        },
                        {
                            text: 'Department',
                            onclick: function() {
                              editor.insertContent('{cand_department}');
                            },
                        },
                        {
                            text: 'Interview Date',
                            onclick: function() {
                              editor.insertContent('{cand_interview_date}');
                            },
                        },
                        {
                            text: 'Joining Date',
                            onclick: function() {
                              editor.insertContent('{cand_joining_date}');
                            },
                        },
                    ]
                });
                editor.addButton('employee_button', {
                  type: 'menubutton',
                  text: 'Employee Attribute',
                  icon: false,
                    menu: [
                      {
                        text: 'First Name',
                        onclick: function() {
                          editor.insertContent('{emp_first_name}');
                        }
                      },
                      {
                        text: 'Middle Name',
                        onclick: function() {
                          editor.insertContent('{emp_middle_name}');
                        }
                      },
                      {
                        text: 'Last Name',
                        onclick: function() {
                          editor.insertContent('{emp_last_name}');
                        }
                      },
                      {
                        text: 'Email',
                        onclick: function() {
                          editor.insertContent('{emp_email}');
                        }
                      },
                      {
                        text: 'Employee Code',
                        onclick: function() {
                          editor.insertContent('{emp_code}');
                        }
                      },
                      {
                        text: 'Address',
                        onclick: function() {
                          editor.insertContent('{emp_perm_address}');
                        }
                      },
                      {
                        text: 'Designation',
                        onclick: function() {
                          editor.insertContent('{emp_designation}');
                        },
                      },
                      {
                        text: 'Department',
                        onclick: function() {
                          editor.insertContent('{emp_department}');
                        }
                      },
                      {
                        text: 'Salary Breakup',
                        onclick: function() {
                          editor.insertContent('{emp_salary_breakup}');
                        }
                      },
                      {
                        text: 'CTC PM',
                        onclick: function() {
                          editor.insertContent('{emp_ctc_pm}');
                        }
                      },
                      {
                        text: 'CTC PA',
                        onclick: function() {
                          editor.insertContent('{emp_ctc_pa}');
                        }
                      },
                      {
                        text: 'Joining Salary Breakup',
                        onclick: function() {
                          editor.insertContent('{emp_joining_salary_breakup}');
                        }
                      },
                      {
                        text: 'Joining CTC PM',
                        onclick: function() {
                          editor.insertContent('{emp_joining_ctc_pm}');
                        }
                      },
                      {
                        text: 'Joining CTC PA',
                        onclick: function() {
                          editor.insertContent('{emp_joining_ctc_pa}');
                        }
                      },
                      {
                        text: 'Joining Date',
                        onclick: function() {
                          editor.insertContent('{emp_join_date}');
                        }
                      },
                      {
                        text: 'Resignation Date',
                        onclick: function() {
                          editor.insertContent('{emp_resign_date}');
                        }
                      },
                      {
                        text: 'Leaving Date',
                        onclick: function() {
                          editor.insertContent('{emp_leaving_date}');
                        }
                      },
                      {
                        text: 'Next Appraisal Date',
                        onclick: function() {
                          editor.insertContent('{emp_next_appraisal_date}');
                        }
                      },
                      {
                        text: 'Training Start Date',
                        onclick: function() {
                          editor.insertContent('{emp_training_start_date}');
                        }
                      },
                      {
                        text: 'Training End Date',
                        onclick: function() {
                          editor.insertContent('{emp_training_end_date}');
                        }
                      },
                      {
                        text: 'Probation Date From Training',
                        onclick: function() {
                          editor.insertContent('{emp_probation_date}');
                        }
                      },
                      {
                        text: 'Confirmation Date From Probation',
                        onclick: function() {
                          editor.insertContent('{emp_confirmation_date}');
                        }
                      },
                    ]
                });
                editor.addButton('common_button', {
                  type: 'menubutton',
                  text: 'Common Attribute',
                  icon: false,
                    menu: [
                        {
                            text: 'Reference No count',
                            onclick: function() {
                              editor.insertContent('{ref_no_count}');
                            }
                        },
                        {
                            text: 'Selected Date',
                            onclick: function() {
                              editor.insertContent('{selected_date}');
                            }
                        },
                        {
                            text: 'Current Date',
                            onclick: function() {
                              editor.insertContent('{current_date}');
                            }
                        },
                        {
                            text: 'Current FY',
                            onclick: function() {
                              editor.insertContent('{current_fy}');
                            }
                        },
                        {
                            text: 'User Title Prefix(Mr./Ms.)',
                            onclick: function() {
                              editor.insertContent('{user_title_prefix}');
                            }
                        },
                        {
                            text: 'User Formal Title(him/her)',
                            onclick: function() {
                              editor.insertContent('{user_formal_title}');
                            }
                        },
                        {
                            text: 'User Formal Title1(his/her)',
                            onclick: function() {
                              editor.insertContent('{user_formal_title1}');
                            }
                        },
                        {
                            text: 'Organization Name',
                            onclick: function() {
                              editor.insertContent('{organization_name}');
                            }
                        },
                        {
                            text: 'Organization Address',
                            onclick: function() {
                              editor.insertContent('{organization_address}');
                            }
                        },
                        {
                            text: 'HR Name',
                            onclick: function() {
                              editor.insertContent('{hr_name}');
                            }
                        },
                        {
                            text: 'HR Designation',
                            onclick: function() {
                              editor.insertContent('{hr_designation}');
                            }
                        },
                        {
                            text: 'CEO Signature with Stamp',
                            onclick: function() {
                              editor.insertContent('{ceo_stamp_sign}');
                            }
                        },
                        {
                            text: 'HR Signature with Stamp',
                            onclick: function() {
                              editor.insertContent('{hr_stamp_sign}');
                            }
                        },
                    ]
                });
            }
        });
    });
</script>
<!-- /for datatable code -->