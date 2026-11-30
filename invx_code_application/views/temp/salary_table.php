<!DOCTYPE html>
<html>
    <head>
        <title>Bootstrap 101 Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Bootstrap -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="col-md-12" style="margin-top: 50px;">
            <form name="salary_form" id="salary_form" method="post" action="" class="form-horizontal">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">Employee Information</div>
                                            <div class="panel-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_code">Employee Code:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_code" placeholder="Enter Employee Code" name="employee_code">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_name">Employee Name:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_name" placeholder="Enter Employee Name" name="employee_name">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_department">Employee Department:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_department" placeholder="Enter Department" name="employee_department">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_designation">Employee Designation:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_designation" placeholder="Enter Employee Designation" name="employee_designation">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_salary">Employee Salary:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_salary" placeholder="Employee Salary" name="employee_salary">
                                                            </div>
                                                        </div>


                                                    </div>    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank">Name of the Bank:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_bank" placeholder="Name of the Bank" name="employee_bank">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_account_no">Bank Account No:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_bank_account_no" placeholder="Bank Account No" name="employee_bank_account_no">
                                                            </div>
                                                        </div>                                                                                               
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_isfc_code">IFSC code:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_bank_isfc_code" placeholder="IFSC code" name="employee_bank_isfc_code">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_date_of_joining">Date of Joining:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="employee_bank_date_of_joining" placeholder="Date of Joining" name="employee_bank_date_of_joining">
                                                            </div>
                                                        </div>
                                                    </div>    
                                                </div>
                                            </div>
                                        </div>                                
                                    </div>
                                    <div class="col-md-12">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">Generate Month Information</div>
                                            <div class="panel-body">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="employee_salary_generate_month">Salary Generate Month:</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" id="employee_salary_generate_month" placeholder="Employee Generate Month" name="employee_salary_generate_month">
                                                                <option value="0">Employee Generate Month</option>  
                                                                <option value="1">January</option>  
                                                                <option value="2">February</option>  
                                                                <option value="3">March</option>  
                                                                <option value="4">April</option>  
                                                                <option value="5">May</option>  
                                                                <option value="6">June</option>  
                                                                <option value="7">July</option>  
                                                                <option value="8">August</option>  
                                                                <option value="9">September</option>  
                                                                <option value="10">October</option>  
                                                                <option value="11">November</option>  
                                                                <option value="12">December</option>                                                              
                                                            </select>                                                        
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="employee_salary_generate_month_holiday">Holiday:</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="employee_salary_generate_month_holiday" placeholder="Holiday" name="employee_salary_generate_month_holiday">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="gross_performance_allowanc">Performance Allowanc:</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="gross_performance_allowanc" placeholder="Performance Allowanc" value="0" name="gross_performance_allowanc">
                                                                <span class="input-group-addon"><b>Rs</b></span>
                                                            </div>                                                
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="gross_Other">Other:</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="gross_Other" placeholder="Other" value="0" name="gross_Other">
                                                                <span class="input-group-addon"><b>Rs</b></span>
                                                            </div>                                                
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>        
                            </div>    
                            <div class="col-md-4">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Basics Information</div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_basic_salary">Basic Salary:</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_basic_salary" placeholder="Basic Salary" value="48" name="gross_basic_salary">
                                                    <span class="input-group-addon"><b>%</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_conveyance_allowance">Conveyance Allowance:</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_conveyance_allowance" placeholder="Conveyance Allowance" value="800" name="gross_conveyance_allowance">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_medical_reibursement">Medical Reibursement:</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_medical_reibursement" placeholder="Medical Reibursement" value="1250" name="gross_medical_reibursement">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_special_allowance">Special Allowance:</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_special_allowance" placeholder="Special Allowance" value="24" name="gross_special_allowance">
                                                    <span class="input-group-addon"><b>%</b></span>
                                                </div>                                                
                                            </div>
                                        </div>                                      
                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_px_tax">Professional Tax:</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_px_tax" placeholder="Professional Tax" value="200" name="gross_px_tax">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Leave Information</div>
                                    <div class="panel-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Quarter</th>
                                                    <th>Max leave</th>
                                                    <th>M1</th>
                                                    <th>M2</th>
                                                    <th>M3</th>
                                                    <th>Used Leave</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Q1 (April,May,June)</td>
                                                    <td><input type="text" class="form-control"  value="0" name="q1_leave_max"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q1_leave_m1"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q1_leave_m2"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q1_leave_m3"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q1_leave_used"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q2 (July,August,September)</td>
                                                    <td><input type="text" class="form-control"  value="0" name="q2_leave_max"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q2_leave_m1"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q2_leave_m2"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q2_leave_m3"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q2_leave_used"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q3 (October,November,December)</td>
                                                    <td><input type="text" class="form-control"  value="0" name="q3_leave_max"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q3_leave_m1"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q3_leave_m2"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q3_leave_m3"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q3_leave_used"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q4 (January,February,March)</td>
                                                    <td><input type="text" class="form-control"  value="0" name="q4_leave_max"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q4_leave_m1"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q4_leave_m2"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q4_leave_m3"></td>
                                                    <td><input type="text" class="form-control"  value="0" name="q4_leave_used"></td>
                                                </tr> 
                                            </tbody>
                                        </table>
                                    </div>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <input type="submit" class="btn btn-primary" name="" id="" value="Submit" > 
                    </div>   
                </div>
        </div>
    </form>
</div>       

<!-- jQuery -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>