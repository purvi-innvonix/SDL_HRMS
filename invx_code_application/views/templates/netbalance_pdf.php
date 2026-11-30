<table border="1" cellpadding="4">
    <tbody>
        <!-- <tr>
            <td style="border-right-color:#fff;">
                <img src="<?php //echo FCPATH . 'assets/images/logo.jpg'; ?>" alt="" />
            </td>

            <td style="border-left-color:#fff;"><b style="font-size:10pt;" >Innvonix Technologies LLP,</b><br/>
                210 Atlantis Enclave,Opp Maruti Row House,Subhash Chowk,<br/>
                Memnagar, Ahmedabad-380052<br/>
                <b>Website:</b> www.innvonix.com | <b>E-mail:</b> info@innvonix.com
            </td>
        </tr> -->
        <tr>
            <td align="center" colspan="4" style="font-size:12pt;">
                Innvonix salary net payable <?php echo $salm_month_year_title; ?>
            </td>
        </tr>
        <tr>
            <td align="left"><b>Employee Name as per Bank</b></td>
            <td align="left"><b>Bank Name</b></td>
            <td align="left"><b>Account No.</b></td>
            <td align="left"><b>Net Payable</b></td>
        </tr>
        <?php $total_net_balance = 0;?>
        <?php foreach ($get_user_active_list as $value) {
	?>
        <tr>
            <td align="left"><?php echo ucwords($value['uacc_ext_bank_username']);?></td>
                <?php /* echo ucwords($value['salm_employee_name']); */ ?>
            <td align="left"><?php echo $value['uacc_ext_bank_name']; ?></td>
             <td align="left"><?php echo $value['uacc_ext_bank_acc_no']; ?></td>
            <td align="left"><?php echo '<span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span>' . money_format('%!i', $value['salm_net_amount']);
	$total_net_balance += $value['salm_net_amount'];
	foreach ($get_user_release_list as $key1 => $value1) {
		if ($value['uacc_id'] == $value1['uacc_id']) {
			echo ' + <span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span>' . money_format('%!i', $value1['salm_net_amount']);
			$total_net_balance += $value1['salm_net_amount'];
		}
	}
	?>
            </td>
        </tr>
<?php
}
?>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td align="left">
            <?php echo ' <span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span>' . money_format('%!i', $total_net_balance); ?>

            </td>
        </tr>
    </tbody>
</table>

