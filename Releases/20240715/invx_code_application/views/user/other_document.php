<div class="page-header-default">
	<div class="breadcrumb-line pass-breadcrumb all-folder-breadcrum other-doc-main-div">
	</div>
</div>  
<?php
$userUrl = base_url()."user/";
if(!empty($getOtherDocList)){
	echo '<div class="row other-doc-contain-row">';
	foreach ($getOtherDocList as $key => $docValue) {
		$docId = $docValue['id']; 
		$name = $docValue['name'];
		$docType = $docValue['type'];
		$docSlug = $docValue['slug'];
		$docPath = $docValue['path'];
		if($docType == 1){
			$fileIcon = "icon-file-text2 theme-color oth-doc-icon";
			$url = $userUrl."aws_file/".$docId;
			$aLink = "<a title='".$name."' class='file-cls elipsis-text' href='".$url."' data-path='' class='file-cls'><i class='".$fileIcon."'></i><br/>".$name."</a>";
		}else{
			$fileIcon = "icon-folder6 theme-color oth-doc-icon";
			$folderPath = $docPath.$docSlug;
			$folderPath = rtrim($folderPath, '/') . '/';
			$aLink = "<a title='".$name."' data-path='".$folderPath."' class='doc-folder-cls elipsis-text'><i class='".$fileIcon."'></i><br/>".$name."</a>";
		}
?>
	
		<div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
	        <div class="offer-heading text-bold text-nowrap text-center">
	            <h7><u></u></h7>
	        </div>
	        <div class="content-overlay-icon">
	            <img class="letter-image" >
	            <div class="overlay-block-content">
	                <?= $aLink; ?>
	            </div>
	        </div>
	    </div>
<?php		
	}
	echo "</div>";
}else{
	echo '<div class="row other-doc-contain-row">';
	echo "<center>No any other document found</center>";
	echo "</div>";
}
?>