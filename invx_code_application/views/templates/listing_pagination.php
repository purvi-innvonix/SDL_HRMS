<?php
$pages = (int) ceil($total / $limit);
$current = (int) floor($offset / $limit) + 1;
$from = $total ? $offset + 1 : 0;
$to = min($offset + $limit, $total);

$link = function ($page) use ($params, $limit) {
	$params['offset'] = ($page - 1) * $limit;
	return '?' . htmlspecialchars(http_build_query($params), ENT_QUOTES);
};

// Same page window as DataTables "simple_numbers".
if ($pages <= 7) {
	$numbers = $pages ? range(1, $pages) : array();
} elseif ($current <= 4) {
	$numbers = array(1, 2, 3, 4, 5, '…', $pages);
} elseif ($current >= $pages - 3) {
	$numbers = array_merge(array(1, '…'), range($pages - 4, $pages));
} else {
	$numbers = array(1, '…', $current - 1, $current, $current + 1, '…', $pages);
}
?>
<div class="dataTables_wrapper listing-pager clearfix">
    <div class="datatable-footer">
        <div class="dataTables_info">Showing <?php echo number_format($from); ?> to <?php echo number_format($to); ?> of <?php echo number_format($total); ?> entries</div>
        <div class="dataTables_paginate paging_simple_numbers">
            <?php if ($current > 1) { ?>
                <a class="paginate_button previous" href="<?php echo $link($current - 1); ?>">&larr;</a>
            <?php } else { ?>
                <a class="paginate_button previous disabled">&larr;</a>
            <?php } ?>
            <span>
                <?php foreach ($numbers as $number) {
                    if ($number === '…') { ?>
                        <span class="ellipsis">&hellip;</span>
                    <?php } else { ?>
                        <a class="paginate_button<?php echo $number === $current ? ' current' : ''; ?>" href="<?php echo $link($number); ?>"><?php echo $number; ?></a>
                    <?php }
                } ?>
            </span>
            <?php if ($current < $pages) { ?>
                <a class="paginate_button next" href="<?php echo $link($current + 1); ?>">&rarr;</a>
            <?php } else { ?>
                <a class="paginate_button next disabled">&rarr;</a>
            <?php } ?>
        </div>
    </div>
</div>
