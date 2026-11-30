<?php
?>

<style>
.img-logo{
	width: 16px !important;
    height: 18px !important;
}
</style>

<table border="1" cellpadding="10" width="100%">
    <?php 
    $i = 0;

    foreach ($finalAmountArr as $key => $value) {
        $storeAssetsCode = $value;
        $newString = str_replace('/', ' / ', $storeAssetsCode);
        if($i % 2 == 0){
            if($i != 0) { ?>
            </tr>
            <?php } ?>
            <tr v-align="center">
        <?php  } ?>
            <td align="center" style="vertical-align: middle; display:flex; align-items: center; font-size: 14px; font-family: system-ui; font-weight: 500;"> 
            <?= $newString; ?>
            </td>
    <?php  $i++;
    } 
    if($i != 0) { ?>
        </tr>
    <?php } ?>
</table>