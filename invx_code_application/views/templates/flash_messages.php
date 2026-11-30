<?php
$msg_str = get_msg();
if (isset($msg_str) && !empty($msg_str) && strlen($msg_str) > 0) {
	echo $msg_str;
}
?>
<script type="text/javascript">
/* $(document).ready(function () {
 	console.log('in');
	var str = <?php echo $msg_str; ?>;
	new PNotify({
        text: str,
        width: "100%",
        cornerclass: "no-border-radius",
        addclass: "stack-custom-top bg-success",
        stack: {"dir1": "down", "dir2": "right", "push": "top", "spacing1": 1}
    });
});*/

</script>
<div id="ajax_response">

</div>