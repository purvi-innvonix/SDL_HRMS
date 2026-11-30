<?php
$data = get_organization_detail();
$basic_info = $profile_data['user_accounts'];
?>
<table border="1" cellpadding="4">
    <tbody>
        <tr>
            <td align="center" colspan="8" style="font-size:12pt;"><b>EMPLOYEE DETAILS FORM</b></td>
        </tr>

        <?php  
           $first_name = ($basic_info['first_name'] ? ucfirst($basic_info['first_name']) : NULL);
           $middle_name = ($basic_info['first_name'] ? ucfirst($basic_info['middle_name']) : NULL);
           $last_name = ($basic_info['first_name'] ? ucfirst($basic_info['last_name']) : NULL); 
        ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Employee Full Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $first_name." ".$middle_name." ".$last_name; ?></td>
        </tr>

    <?php  $uacc_ext_contact_no1 = ($basic_info['uacc_ext_contact_no1'] ? $basic_info['uacc_ext_contact_no1'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Contact No</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_contact_no1; ?></td>
        </tr>

    <?php  $uacc_ext_contact_no2 = ($basic_info['uacc_ext_contact_no2'] ? $basic_info['uacc_ext_contact_no2'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Alternate No</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_contact_no2; ?></td>
        </tr>

    <?php  $uacc_personal_email = ($basic_info['uacc_personal_email'] ? $basic_info['uacc_personal_email'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Email Id</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_personal_email; ?></td>
        </tr>

    <?php  
        if(!empty($basic_info['uacc_dob'])){
            $uacc_dob = DateTime::createFromFormat('Y-m-d', $basic_info['uacc_dob']);
            $dob = $uacc_dob->format("d-m-Y");
        }else{
            $dob = "";
        }
    ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Employee DOB</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $dob; ?></td>
        </tr>

    <?php  $uacc_ext_contact_no2 = ($basic_info['uacc_ext_contact_no2'] ? $basic_info['uacc_ext_contact_no2'] : NULL); ?>  
        <tr>
            <td align="left" colspan="2" width="25%"><b>Date Of Joining</b></td>
            <td align="left" colspan="2" width="75%"><?php
                    $join = DateTime::createFromFormat('Y-m-d', $basic_info['uacc_ext_join_date']);
                    $join_date = $join->format("d-m-Y");
                    echo $join_date; 
                ?></td>
        </tr>

    <?php  $uacc_ext_add2 = ($basic_info['uacc_ext_add2'] ? $basic_info['uacc_ext_add2'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Present /Current Address</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_add2; ?></td>
        </tr>

    <?php  $uacc_ext_add1 = ($basic_info['uacc_ext_add1'] ? $basic_info['uacc_ext_add1'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Permanent Address</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_add1; ?></td>
        </tr>

    <?php  $uacc_ext_adhaar_card = ($basic_info['uacc_ext_adhaar_card'] ? $basic_info['uacc_ext_adhaar_card'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Aadhar Card Number</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_adhaar_card; ?></td>
        </tr>

    <?php  $uacc_ext_pan_no = ($basic_info['uacc_ext_pan_no'] ? $basic_info['uacc_ext_pan_no'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>PAN card Number</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_pan_no; ?></td>
        </tr>

    <?php  $uacc_ext_election_card = ($basic_info['uacc_ext_election_card'] ? $basic_info['uacc_ext_election_card'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Election Card Number</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_election_card; ?></td>
        </tr>

    <?php  $uacc_ext_driving_licence = ($basic_info['uacc_ext_driving_licence'] ? $basic_info['uacc_ext_driving_licence'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Licence Number</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_driving_licence; ?></td>
        </tr>

        <tr>
            <td align="left" colspan="2" width="25%"><b>Any other ID Number</b></td>
            <td align="left" colspan="2" width="75%"></td>
        </tr>

    <?php  $uacc_ext_father_name = ($basic_info['uacc_ext_father_name'] ? $basic_info['uacc_ext_father_name'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Father Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_father_name; ?></td>
        </tr>

    <?php  $uacc_ext_father_contact_no = ($basic_info['uacc_ext_father_contact_no'] ? $basic_info['uacc_ext_father_contact_no'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Fathers Contact Detail</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_father_contact_no; ?></td>
        </tr>

    <?php  $uacc_ext_mother_name = ($basic_info['uacc_ext_mother_name'] ? $basic_info['uacc_ext_mother_name'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Mother Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_mother_name; ?></td>
        </tr>

    <?php  $uacc_ext_mother_contact_no = ($basic_info['uacc_ext_mother_contact_no'] ? $basic_info['uacc_ext_mother_contact_no'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Mothers Contact Detail</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_mother_contact_no; ?></td>
        </tr>

    <?php  $uacc_ext_spouse_name = ($basic_info['uacc_ext_spouse_name'] ? $basic_info['uacc_ext_spouse_name'] : NULL); ?>    
        <tr>
            <td align="left" colspan="2" width="25%"><b>Spouse Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_spouse_name; ?></td>
        </tr>

     <?php  
        if(!empty($basic_info['uacc_ext_spouse_dob'])){
            $spouse_dob = DateTime::createFromFormat('Y-m-d', $basic_info['uacc_ext_spouse_dob']);
            $sp_dob = $spouse_dob->format("d-m-Y");
        }else{
            $sp_dob = "";
        }
    ?>   
        <tr>
            <td align="left" colspan="2" width="25%"><b>Spouse Date of Birth</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $sp_dob; ?></td>
        </tr>

    <?php  $uacc_ext_bank_name = ($basic_info['uacc_ext_bank_name'] ? $basic_info['uacc_ext_bank_name'] : NULL); ?>            
        <tr>
            <td align="left" colspan="2" width="25%"><b>Bank Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_bank_name; ?>
            </td>
        </tr>

    <?php  $uacc_ext_bank_branch_name = ($basic_info['uacc_ext_bank_branch_name'] ? $basic_info['uacc_ext_bank_branch_name'] : NULL); ?>            
        <tr>
            <td align="left" colspan="2" width="25%"><b>Branch Name</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_bank_branch_name; ?></td>
        </tr>

    <?php  $uacc_ext_bank_username = ($basic_info['uacc_ext_bank_username'] ? $basic_info['uacc_ext_bank_username'] : NULL); ?>            
        <tr>
            <td align="left" colspan="2" width="25%"><b>Name On Bank Document</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_bank_username; ?></td>
        </tr>
    
    <?php  $uacc_ext_bank_acc_no = ($basic_info['uacc_ext_bank_acc_no'] ? $basic_info['uacc_ext_bank_acc_no'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Account Number</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_bank_acc_no; ?></td>
        </tr>

    <?php  $uacc_ext_bank_isfc_code = ($basic_info['uacc_ext_bank_isfc_code'] ? $basic_info['uacc_ext_bank_isfc_code'] : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>IFSC Code</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_bank_isfc_code; ?></td>
        </tr>
        
        <tr>
            <td align="left"  width="100%">
            </td>
        </tr>
        <tr>
            <td align="center"  width="100%">
            <b>Previous Organization</b>
            </td>
        </tr>
      
        <tr>
            <td align="center" colspan="4" width="40%">
                <b>Company Name and Contact Details</b>
            </td>
            <td align="center" colspan="2" width="30%">
                <b>HR Mail ID</b>
            </td>
            <td align="center" colspan="2" width="30%">
                <b>Reporting Manager Name And Mail ID</b>
            </td>
        </tr>
<?php
if(!empty($candidate_work_exp) && isset($candidate_work_exp)){
    foreach ($candidate_work_exp as $key => $value) {
?>        
        <tr>
            <td align="left" colspan="4"><?php echo $value['company']."<br/>".$value['company_contact_details']; ?></td>
            <td align="center" colspan="2"><?php echo $value['hr_email_id']; ?></td>
            <td align="center" colspan="2"><?php echo $value['reporting_manager_name_id']; ?></td>
        </tr>
 <?php       
    }
}else{
?>
        <tr>
            <td align="left" colspan="4"></td>
            <td align="center" colspan="2"></td>
            <td align="center" colspan="2"></td>
        </tr>
        <tr>
            <td align="left" colspan="4"></td>
            <td align="center" colspan="2"></td>
            <td align="center" colspan="2"></td>
        </tr>
        <tr>
            <td align="left" colspan="4"></td>
            <td align="center" colspan="2"></td>
            <td align="center" colspan="2"></td>
        </tr>
        <tr>
            <td align="left" colspan="4"></td>
            <td align="center" colspan="2"></td>
            <td align="center" colspan="2"></td>
        </tr>

<?php
}    
?>       
        
    </tbody>
</table>        
        
 <br/> <br/> <br/>   <br/>  <br/> <br/> <br/> <br/> <br/> <br/>   <br/>  <br/> <br/> <br/> <br/> <br/>

 <select class="" data-placeholder="Choose a Department" name="uacc_ext_dept_id" id="uacc_ext_dept_id" required="required" style="display: none11;">
<?php
if (isset($get_department_designation_list) && !empty($get_department_designation_list) && count($get_department_designation_list) > 0) {
    $uacc_ext_dept_id = set_value('uacc_ext_dept_id');
    $uacc_ext_dept_id = $profile_data['user_accounts']['uacc_ext_dept_id'];
	if (!isset($uacc_ext_dept_id) || empty($uacc_ext_dept_id)) {
		$uacc_ext_dept_id = $basic_info['uacc_ext_dept_id'];
	}
	
	foreach ($get_department_designation_list as $key => $value) {
		if (isset($uacc_ext_dept_id) && intval($uacc_ext_dept_id) == intval($value['dept_id'])) {
            $department_name = $value['dept_name'];
		}
    }
}
?>
</select>

<select class="" data-placeholder="Choose a Designation" name="uacc_ext_designation" id="uacc_ext_designation" required="required" style="display: none11;">
<?php
$get_designation_list = get_designation_list();
if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
	$user_group = set_value('uacc_ext_designation');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = $basic_info['uacc_ext_designation'];
	}
	
	foreach ($get_designation_list as $desg_key => $desg_value) {
		if (isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) {
			$user_post = $desg_value['desg_name'];
		}
	}

}
?>
</select>
 <table border="1" cellpadding="4">
    <tbody>       
        <tr>
            <td colspan="8" align="center">
                <b>For Office Use  </b>
            </td>
        </tr>

        <?php  $department_name_value = ($department_name ? $department_name : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Department</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $department_name_value; ?></td>
        </tr>

        <?php  $user_post_value = ($user_post ? $user_post : NULL); ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Designation</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $user_post_value; ?></td>
        </tr>

    <?php
        if($profile_data['probation_leave']['leaq_probation_leave']){
            $leaq_probation_leave = $profile_data['probation_leave']['leaq_probation_leave'];
        }else{
            $leaq_probation_leave = 0;
        }
    ?>
        <tr>
            <td align="left" colspan="2" width="25%"><b>Probation Leaves</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $leaq_probation_leave; ?></td>
        </tr>

    <?php  $uacc_ext_next_increment = ($basic_info['uacc_ext_next_increment'] ? $basic_info['uacc_ext_next_increment'] : NULL); ?>    
        <tr>
            <td align="left" colspan="2" width="25%"><b>Next Increment</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $uacc_ext_next_increment; ?></td>
        </tr>

    <?php  $type_of_document = ($basic_info['type_of_document'] ? $basic_info['type_of_document'] : NULL); ?>    
        <tr>
            <td align="left" colspan="2" width="25%"><b>Original Document Submitted</b></td>
            <td align="left" colspan="2" width="75%"><?php echo $type_of_document; ?></td>
        </tr>
    </tbody>
</table>
<br/>
<p>I hereby declare that the information furnished above is true and accurate.</p>
<p>Name and Signature: <?php echo $first_name." ".$middle_name." ".$last_name; ?> </p>
<p>Date: <?php echo date("d/m/Y"); ?> </p>

