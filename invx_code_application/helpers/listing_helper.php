<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Server-side pagination shared by the Time Track and Payroll listings. */

if (!defined('LISTING_PAGE_SIZE')) {
	define('LISTING_PAGE_SIZE', 20);
}

/**
 * Turn a requested offset into a valid page start. An offset past the end
 * (e.g. after narrowing a filter) falls back to the last page.
 */
function listing_offset($requested, $total, $limit = LISTING_PAGE_SIZE) {
	$offset = max(0, (int) $requested);
	if ($offset >= $total) {
		$offset = $total > 0 ? (int) (floor(($total - 1) / $limit) * $limit) : 0;
	}
	return $offset - ($offset % $limit);
}

/**
 * Pagination footer with the same markup as the DataTables footer used on the
 * Employee Listing. Existing query parameters (filters) are kept in the links.
 */
function listing_pagination($total, $offset, $params = array(), $limit = LISTING_PAGE_SIZE) {
	$CI = &get_instance();
	return $CI->load->view('templates/listing_pagination', array(
		'total' => (int) $total,
		'offset' => (int) $offset,
		'limit' => (int) $limit,
		'params' => array_merge((array) $CI->input->get(), $params),
	), TRUE);
}
