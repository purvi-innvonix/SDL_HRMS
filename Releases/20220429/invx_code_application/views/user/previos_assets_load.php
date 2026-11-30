<?php

//Assets Permission
$isAssetsView = $isAssetsInsert = $isAssetsEdit = $isAssetsDelete = FALSE;
if(isset($cnt_settings) && !empty($cnt_settings)){
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
    $assetsInsert = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];
    $assetsEdit = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_3'];
    $assetsDelete = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_4'];
    if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
        $isAssetsView = TRUE;
    }
    if ($this->auth->is_privileged($assetsInsert["privilege_key"], $assetsInsert["privilege_require"])) {
        $isAssetsInsert = TRUE;
    }
    if ($this->auth->is_privileged($assetsEdit["privilege_key"], $assetsEdit["privilege_require"])) {
        $isAssetsEdit = TRUE;
    }
    if ($this->auth->is_privileged($assetsDelete["privilege_key"], $assetsDelete["privilege_require"])) {
        $isAssetsDelete = TRUE;
    }
}
?>

<?php
if(($is_edit && $isAssetsView) || !$is_edit){
?>
<table id="assets-listing-tbl" class="table table-striped table-bordered table-responsive" cellspacing="0" width="50%" style="<?= $tableStyle; ?>">
    <thead>
        <tr>
            <th> Asset Name</th>
            <th> Asset Code</th>
            <th>Assign Date</th>
            <th>Withdraw Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if (!empty($asset_data_display) && count($asset_data_display) > 0) {
                foreach ($asset_data_display as $key => $assData) {
                    $id = $assData['id'];
                    $ass_id = $assData['ass_id'];
                    $unique_code = $assData['unique_code'];
                    $assName = $assData['assets_name'];
                    $description = htmlspecialchars_decode($assData['description']);
                    $deletedFlag = $assData['deletedFlage'];
                    if($assData['from_date']){
                        $start_date = strtotime($assData['from_date']);
                        $from_date = date("d M, Y", $start_date); 
                        $end_date = strtotime($assData['to_date']);
                        $to_date = date("d M, Y", $end_date); 
                    }
                    $descriptionDiv = '<div>'. $description .'</div>';

                    $delete_str = "<a href='' data-toggle='modal' data-target='#priv_delete_asset_modal' title='Delete' 
                    data-popup='tooltip' class='list_delete_btn_asset text-danger' data-id='" . $id . "' data-asset-id='" . $ass_id . "'><i class='icon-bin font-lg'></i></a>";
                    if($deletedFlag == 1){
                        echo "<tr assets-tr-".$id.">";
                        echo "<td class='delete-pass-class'>".$assName."</td>";
                        // echo "<td>".$unique_code."</td>";
                        echo "<td class='delete-pass-class'><span data-container='body' data-toggle='popover' data-placement='top' data-content='".$descriptionDiv."'>" . $unique_code . "<span></td>";

                        echo "<td class='delete-pass-class'>".$from_date."</td>";
                        echo "<td class='delete-pass-class'>".$to_date."</td>";
                        echo "</tr>";
                    }else{
                        echo "<tr assets-tr-".$id.">";
                        echo "<td>".$assName."</td>";
                        // echo "<td>".$unique_code."</td>";
                        echo "<td><span data-container='body' data-toggle='popover' data-placement='top' data-content='".$descriptionDiv."'>" . $unique_code . "<span></td>";

                        echo "<td>".$from_date."</td>";
                        echo "<td>".$to_date."</td>";
                        echo "</tr>";
                    }
                } 
            }else {
               echo "<tr>";
               echo "<td colspan='4' align='center'>As of now no any assets withdraw</td>";
               echo "</tr>";
            }  
        ?>
    </tbody>
</table>
<?php } ?>