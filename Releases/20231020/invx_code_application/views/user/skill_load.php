<?php
    $is_cnt_settings = FALSE;
    $isView = $isInsert = $isEdit = $isDelete = FALSE;
        if (isset($cnt_settings)) {
            $cnt = $cnt_settings["cnt"];
            $cnt_child = $cnt_settings["cnt_child"];
            $cnt_key = $cnt_settings["cnt_key"];
            $child = $cnt_settings["child"];
            $is_cnt_settings = TRUE;
            $getSkillPermission = $cnt_child["cnt_10_8"];

            if($this->auth->is_privileged($getSkillPermission["privilege_key"], $this->load->get_var("can_view")) ){
                $isView = TRUE;
            }

            if($this->auth->is_privileged($getSkillPermission["privilege_key"], $this->load->get_var("can_add")) ){
                $isInsert = TRUE;
            }

            if($this->auth->is_privileged($getSkillPermission["privilege_key"], $this->load->get_var("can_update")) ){
                $isEdit = TRUE;
            }

            if($this->auth->is_privileged($getSkillPermission["privilege_key"], $this->load->get_var("can_delete")) ){
                $isDelete = TRUE;
            }
        }

    if($is_emp == 1){
        $skillAddFun = $cnt["url"]. "skillAddFun";
        $filterSkillData = $cnt["url"] . "filterSkillData/";
        $deleteSkillFun = $cnt["url"] . "deleteSkillFun/";
        $getSkillEditedDetails = $cnt["url"] ."getSkillEditedDetails/";
        $skillUpdateFun = $cnt["url"] ."skillUpdateFun/";
    }elseif($is_emp == 2){
        $skillAddFun = base_url(). "profile_verify/skillAddFun";
        $filterSkillData = base_url(). "profile_verify/filterSkillData/";
        $deleteSkillFun = base_url(). "profile_verify/deleteSkillFun/";
        $getSkillEditedDetails = base_url(). "profile_verify/getSkillEditedDetails/";
        $skillUpdateFun = base_url(). "profile_verify/skillUpdateFun/";
        $isView = $isInsert = $isEdit = $isDelete = TRUE;
    }else{
        $skillAddFun = base_url(). "profile/skillAddFun";
        $filterSkillData = base_url(). "profile/filterSkillData/";
        $deleteSkillFun = base_url(). "profile/deleteSkillFun/";
        $getSkillEditedDetails = base_url()."profile/getSkillEditedDetails/";
        $skillUpdateFun = base_url()."profile/skillUpdateFun/";
        $isView = $isInsert = $isEdit = $isDelete = TRUE;
    }
    $requiredSkill = get_preference_setting(); //get required skil prefereance value.
    ?>
<!-- ColorSlider Css -->
<style>
    .coloredSlider .ui-slider-range { 
        background: white; 
    }
    .coloredSlider .ui-state-default, .ui-widget-content .ui-state-default {
        background: none;
        background-color: #FFF;
    }

    .ski-rating{
        border:0; 
        color:blue; 
        font-weight:bold;
    }
    
</style>
<!-- End ColorSlider Css -->

<div>  <!-- Delete Dialog box code -->
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="modal fade" tabindex="-1" role="dialog" id="skillDeleteBtn">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove skill.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div> <!-- END Delete Dialog box code -->

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content"> <!-- MAIN PAGE DIV -->
    <?php if($isInsert){  ?> 
        <div class="panel panel-white panel-default">
            <div class="panel-heading">
                <h4 class="text-semibold panel-title theme-color">
                Add Skills
                </h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                    <li><a data-action="collapse" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne"></a></li>
                    </ul>
                </div>
            </div>
            <!-- Start Skill Add div code -->
            <div id="collapseOne" class="panel-collapse divCol collapse in">
                <div class="panel-body">
                    <div class="addBtnDiv">
                        <a  class="btn theme-bg-color btn-labeled skill-save-btn"><b><i class="icon-plus3"></i></b> Add</a> 
                    </div>
                    <div class="updateBtnDiv">
                        <a  class="btn theme-bg-color btn-labeled skill-update-btn"><b><i class="icon-plus3"></i></b> Update</a> 
                    </div>
                    <div class="main-skill-div main-div-css">
                        <div class="skill-container">
                            <div class="row d-flex skill-contain" data-id="1">
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <label>Skill Name<span class="require">*</span> </label>
                                    <input type="text" class="hidden" name="indexArray[]" id="indexArray-1" value="1">
                                    <input type="text" class="hidden" name="skillId[]" id="skillId-1" value="">
                                    <input type="text" class="hidden" name="skillFinalName[]" id="skillFinalName-1" value="">
                                    <input type="text" id="skill_name-1" data-id="1" name="skill_name[]" class="form-control skill-auto typeahead-basic" placeholder="Type Skill Name">
                                    <?php echo form_error('skill_name'); ?>
                                    <div id="skill-name-err-1" class="skill-error"></div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <label>Exp. In Years<span class="require">*</span> </label>
                                    <input id="experience-1" name="experience[]" type="text" class="form-control col-md-7 col-xs-12 ski-exp" data-parsley-errors-container="#skill-exp-err-1" placeholder="Experience" minlength="1" maxlength="3"/>
                                    <?php echo form_error('experience'); ?>
                                    <div id="skill-exp-err-1" class="skill-error"></div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <label>Rating<span class="require">*</span> </label>
                                    <input type="text" id="rating-1" name="rating[]" value="0" class="ski-rating" readonly>
                                    <div class="coloredSlider" id="coloredSlider-1"></div>
                                    <?php echo form_error('rating'); ?>
                                    <div id="skill-rating-err-1" class="skill-error"></div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <label>Description</label>
                                    <textarea rows="2" id="description-1" name="description[]" class="form-control col-md-7 col-xs-12 ski-des" placeholder="Description"></textarea>
                                </div>
                            </div> 
                        </div> 
                        <div class="skill-add-btn">
                            <span class="glyphicon glyphicon-plus-sign add_skill_btn skill-add-row"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Skill Add div code -->
        </div>
    <?php } ?>    
    <?php if($isView){  ?>    
        <div class="panel panel-white">
            <div class="panel-heading">
                <h4 class="text-semibold panel-title theme-color">
                    All Skills
                </h4>
            </div>
            <div class="panel-body bodySkillPanel"> <!-- LISTING SKILL DIV -->
                <div class="row">
                    <div class="clearfix">
                    </div> 
                        <table id="skills-user-tbl" class="table datatable-basic" cellspacing="0" width="100%"> 
                            <thead>
                                <tr>
                                    <th>Skill Name </th> 
                                    <th>Experience</th>
                                    <th>Rating</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                </div>
            </div> <!-- END LISTING SKILL DIV -->
        </div>
    <?php } ?>    
    </div> <!-- END MAIN PAGE DIV -->
</div>
<link href="<?php echo base_url() . 'assets/css/jquery-ui.css'; ?>" rel="stylesheet" type="text/css">
<script src="<?php echo base_url() . 'assets/js/jquery-ui.min.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/skillslider.js'; ?>"></script>

<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/autosize.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/formatter.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/typeahead/typeahead.bundle.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/typeahead/handlebars.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/passy.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/inputs/maxlength.min.js'; ?>"></script>

<script type="text/javascript">  /* Start javascript Code */
var skillIndexArray = [1];
var skillArrayContain = [];
var skillId;
var skillNameFinal;
var getIndexVal;
var lastEl = 1;
var clickType = 1;
var passedArray = [];
var storeMainSkillArray = [];
var tempStoreArray = [];
var alldata = 0;
var skillUpdateArray = [];
storeMainSkillArray = <?php echo json_encode($skill_auto_data); ?>; //STORE ALL AVAILABLE SKILLS 
passedArray = storeMainSkillArray;
//var getExpDataId = 1;

    // Start Insert Skill mandatory error display and hide code
    var requiredSkill = <?php echo json_encode($requiredSkill); ?>;
    var allrequiredSkill = requiredSkill.required_skill;
    var alldata = document.getElementById("is_skill_available").value;
    
    $('.updateBtnDiv').hide();
    if(alldata >= allrequiredSkill){
        $("#is_skill_available-error").hide();
        $('.isSkillDiv').hide();
    }else{
        $("#is_skill_available-error").show();
    } /** End Start Insert Skill mandatory error display and hide code */

    //Listing record code start
    $(document).ready(function () {
        var skillsUserTable = $('#skills-user-tbl').DataTable({
            responsive:true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?=$filterSkillData?>",
                "type": "POST",
                "data" : { "uacc_id" : uacc_id } ,
            },
            'createdRow': function( row, data, dataIndex ) {
                var getId = $(row).find("td:eq(0)").find("span").attr("id");
                $(row).addClass("skill-tr");
                $(row).attr("id","skill_tr_"+getId);
                $(row).attr("data-id",getId); 
                $(row).find("td:eq(2)").addClass("skill-rat");
                $(row).find("td:eq(2)").html();
            },
            "columnDefs": [{"targets": [ 4 ],"orderable": false,className: "text-center"},{"targets": [ 3 ],"width": "40%", "orderable": false}],
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        }); 
    }); //End listing record fun.

    /** on click add button to added dynamically row */
    $(function() {
        $('.add_skill_btn').on('click', function( e  ) {

            var getErrDataId = $( this ).parent().parent().children().find("div.skill-contain:last").attr("data-id");

            var skillErrorStatus = false;
            var skill_name = $('#skill_name-'+getErrDataId).val(); 
            var experience = $("#experience-"+getErrDataId).val();
            var rating = $("#rating-"+getErrDataId).val();
            var description = $("#description-"+getErrDataId).val();

            //Check jquery validation
            if(skill_name != skillNameFinal){
                skillErrorStatus = true;
                $("#skill-name-err-"+getErrDataId).html("please select skills");
            }
            if (!skill_name) {
                skillErrorStatus = true;
                $("#skill-name-err-"+getErrDataId).html("please select skills");
            }
            if (!skillId) {
                skillErrorStatus = true;
                $("#skill-name-err-"+getErrDataId).html("please select skills");
            }
            if (!experience) {
                skillErrorStatus = true;
                $("#skill-exp-err-"+getErrDataId).html("please enter exp. in years");
            }
            if (rating == 0) {
                skillErrorStatus = true;
                $("#skill-rating-err-"+getErrDataId).html("rating should be greater than 0");
            }
            if(skillErrorStatus){
                return false;
            } //end validation code.
            
            // Start hidden field set increment value code
            let is_skill_available = $('#is_skill_available').val();
            let totalSkill = ++is_skill_available;
            document.getElementById("is_skill_available").value = totalSkill;
            //end hidden field set value code

            //Get Last Array Index
            //lastEl = skillIndexArray[skillIndexArray.length-1];
            lastEl = getErrDataId;
            $(".typeahead-basic").typeahead("destroy");//Destroy typehead autocomplate

            skillIndexArray.push(++lastEl);

            e.preventDefault();
        
            var htmlData = '<div class="row d-flex skill-contain" data-id="'+lastEl+'" style="margin-top: 10px;">';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input type="text" class="hidden" name="indexArray[]" value="'+lastEl+'" id="indexArray-'+lastEl+'"><input type="text" class="hidden" name="skillId[]" id="skillId-'+lastEl+'" value=""><input type="text" class="hidden" name="skillFinalName[]" id="skillFinalName-'+lastEl+'" value=""> <input type="text" id="skill_name-'+lastEl+'" name="skill_name[]" data-id="'+lastEl+'" class="form-control skill-auto typeahead-basic" placeholder="Type Skill Name"><div id="skill-name-err-'+lastEl+'" class="skill-error"></div></div>';

            htmlData += '<div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"><input id="experience-'+lastEl+'" name="experience[]" type="text" class="form-control col-md-7 col-xs-12 ski-exp" data-parsley-errors-container="#skill-exp-err-'+lastEl+'" placeholder="Experience" minlength="1" maxlength="3"/><div id="skill-exp-err-'+lastEl+'" class="skill-error"></div></div>';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input type="text" class="ski-rating" id="rating-'+lastEl+'" name="rating[]" value="0" readonly><div class="coloredSlider" id="coloredSlider-'+lastEl+'"></div><div id="skill-rating-err-'+lastEl+'" class="skill-error"></div></div>';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><textarea rows="2" id="description-'+lastEl+'" name="description[]" class="form-control col-md-7 col-xs-12" placeholder="Description"></textarea></div>';

            htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove skill-remove-row"></span></div>';

            htmlData += '</div>';

            $(htmlData).appendTo( '.skill-container' );

            //START AUTOCOMPLETE DYNAMIC CODE.
            //storeMainSkillArray = <?php echo json_encode($skill_auto_data); ?>;
            //passedArray = storeMainSkillArray;
            passedArray = passedArray.filter(function (el) {
                return el != null;
            });
            $('.typeahead-basic').typeahead(
                {
                    hint: true,
                    highlight: true,
                    minLength: 1,
                },
                {
                    name: 'name',
                    displayKey: 'name',
                    id: 'id',
                    source: substringMatcher(passedArray),
                    templates: {
                        empty: ['<div align = "center"> <b> No results found </b> </div>']
                    },
                }
            ).bind('typeahead:selected', function (obj, datum) {
                skillNameFinal = datum.name;
                var dataId = $(this).attr("data-id");
                $("#skill-name-err-"+dataId).html("");
                skillId = datum.id;
                $('#skillId-'+dataId).val(skillId);
                $('#skillFinalName-'+dataId).val(skillNameFinal);

                //remove array code.
                tempStoreArray.push({'id':skillId , 'name':skillNameFinal});
                var getRemoveIndex = $.map(passedArray, function(elementOfArray, indexInArray) {
                    if (elementOfArray.id == skillId) {
                        return indexInArray;
                    }
                });
            
                passedArray.splice(getRemoveIndex, 1);

            }); //end autocomplete dynamic code

            //start rating slider dynamic fun
            skillArrayContain = [];
            var skillRating = $(".ski-rating");
            var getDataRating;
            var ratingId;
            $.each(skillRating, function(i, item) {
                getDataRating = $(item).val();
                if(getDataRating){
                    ratingId = $(item).attr("id");
                    ratingId = ratingId.split("-");
                    ratingId = ratingId[1];
                    skillArrayContain.push({ratingIndex: getDataRating, ratingId: ratingId});
                }
            });

            $(function() {
                $( ".coloredSlider" ).slider({
                    orientation: "horizontal",
                    range: "min",
                    min: 0,
                    max: 5,
                    step: 0.5,
                    value: 0,
                    change: refreshSwatch,
                    slide: function( event, ui ) {
                        var getDataId = $(this).attr("id");
                        getDataId = getDataId.split("-");
                        getIndexVal = getDataId[1];
                        $("#rating-"+getIndexVal).val( ui.value );
                        $("#skill-rating-err-"+getIndexVal).hide();
                    }
                });
                var getDataId = $(this).attr("id");
                $( "#rating-"+getDataId ).val( $( "#coloredSlider-"+getDataId ).slider( "value" ) );
            }); 
            //end rating slider dynamic fun.
        });
        $(document).on('click', '.remove', function( e ) { //remove dynamic row
            e.preventDefault();
            $(this).closest( 'div.skill-contain' ).remove();

            // Start hidden field set value code
            let is_skill_available = $('#is_skill_available').val();
            const totalSkill = --is_skill_available;
            document.getElementById("is_skill_available").value = totalSkill;
            //end hidden field set value code
        }); //End
    }); 
    /** End code add row dynamically */

    // START NEW AUTOCOMPLETE TEXT CODE static
    var substringMatcher = function(strs) {
        return function findMatches(q, cb) {
            var matches, substringRegex;
            matches = [];
            substrRegex = new RegExp(q, 'i');
            $.each(strs, function(i, str) {
                if (substrRegex.test(str.name , str.id)) {
                    matches.push({id: str.id,name: str.name });
                }
            });
            cb(matches);
        };
    }; //end this function

    //Auto complate code static
    //storeMainSkillArray = <?php echo json_encode($skill_auto_data); ?>;
    //passedArray = storeMainSkillArray;
    // passedArray = passedArray.filter(function (el) {
    //     return el != null;
    // });

    $('.typeahead-basic').typeahead(
        {
            hint: true,
            highlight: true,
            minLength: 1,
        },
        {
            name: 'name',
            displayKey: 'name',
            id: 'id',
            source: substringMatcher(passedArray),
            templates: {
            empty: ['<div align = "center"> <b> No results found </b> </div>']
            },
        }
    ).bind('typeahead:selected', function (obj, datum) { //to get selected value.
        skillNameFinal = datum.name;
        var dataId = $(this).attr("data-id");
        $("#skill-name-err-"+dataId).html("");
        skillId = datum.id;
        $('#skillId-1').val(skillId); 
        $('#skillFinalName-1').val(skillNameFinal); 

        //remove array code.
        tempStoreArray.push({'id':skillId , 'name':skillNameFinal});
        var getRemoveIndex = $.map(passedArray, function(elementOfArray, indexInArray) {
            if (elementOfArray.id == skillId) {
                return indexInArray;
            }
        });
        passedArray.splice(getRemoveIndex, 1);
        
    });
    //END THIS CODE AUTOCOMPLETE.
    
    
    //on click +Add button to insert all skills
    $( ".skill-save-btn" ).on( "click", function() {

        var indexArray = $('input[name="indexArray[]"]').map(function () {
            return $(this).val();
        }).get();

        var user_id = uacc_id;
        
        var skillNameGetKeyValue = [];
        indexArray.forEach(function(item,index,indexArray) {
            skillNameGetKeyValue.push([ {indexArray : $("#indexArray-"+item).val(), skillId : $("#skillId-"+item).val(), skillFinalName : $("#skillFinalName-"+item).val(), skillName : $("#skill_name-"+item).val(), experience : $("#experience-"+item).val(), rating : $("#rating-"+item).val(), description : $("#description-"+item).val()} ]);
        });

        var skillErrorStatus = false; //check client validation

        skillNameGetKeyValue.forEach(function (e) { //client validations
            e.forEach(function (i) {
                if (!i.skillName) {
                    skillErrorStatus = true;
                    $("#skill-name-err-"+i.indexArray).html("please select skills");
                }
                if(i.skillName != i.skillFinalName){
                    skillErrorStatus = true;
                    $("#skill-name-err-"+i.indexArray).html("please select skills");
                }
                if (!i.skillId) {
                    skillErrorStatus = true;
                    $("#skill-name-err-"+i.indexArray).html("please select skills");
                }
                if (!i.experience) {
                    skillErrorStatus = true;
                    $("#skill-exp-err-"+i.indexArray).html("please enter exp. in years");
                }
                if (i.rating == 0) {
                    skillErrorStatus = true;
                    $("#skill-rating-err-"+i.indexArray).html("rating should be greater than 0");
                }
            });
        });
        if(skillErrorStatus){
            return false;
        }

        var skillAddFun = '<?php echo $skillAddFun ?>'; //pass Url
        $.ajax({
            url: skillAddFun,
            type: "POST",
            data: {
                "uacc_id" : user_id, //pass current user id
                "skillAllData" :skillNameGetKeyValue , //pass array of values
                },
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                // Start hidden field set increment value code
                let is_skill_available = $('#is_skill_available').val();
                const totalSkill = ++is_skill_available;
                document.getElementById("is_skill_available").value = totalSkill;
                //end hidden field set value code
                if (returnData.is_success) {
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.bg-success").remove();
                    },3000);
                    $.when().done(function() {
                        var skillPara = {'user_id': uacc_id}
                        $(".skill-page_contain").load(load_skill_page, {'skill_para' : skillPara},function(data, status, jqXGR) { waitingDialog.hide(); });
                    });
                }else{
                show_stack('error',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                }
                waitingDialog.show('Please Wait...');
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    }); //end add skill code.

    //on click update skill
    $( ".skill-update-btn" ).on( "click", function() {
        var indexArray = $('input[name="indexArray[]"]').map(function () {
            return $(this).val();
        }).get();

        var user_id = uacc_id;

        var skillNameGetKeyValue = [];
        indexArray.forEach(function(item,index,indexArray) {
            skillNameGetKeyValue.push([ {indexArray : $("#indexArray-"+item).val(), experience : $("#experience-"+item).val(), rating : $("#rating-"+item).val(), description : $("#description-"+item).val(), uacc_id:user_id, id: skillUpdateArray.id } ]);
        });

        var skillErrorStatus = false; //check client validation

        skillNameGetKeyValue.forEach(function (e) { //client validations
            e.forEach(function (i) {
                if (!i.experience) {
                    skillErrorStatus = true;
                    $("#skill-exp-err-"+i.indexArray).html("please enter exp. in years");
                }
                if (i.rating == 0) {
                    skillErrorStatus = true;
                    $("#skill-rating-err-"+i.indexArray).show();
                    $("#skill-rating-err-"+i.indexArray).html("rating should be greater than 0");
                }
                if (i.rating < skillUpdateArray.rating) {
                    skillErrorStatus = true;
                    $("#skill-rating-err-"+i.indexArray).show();
                    $("#skill-rating-err-"+i.indexArray).html("please enter valid rating");
                }
                if (i.experience < skillUpdateArray.experience) {
                    skillErrorStatus = true;
                    $("#skill-exp-err-"+i.indexArray).html("Please enter valid exp. in years");
                }
            });
        });
        if(skillErrorStatus){
            return false;
        }
        
        const updatedSkillArr = skillNameGetKeyValue[0][0]; 

        var skillUpdateFun = '<?php echo $skillUpdateFun ?>'; //pass Url
        $.ajax({
            url: skillUpdateFun,
            type: "POST",
            data: {
                "skillAllUpdatedData" :updatedSkillArr , //pass array of values
            },
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                //end hidden field set value code
                if (returnData.is_success) {
                    $('.skill-add-btn').show();
                    $('.addBtnDiv').show();
                    $("#skill_name-1").prop('disabled', false);
                    $('.updateBtnDiv').hide();
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.bg-success").remove();
                    },3000);
                    $.when().done(function() {
                        var skillPara = {'user_id': uacc_id}
                        $(".skill-page_contain").load(load_skill_page, {'skill_para' : skillPara},function(data, status, jqXGR) { waitingDialog.hide(); });
                    });
                }else{
                show_stack('error',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                }
                waitingDialog.show('Please Wait...');
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    }); //End Update skill

    //delete record code start
    $("#skillDeleteBtn button.confirm").on("click", function () {
        if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null)){
            var deleteSkillUrl = "<?php echo $deleteSkillFun; ?>" + delete_id;
            $.ajax({
                url: deleteSkillUrl,
                type: "POST",
                data: {
                    "uacc_id" : uacc_id,
                    "deleteId" : delete_id,
                },
                beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    // Start hidden field set value code
                    let is_skill_available = $('#is_skill_available').val();
                    const totalSkill = --is_skill_available;
                    document.getElementById("is_skill_available").value = totalSkill;
                    //end hidden field set value code
                    if (returnData){
                        if (returnData.is_success){
                            $('#skill_tr_'+delete_id).remove();
                            show_stack('success',returnData.msg_string);
                            setTimeout(function(){
                                $(".alert.bg-success").remove();
                            },3000);
                            waitingDialog.show('Please Wait...');
                            $.when().done(function() {
                                var skillPara = {'user_id': uacc_id}
                                $(".skill-page_contain").load(load_skill_page, {'skill_para' : skillPara},function(data, status, jqXGR) { waitingDialog.hide(); });
                                $( ".modal-backdrop" ).remove();
                                $('#body').removeClass();
                                $("#body").addClass('no-banner pace-done');
                                $("#body").removeAttr("style");
                            });
                        } else {
                            show_stack('error',returnData.msg_string);
                            setTimeout(function(){
                                $(".alert.alert-styled-left").remove();
                            },3000);
                        }
                        $("#skillDeleteBtn").modal('hide');
                    } else {
                        show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $(this).removeAttr("disabled");
                }
            });
        }
    }); 

    $(document).on("click", ".listDeleteButton", function () {
        $this = $(this);
        var data = $this.attr("data-id");
        if (typeof data != "undefined" && data != null && data.length > 0){
            delete_id = data;
            delete_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
        } else {
            delete_id = null;
            delete_row = null;
            delete_table_select = null;
        }
    }); //end delete code

    //update table
    $(document).on("click", ".listEditButton", function () {
        $this = $(this);
        var data = $this.attr("data-id");
        var skillgetUpdateData = '<?php echo $getSkillEditedDetails ?>'; //pass Url
        $.ajax({
            url: skillgetUpdateData,
            type: "POST",
            data: {
                "uacc_id" : uacc_id,
                "updateId" : data,
            },
            beforeSend: function () {
                $(this).attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData){
                    if(returnData.result){
                        const storeResult = returnData.result;
                        skillUpdateArray = storeResult;
                        $('#skill_name-1').val(storeResult.name);
                        $('#experience-1').val(storeResult.experience);
                        $('#rating-1').val(storeResult.rating);
                        $('#description-1').val(storeResult.description);
                        $('.skill-add-btn').hide();
                        $('.addBtnDiv').hide();
                        $("#skill_name-1").prop('disabled', true);
                        $('.updateBtnDiv').show();

                        skillArrayContain = [];
                        var skillRating = $(".ski-rating");
                        var getDataRating;
                        var ratingId;
                        $.each(skillRating, function(i, item) {
                            getDataRating = $(item).val();
                            if(getDataRating){
                                ratingId = $(item).attr("id");
                                ratingId = ratingId.split("-");
                                ratingId = ratingId[1];
                                skillArrayContain.push({ratingIndex: getDataRating, ratingId: ratingId});
                            }
                        });
                        
                        $(function() {
                            $( ".coloredSlider" ).slider({
                                orientation: "horizontal",
                                range: "min",
                                min: 0,
                                max: 5,
                                step: 0.5,
                                value: 0,
                                change: refreshSwatch,
                                slide: function( event, ui ) {
                                    var getDataId = $(this).attr("id");
                                    getDataId = getDataId.split("-");
                                    getIndexVal = getDataId[1];
                                    $("#rating-"+getIndexVal).val( ui.value );
                                    $("#skill-rating-err-"+getIndexVal).hide();
                                }
                            });
                            var getDataId = $(this).attr("id");
                            $( "#rating-"+getDataId ).val( $( "#coloredSlider-"+getDataId ).slider( "value" ) );
                        });
                    }else{
                        show_stack('error',returnData.msg_string);
                        setTimeout(function(){
                            $(".alert.alert-styled-left").remove();
                        },3000);
                    }
                } else {
                    show_stack('error',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                    show_stack('error','Server encounter an error');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter on error');
            },
            complete: function () {
                $(this).removeAttr("disabled");
            }
        });
    }); //end update function

    // rating slider static start.
    $(function() {
        $( "#coloredSlider-1" ).slider({
            orientation: "horizontal",
            range: "min",
            min: 0,
            max: 5,
            step: 0.5,
            value: 0,
            change: refreshSwatch,
            slide: function( event, ui ) {
                $( "#rating-1" ).val( ui.value );
                $("#skill-rating-err-1").hide();
            }
        });
        $( "#rating-1" ).val( $( "#coloredSlider-1" ).slider( "value" ) );

    }); //end rating static slider.

    //on rating value change to call colorslider class and set value
    $(document).on("change mouseover mouseleave click", ".coloredSlider", function (event, ui) {
        skillArrayContain = [];
        var skillRating = $(".ski-rating");
        var getDataRating;
        var ratingId;
        $.each(skillRating, function(i, item) {
            getDataRating = $(item).val();
            if(getDataRating){
                ratingId = $(item).attr("id");
                ratingId = ratingId.split("-");
                ratingId = ratingId[1];
                skillArrayContain.push({ratingIndex: getDataRating, ratingId: ratingId});
            }
        });
        
        $(function() {
            $( ".coloredSlider" ).slider({
                orientation: "horizontal",
                range: "min",
                min: 0,
                max: 5,
                step: 0.5,
                value: 0,
                change: refreshSwatch,
                slide: function( event, ui ) {
                    var getDataId = $(this).attr("id");
                    getDataId = getDataId.split("-");
                    getIndexVal = getDataId[1];
                    $("#rating-"+getIndexVal).val( ui.value );
                    $("#skill-rating-err-"+getIndexVal).hide();
                }
            });
            var getDataId = $(this).attr("id");
            $( "#rating-"+getDataId ).val( $( "#coloredSlider-"+getDataId ).slider( "value" ) );
        }); 
    }); //end rating value change slider.

    //Only Numeric value allow in experience field
    $(document).on("keypress", ".ski-exp", function (event) {
        var getExpDataId = $( this ).closest(".skill-contain").attr("data-id");
        if (event.which != 46 && (event.which < 47 || event.which > 59)){
            event.preventDefault();
            if ((event.which == 46) && ($(this).indexOf('.') != -1)) {
                event.preventDefault();
            }
            $("#skill-exp-err-"+getExpDataId).html("only numeric value allow");
            setTimeout(function(e){
                $("#skill-exp-err-"+getExpDataId).html("");
            },4000);
            return false;
        }else{       
            $("#skill-exp-err-"+getExpDataId).html("");
        }
    }); //end only numeric value code

    //on blur event in skill name check empty to active and just click to deactive.
    $(document).on("blur", ".skill-auto", function () {
        var getsKillIndex = $(this).attr("data-id");
        var getSkillName = $("#skill_name-"+getsKillIndex).val();
        var getRemoveIndex;
        if(getSkillName){ 
            var skillHiddenId = $('#skillId-'+getsKillIndex).val();
            var skillHidddenName = $('#skillFinalName-'+getsKillIndex).val();
            
            if(skillHidddenName == getSkillName){
                getRemoveIndex = $.map(tempStoreArray, function(elementOfArray, indexInArray) {
                    if (elementOfArray.id == skillHiddenId) {
                        return indexInArray;
                    }
                });
                if (getRemoveIndex.length === 0) {
                    var getRemoveIndexIn;
                    tempStoreArray.push({'id':skillHiddenId , 'name':skillHidddenName});

                    getRemoveIndexIn = $.map(passedArray, function(elementOfArray, indexInArray) {
                        if (elementOfArray.id == skillHiddenId) {
                            return indexInArray;
                        }
                    });
                    passedArray.splice(getRemoveIndexIn, 1);
                }
            }else{
                var getRemoveNewIndex;
                getRemoveNewIndex = $.map(passedArray, function(elementOfArray, indexInArray) {
                    if (elementOfArray.id == skillHiddenId) {
                        return indexInArray;
                    }
                });
                if (getRemoveNewIndex.length === 0) {
                    passedArray.push({'id':skillHiddenId , 'name':skillHidddenName});
                    var getRemoveNewIndexId = $.map(tempStoreArray, function(elementOfArray, indexInArray) {
                        if (elementOfArray.id == skillHiddenId) {
                            return indexInArray;
                        }
                    });
                    tempStoreArray.splice(getRemoveNewIndexId, 1);
                    $('#skillId-'+getsKillIndex).val("");
                    $('#skillFinalName-'+getsKillIndex).val("");
                }
            } 
        }
    }); //end on blur method

    //on click skill name to active skill name value.
    $(document).on("click", ".skill-auto", function () {    
        var getRemoveIndex;
        var getDataIndex = $(this).attr('data-id');
        var skillHiddenId = $('#skillId-'+getDataIndex).val();
        var skillHidddenName = $('#skillFinalName-'+getDataIndex).val();

        if(skillHiddenId && skillHidddenName){
            getRemoveIndex = $.map(passedArray, function(elementOfArray, indexInArray) {
                if (elementOfArray.id == skillHiddenId) {
                    return indexInArray;
                }
            });
            if (getRemoveIndex.length === 0) {
                passedArray.push({'id':skillHiddenId , 'name':skillHidddenName});

                getRemoveIndex = $.map(tempStoreArray, function(elementOfArray, indexInArray) {
                    if (elementOfArray.id == skillHiddenId) {
                        return indexInArray;
                    }
                });
                tempStoreArray.splice(getRemoveIndex, 1);
            }
        }
    }); //on click end.

    //Only alphabet value allow in Skill name
    /* $(document).on("keypress", ".skill-auto", function (event) {
        var getSkillDataId = $( this ).closest(".skill-contain").attr("data-id");
        var regex = new RegExp("^[a-zA-Z ]+$");
        var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
        if (!regex.test(key)) {
            event.preventDefault();
            $("#skill-name-err-"+getSkillDataId).html("<p class='skill-no-err skill-error'>only alphabet value allow</p>");
            setTimeout(function(e){
                $("#skill-name-err-"+getSkillDataId).html("");
            },2500);
            return false;
        }else{
            $("#skill-name-err-"+getSkillDataId).html("");
        }
    }); */

    //hide div onkeypress skill name
    /* $('#skill_name-'+lastEl).on('keyup keydown keypress', function () {
        if(!$(this).val()){
            $("#skill-name-err-"+lastEl).show();
        }
    }); */  //end  
</script>  <!-- END javascript code -->