<table border="1" cellpadding="2">
    <tbody>
        <tr>
            <td align="center" colspan="12" style="font-size:12pt;">
            COMPANY NAME : INNVONIX TECHNOLOGIES LLP (<?php echo $salm_month_year_title; ?>)
            </td>
        </tr>
        <tr>
            <td align="center">
                <b>UAN</b>
            </td>
            <td align="center">
                <b>MEMBER NAME</b>
            </td>
            <td align="center">
                <b>GROSS WAGES</b>
            </td>
            <td align="center">
                <b>EPF WAGES</b>
            </td>
            <td align="center">
                <b>EPS WAGES</b>
            </td>
            <td align="center">
                <b>EDLI WAGES</b>
            </td>
            <td align="center">
                <b>EPF CONTRI REMMITED</b>
            </td>
            <td align="center">
                <b>EPS_CONTRI REMMITED</b>
            </td>
            <td align="center">
                <b>EPF_EPS_DIFF_REMMITED</b>
            </td>
            <td align="center">
                <b>NCP DAYS</b>
            </td>
            <td align="center">
                <b>REFUND OF ADVANCES</b>
            </td>
            <td align="center">
                <b>DOL</b>
            </td>
        </tr>
        <?php foreach ($get_user_active_list as $value) {
	?>
        <tr>
            <td align="center">
                <?php echo $value['salm_uan_no']; ?>
            </td>
            <td align="center">
                <?php echo $value['salm_employee_name']; ?>
            </td>
            <td align="center">
                <?php echo $value['salm_net_amount']; ?>
            </td>
            <td align="right">
                <?php echo $value['uacc_ext_salary']; ?>
            </td>
            <td align="right">
                1,23456
            </td>
            <td align="right">
                123,456
            </td>
            <td align="center">
                456987
            </td>
            <td align="center">
                123456
            </td>
            <td align="center">
                123456
            </td>
            <td align="center">
                456987
            </td>
            <td align="center">
                123456
            </td>
            <td align="center">
                123456
            </td>
        </tr>
<?php
}
?>
    </tbody>
</table>

