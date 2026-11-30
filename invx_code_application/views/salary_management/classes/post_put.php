<?php
  $cnt_settings = array();
  $is_cnt_settings = FALSE;
  $child = NULL;
  
  if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
  }
  $is_update = FALSE;
  if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    $update_data = $output_data["update_data"];
    $is_update = TRUE;
  }
  $is_admin = $this->auth->is_admin();
  ?>
<style type="text/css">
  .help-block {
  margin-left: 10px;
  }
</style>
<div class="page-header page-header-default">
  <div class="page-header-content">
    <div class="page-title">
      <h3><span class="text-semibold">
        <?php echo (($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL); ?></span>
      </h3>
      <a class="heading-elements-toggle"><i class="icon-more"></i></a>
    </div>
  </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
    <div class="panel-heading">
    </div>
    <div class="panel">
      <div class="panel-body">
        <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
          method="post" action="<?php echo current_full_url(); ?>">
          <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <?php
                  $field_value = NULL;
                  $temp_value = set_value('scls_title');
                  if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                  } else {
                    $field_value = ($is_update ? $update_data['scls_title'] : NULL);
                  }
                  ?>
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="scls_title">Class Title
                <span class="required">*</span>
                </label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                  <input value="<?php echo $field_value; ?>" id="scls_title"
                    name="scls_title" type="text" required="required"
                    class="form-control col-md-7 col-xs-12" placeholder="Class Title" data-parsley-required-message="Please enter class title"/>
                  <?php echo form_error('scls_title'); ?>
                </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <?php
                  $field_value = NULL;
                  $temp_value = set_value('scls_is_acid');
                  if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                  } else {
                    $field_value = ($is_update ? $update_data['scls_is_acid'] : NULL);
                  }
                  ?>
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="scls_is_acid">Is Acid Class ?</label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                  <input type="checkbox" name="scls_is_acid" id="scls_is_acid" value="1" <?php echo ((isset($field_value) && $field_value) ? "checked='checked'" : NULL); ?> style="margin-top: 10px;">
                  <?php echo form_error('scls_is_acid'); ?>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <span class="class-group-title"><b>Earning</b></span>
                <div class="sal-class-group" id="earning_group">
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_basic_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_basic_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_basic_value_1');
                      $field_value_2 = set_value('scls_basic_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_basic_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_basic_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Basic
                    Allowance<span class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_basic_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_basic_value_1"
                              id="scls_basic_value_1"
                              class="form-control scls_basic_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_basic_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_basic_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_basic_value_2"
                              id="scls_basic_value_2"
                              class="form-control scls_basic_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_basic_value_2'); ?>
                        </div>
                      </div>
                      <?php echo form_error('scls_basic_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_hra_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_hra_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_hra_value_1');
                      $field_value_2 = set_value('scls_hra_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_hra_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_hra_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">HRA
                    <span class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_hra_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_hra_value_1"
                              id="scls_hra_value_1"
                              class="form-control scls_hra_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_hra_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_hra_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_hra_value_2"
                              id="scls_hra_value_2"
                              class="form-control scls_hra_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_hra_value_2'); ?>
                        </div>
                        <small class="help-block">HRA will count on basic salary</small>
                      </div>
                      <?php echo form_error('scls_hra_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_lta_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_lta_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_lta_value_1');
                      $field_value_2 = set_value('scls_lta_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_lta_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_lta_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">LTA
                    <span class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_lta_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_lta_value_1"
                              id="scls_lta_value_1"
                              class="form-control scls_lta_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_lta_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_lta_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_lta_value_2"
                              id="scls_lta_value_2"
                              class="form-control scls_lta_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_lta_value_2'); ?>
                        </div>
                        <small class="help-block">LTA will count on basic salary</small>
                      </div>
                      <?php echo form_error('scls_lta_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_conveyance_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_conveyance_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_conveyance_value_1');
                      $field_value_2 = set_value('scls_conveyance_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_conveyance_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_conveyance_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Conveyance Allowance<span class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_conveyance_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_conveyance_value_1"
                              id="scls_conveyance_value_1"
                              class="form-control scls_conveyance_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_conveyance_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_conveyance_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_conveyance_value_2"
                              id="scls_conveyance_value_2"
                              class="form-control scls_conveyance_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_conveyance_value_2'); ?>
                        </div>
                      </div>
                      <?php echo form_error('scls_conveyance_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_medical_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_medical_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_medical_value_1');
                      $field_value_2 = set_value('scls_medical_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_medical_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_medical_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Medical
                    Allowance
                    <span class="required">*</span>
                    </label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_medical_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : 'checked=checked'); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_medical_value_1"
                              id="scls_medical_value_1"
                              class="form-control scls_medical_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_medical_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_medical_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_medical_value_2"
                              id="scls_medical_value_2"
                              class="form-control scls_medical_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_medical_value_2'); ?>
                        </div>
                      </div>
                      <?php echo form_error('scls_medical_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_special_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_special_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_special_value_1');
                      $field_value_2 = set_value('scls_special_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_special_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_special_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12 text-nowrap" for="spal_uacc_id">Special
                    Allowance<span
                      class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_special_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_special_value_1"
                              id="scls_special_value_1"
                              class="form-control scls_special_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_special_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_special_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_special_value_2"
                              id="scls_special_value_2"
                              class="form-control scls_special_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_special_value_2'); ?>
                        </div>
                        <small class="help-block">Special Allowance will count on basic salary</small>
                      </div>
                      <?php echo form_error('scls_special_type'); ?>
                    </div>
                  </div>
                </div>
              </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <span class="class-group-title"><b>Deduction</b></span>
              <div class="sal-class-group" id="deduction_group">
                <div class="form-group">
                  <?php
                    $field_value = NULL;
                    $temp_value = set_value('scls_professional_tax_type');
                    if (isset($temp_value) && !empty($temp_value)) {
                      $field_value = $temp_value;
                    } else {
                      $field_value = ($is_update ? $update_data['scls_professional_tax_type'] : NULL);
                    }
                    
                    $field_value_1 = set_value('scls_professional_tax_value_1');
                    $field_value_2 = set_value('scls_professional_tax_value_2');
                    if ((isset($field_value) && !is_null($field_value))) {
                      if ((intval($field_value) === intval(1))) {
                        if (!isset($field_value_1) || empty($field_value_1)) {
                          $field_value_1 = ($is_update ? $update_data['scls_professional_tax_value'] : NULL);
                        }
                      } elseif ((intval($field_value) === intval(2))) {
                        if (!isset($field_value_2) || empty($field_value_2)) {
                          $field_value_2 = ($is_update ? $update_data['scls_professional_tax_value'] : NULL);
                        }
                      }
                    }
                    ?>
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Professional
                  Tax<span
                    class="required">*</span></label>
                  <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_professional_tax_type"
                            class="type_radio"
                            value="1"
                            <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                            >
                          </span>
                          <input type="text"
                            name="scls_professional_tax_value_1"
                            id="scls_professional_tax_value_1"
                            class="form-control scls_professional_tax_value_1"
                            value="<?php echo $field_value_1; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                            >
                          <span class="input-group-addon">%</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_professional_tax_value_1'); ?>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_professional_tax_type"
                            class="type_radio"
                            value="2"
                            <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                            >
                          </span>
                          <input type="text" name="scls_professional_tax_value_2"
                            id="scls_professional_tax_value_2"
                            class="form-control scls_professional_tax_value_2"
                            value="<?php echo $field_value_2; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                            >
                          <span class="input-group-addon">&#8377;</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_professional_tax_value_2'); ?>
                      </div>
                    </div>
                    <?php echo form_error('scls_professional_tax_type'); ?>
                  </div>
                </div>
                <div class="form-group">
                  <?php
                    $field_value = NULL;
                    $temp_value = set_value('scls_provident_fund_type');
                    if (isset($temp_value) && !empty($temp_value)) {
                      $field_value = $temp_value;
                    } else {
                      $field_value = ($is_update ? $update_data['scls_provident_fund_type'] : NULL);
                    }
                    
                    $field_value_1 = set_value('scls_provident_fund_value_1');
                    $field_value_2 = set_value('scls_provident_fund_value_2');
                    if ((isset($field_value) && !is_null($field_value))) {
                      if ((intval($field_value) === intval(1))) {
                        if (!isset($field_value_1) || empty($field_value_1)) {
                          $field_value_1 = ($is_update ? $update_data['scls_provident_fund_value'] : NULL);
                        }
                      } elseif ((intval($field_value) === intval(2))) {
                        if (!isset($field_value_2) || empty($field_value_2)) {
                          $field_value_2 = ($is_update ? $update_data['scls_provident_fund_value'] : NULL);
                        }
                      }
                    }
                    ?>
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Provident
                  Fund
                  <span class="required">*</span></label>
                  <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_provident_fund_type"
                            class="type_radio"
                            value="1"
                            <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                            >
                          </span>
                          <input type="text"
                            name="scls_provident_fund_value_1"
                            id="scls_provident_fund_value_1"
                            class="form-control scls_provident_fund_value_1"
                            value="<?php echo $field_value_1; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                            >
                          <span class="input-group-addon">%</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_provident_fund_value_1'); ?>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_provident_fund_type"
                            class="type_radio"
                            value="2"
                            <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                            >
                          </span>
                          <input type="text" name="scls_provident_fund_value_2"
                            id="scls_provident_fund_value_2"
                            class="form-control scls_provident_fund_value_2"
                            value="<?php echo $field_value_2; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                            >
                          <span class="input-group-addon">&#8377;</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_provident_fund_value_2'); ?>
                      </div>
                      <small class="help-block">PF will count on basic salary</small>
                    </div>
                    <?php echo form_error('scls_provident_fund_type'); ?>
                  </div>
                </div>
                <?php /* ?><div class="form-group">
                  <?php
                    $field_value = NULL;
                    $temp_value = set_value('scls_esic_type');
                    if (isset($temp_value) && !empty($temp_value)) {
                      $field_value = $temp_value;
                    } else {
                      $field_value = ($is_update ? $update_data['scls_esic_type'] : NULL);
                    }
                    
                    $field_value_1 = set_value('scls_esic_value_1');
                    $field_value_2 = set_value('scls_esic_value_2');
                    if ((isset($field_value) && !is_null($field_value))) {
                      if ((intval($field_value) === intval(1))) {
                        if (!isset($field_value_1) || empty($field_value_1)) {
                          $field_value_1 = ($is_update ? $update_data['scls_esic_value'] : NULL);
                        }
                      } elseif ((intval($field_value) === intval(2))) {
                        if (!isset($field_value_2) || empty($field_value_2)) {
                          $field_value_2 = ($is_update ? $update_data['scls_esic_value'] : NULL);
                        }
                      }
                    }
                    ?>
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">ESIC
                  Allowance<span
                    class="required">*</span></label>
                  <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_esic_type"
                            class="type_radio"
                            value="1"
                            <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                            >
                          </span>
                          <input type="text"
                            name="scls_esic_value_1"
                            id="scls_esic_value_1"
                            class="form-control scls_esic_value_1"
                            value="<?php echo $field_value_1; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                            >
                          <span class="input-group-addon">%</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_esic_value_1'); ?>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="input-group">
                          <span class="input-group-addon">
                          <input type="radio"
                            name="scls_esic_type"
                            class="type_radio"
                            value="2"
                            <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                            >
                          </span>
                          <input type="text" name="scls_esic_value_2"
                            id="scls_esic_value_2"
                            class="form-control scls_esic_value_2"
                            value="<?php echo $field_value_2; ?>"
                            <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                            >
                          <span class="input-group-addon">&#8377;</span>
                        </div>
                        <!-- /input-group -->
                        <?php echo form_error('scls_esic_value_2'); ?>
                      </div>
                    </div>
                    <?php echo form_error('scls_esic_type'); ?>
                  </div>
                </div><?php */ ?>
                <span>ESIC Allowance</span>
                <div class="sal-class-group" id="earning_group">
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_esic_employer_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_esic_employer_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_esic_employer_value_1');
                      $field_value_2 = set_value('scls_esic_employer_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_esic_employer_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_esic_employer_value'] : NULL);
                          }
                        }
                      }
                      ?>
                    <!-- <label class="control-label col-md-12 col-sm-12 col-xs-12" for="spal_uacc_id">ESIC
                    Allowance</label> -->
                      <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Employer<span
                      class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_esic_employer_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_esic_employer_value_1"
                              id="scls_esic_employer_value_1"
                              class="form-control scls_esic_employer_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_esic_employer_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_esic_employer_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_esic_employer_value_2"
                              id="scls_esic_employer_value_2"
                              class="form-control scls_esic_employer_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_esic_employer_value_2'); ?>
                        </div>
                      </div>
                      <?php echo form_error('scls_esic_employer_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                      $field_value = NULL;
                      $temp_value = set_value('scls_esic_employee_type');
                      if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                      } else {
                        $field_value = ($is_update ? $update_data['scls_esic_employee_type'] : NULL);
                      }
                      
                      $field_value_1 = set_value('scls_esic_employee_value_1');
                      $field_value_2 = set_value('sscls_esic_employee_value_2');
                      if ((isset($field_value) && !is_null($field_value))) {
                        if ((intval($field_value) === intval(1))) {
                          if (!isset($field_value_1) || empty($field_value_1)) {
                            $field_value_1 = ($is_update ? $update_data['scls_esic_employee_value'] : NULL);
                          }
                        } elseif ((intval($field_value) === intval(2))) {
                          if (!isset($field_value_2) || empty($field_value_2)) {
                            $field_value_2 = ($is_update ? $update_data['scls_esic_employee_value'] : NULL);
                          }
                        }
                      }
                      ?>
                      <label class="control-label col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">Employee<span
                      class="required">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_esic_employee_type"
                              class="type_radio"
                              value="1"
                              <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : "checked='checked'"); ?>
                              >
                            </span>
                            <input type="text"
                              name="scls_esic_employee_value_1"
                              id="scls_esic_employee_value_1"
                              class="form-control scls_esic_employee_value_1"
                              value="<?php echo $field_value_1; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(1)) ? null : "readonly='readonly'") : null); ?>
                              >
                            <span class="input-group-addon">%</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_esic_employee_value_1'); ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <div class="input-group">
                            <span class="input-group-addon">
                            <input type="radio"
                              name="scls_esic_employee_type"
                              class="type_radio"
                              value="2"
                              <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                              >
                            </span>
                            <input type="text" name="scls_esic_employee_value_2"
                              id="scls_esic_employee_value_2"
                              class="form-control scls_esic_employee_value_2"
                              value="<?php echo $field_value_2; ?>"
                              <?php echo ((isset($field_value) && !is_null($field_value)) ? ((intval($field_value) === intval(2)) ? null : "readonly='readonly'") : "readonly='readonly'"); ?>
                              >
                            <span class="input-group-addon">&#8377;</span>
                          </div>
                          <!-- /input-group -->
                          <?php echo form_error('scls_esic_employee_value_2'); ?>
                        </div>
                      </div>
                      <?php echo form_error('scls_esic_employee_type'); ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php
                    $field_value = NULL;
                    $temp_value = set_value('scls_esic_gross_limit');
                    if (isset($temp_value) && !empty($temp_value)) {
                      $field_value = $temp_value;
                    } else {
                      $field_value = ($is_update ? $update_data['scls_esic_gross_limit'] : NULL);
                    }
                    ?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="scls_esic_gross_limit">Basic Salary <span
                      class="required">*</span> <span class="text-bold" style="margin-left: 5px;"> <= </span></label>
                      <div class="col-md-9 col-sm-9 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="scls_esic_gross_limit"
                          name="scls_esic_gross_limit" type="text" required="required"
                          class="form-control col-md-7 col-xs-12" placeholder="Basic Salary Limit" data-parsley-required-message="Please enter gross salary limit"/>
                          <!-- <small class="help-block">Basic Salary </small> -->
                        <?php echo form_error('scls_esic_gross_limit'); ?>  
                      </div>
                  </div>
                </div>
              </div>  
            </div>
          </div>
          <div class="ln_solid"></div>
          <div class="static-footer-btn sticky">
            <div class="">
              <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
              <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $cnt["url"]; ?>'">Cancel</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<!-- for datatable code -->
<script type="text/javascript">
  function get_user_salary(event) {
      var uacc_ext_designation = parseFloat($("#spal_uacc_id").val());
  
      if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null) {
          var select_str = '';
          $.ajax({
              url: "<?php echo $cnt["url"]; ?>" + "get_user_salary/" + uacc_ext_designation,
              data: $("#select_branch_form").serialize(),
              type: "GET",
              beforeSend: function () {
                  waitingDialog.show('Please Wait...');
              },
              success: function (returnData) {
                  if (typeof returnData !== "undefined" && returnData !== null) {
                      if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null) {
                          if (returnData.is_success === true) {
                              if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null) {
                                  var $return_data = returnData.return_data;
                                  $("#spal_old_salary").val($return_data.uacc_ext_salary);
                              }
                          } else {
                             show_stack('warning',returnData.msg_string);
                          }
                      } else {
                          show_stack('error','Server encounter an error');
                      }
                  } else {
                      show_stack('error','Server encounter an error');
                  }
              },
              error: function (xhr, ajaxOptions, thrownError) {
                  show_stack('error','Server encounter an error');
              },
              complete: function () {
                  waitingDialog.hide();
              }
          });
      } else {
          show_stack('error','Designation not found');
      }
  }
  
  $(document).ready(function () {
      $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
          var ok = $('.parsley-error').length === 0;
          $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
      });
      $(".date_type").datetimepicker({
          format: 'MM/YYYY',
      });
      $(".type_radio").change(function (event) {
          // console.log("radio button change event fire");
          $this = $(this);
          var $radio_name = $(this).attr("name");
          var radio_text_length = $('input[name="' + $radio_name + '"]:radio').length;
          var radio_text = $('input[name="' + $radio_name + '"]:radio');
  
          if (radio_text_length > 0) {
              radio_text.each(function (index, item) {
                  var $text_box_parent = $(item).closest("div.input-group").find("input:text");
                  $text_box_parent.attr("readonly", "readonly");
                  $text_box_parent.val(null);
                  if ($this.is(item)) {
                      $text_box_parent.removeAttr("readonly");
                  }
              });
          }
      });
  
  });
</script>
<!-- /for datatable code -->