<?php
$is_admin_user = $this->auth->is_admin();
$pms_app_domain = getenv('PMS_APP_DOMAIN');
?>
<?php if (!$is_admin_user) { ?>
<script type="text/javascript">
(function ($) {
	if (typeof is_admin !== 'undefined' && is_admin) {
		return;
	}

	var PMS_APP_DOMAIN = "<?= htmlspecialchars($pms_app_domain ?: '', ENT_QUOTES); ?>";
	var dayTotals = null;
	var activeDialog = null; // 'ack' | 'fill' | null
	// Persist Cancel across module navigations; clear on hard refresh (like PMS SPA).
	var FILL_REMINDER_DISMISS_KEY = 'timesheet_fill_reminder_dismissed';

	function getCookie(name) {
		var value = '; ' + document.cookie;
		var parts = value.split('; ' + name + '=');
		if (parts.length === 2) return parts.pop().split(';').shift();
		return null;
	}

	function getNavigationType() {
		try {
			var entries = (typeof performance !== 'undefined' && performance.getEntriesByType)
				? performance.getEntriesByType('navigation')
				: null;
			if (entries && entries.length && entries[0].type) {
				return entries[0].type; // 'navigate' | 'reload' | 'back_forward' | 'prerender'
			}
			if (typeof performance !== 'undefined' && performance.navigation) {
				return performance.navigation.type === 1 ? 'reload' : 'navigate';
			}
		} catch (e) {}
		return 'navigate';
	}

	// Hard refresh / F5 → show reminder again. Module link clicks keep Cancel.
	if (getNavigationType() === 'reload') {
		try { sessionStorage.removeItem(FILL_REMINDER_DISMISS_KEY); } catch (e) {}
	}

	function isFillReminderDismissed() {
		try {
			return sessionStorage.getItem(FILL_REMINDER_DISMISS_KEY) === '1';
		} catch (e) {
			return false;
		}
	}

	function setFillReminderDismissed() {
		try {
			sessionStorage.setItem(FILL_REMINDER_DISMISS_KEY, '1');
		} catch (e) {}
	}

	function clearFillReminderDismissed() {
		try {
			sessionStorage.removeItem(FILL_REMINDER_DISMISS_KEY);
		} catch (e) {}
	}

	// Allow In/Out Time module even when acknowledge dialog is required.
	function isAllowedModulePath() {
		var path = (window.location.pathname || '').toLowerCase();
		return path.indexOf('/in_out_time') !== -1;
	}

	function isPastAcknowledgeDate(acknowledgeUntilDate) {
		if (!acknowledgeUntilDate) return false;
		var today = new Date();
		today.setHours(0, 0, 0, 0);
		var until = new Date(acknowledgeUntilDate + 'T00:00:00');
		return today > until;
	}

	/** Max selectable acknowledge date = 3rd of next month (inclusive). */
	function getAcknowledgeMaxDate() {
		var today = new Date();
		today.setHours(0, 0, 0, 0);
		return new Date(today.getFullYear(), today.getMonth() + 1, 3);
	}

	function formatYmd(dateObj) {
		var y = dateObj.getFullYear();
		var m = String(dateObj.getMonth() + 1).padStart(2, '0');
		var d = String(dateObj.getDate()).padStart(2, '0');
		return y + '-' + m + '-' + d;
	}

	function openPmsTimelogs() {
		var url = PMS_APP_DOMAIN || '';
		var token = getCookie('jwt_access_token');
		if (token) {
			url += encodeURIComponent(token) + '?is_timelogs=1';
		}
		if (url) {
			window.open(url, '_blank');
		}
	}

	function closeSwalIfOpen() {
		if (typeof swal === 'function' && typeof swal.close === 'function') {
			try { swal.close(); } catch (e) {}
		}
		activeDialog = null;
	}

	function injectAcknowledgeDateField() {
		var $alert = $('.sweet-alert:visible');
		if (!$alert.length) {
			$alert = $('.sweet-alert').last();
		}
		if (!$alert.length) {
			return;
		}

		// Hide SweetAlert's built-in input (would appear with .show-input)
		$alert.removeClass('show-input');
		$alert.find('fieldset input').hide();
		$alert.find('fieldset').hide();

		var ackMaxDate = getAcknowledgeMaxDate();
		var ackMaxYmd = formatYmd(ackMaxDate);
		var todayYmd = formatYmd(new Date());

		if ($('#swal_acknowledge_until_date').length) {
			$('#swal_acknowledge_until_date').css({
				display: 'block',
				visibility: 'visible'
			});
			$('#swal_ack_max_hint').text('You can select a date up to ' + formatAcknowledgeDate(ackMaxYmd) + '.');
			bindAcknowledgeDatePicker(todayYmd, ackMaxDate);
			return;
		}

		var $field = $(
			'<div id="swal_ack_date_wrap" style="text-align:left;margin:12px 0 4px;padding:0 10px;width:100%;box-sizing:border-box;">' +
				'<label for="swal_acknowledge_until_date" style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">' +
					'When do you plan to complete your timesheet? <span style="color:#d33;">*</span>' +
				'</label>' +
				'<input type="text" id="swal_acknowledge_until_date" class="form-control" ' +
					'placeholder="Select date" readonly ' +
					'style="display:block !important;visibility:visible !important;width:100%;height:36px;padding:6px 10px;margin-top:6px;border:1px solid #ddd;border-radius:3px;background:#fff;">' +
				'<small id="swal_ack_max_hint" style="display:block;margin-top:4px;color:#666;font-size:12px;">' +
					'You can select a date up to ' + formatAcknowledgeDate(ackMaxYmd) + '.' +
				'</small>' +
				'<span id="swal_acknowledge_until_date_error" style="display:none;color:#d33;font-size:12px;"></span>' +
			'</div>'
		);

		var $buttons = $alert.find('.sa-button-container');
		if ($buttons.length) {
			$buttons.before($field);
		} else {
			$alert.find('p').after($field);
		}

		bindAcknowledgeDatePicker(todayYmd, ackMaxDate);
	}

	function bindAcknowledgeDatePicker(todayYmd, ackMaxDate) {
		var $input = $('#swal_acknowledge_until_date');
		if (!$input.length) {
			return;
		}

		// Prefer bootstrap-datepicker (loaded globally); fall back to datetimepicker.
		if (typeof $input.datepicker === 'function') {
			try {
				if ($input.data('datepicker')) {
					$input.datepicker('remove');
				}
			} catch (e) {}

			$input.datepicker({
				format: 'yyyy-mm-dd',
				autoclose: true,
				todayHighlight: true,
				startDate: todayYmd,
				endDate: formatYmd(ackMaxDate),
				container: 'body',
				orientation: 'bottom auto'
			}).off('changeDate.ackLock').on('changeDate.ackLock', function () {
				$('#swal_acknowledge_until_date_error').hide();
			});
			return;
		}

		if (typeof $input.datetimepicker === 'function') {
			try {
				if ($input.data('DateTimePicker')) {
					$input.data('DateTimePicker').destroy();
				}
			} catch (e) {}

			$input.datetimepicker({
				format: 'YYYY-MM-DD',
				minDate: moment(todayYmd, 'YYYY-MM-DD').startOf('day'),
				maxDate: moment(ackMaxDate).endOf('day'),
				useCurrent: false,
				ignoreReadonly: true
			}).off('dp.change.ackLock').on('dp.change.ackLock', function () {
				$('#swal_acknowledge_until_date_error').hide();
			});
		}
	}

	function showAcknowledgeDialog(lockMessage) {
		activeDialog = 'ack';
		swal({
			title: "<span style='font-size:17px;font-weight:600;'>Timesheet Needs Your Attention</span>",
			text: "<span style='font-size:15px;line-height:1.5;'>" + $('<div/>').text(lockMessage).html() + "</span>",
			html: true,
			type: "warning",
			showCancelButton: false,
			confirmButtonColor: "#28a745",
			confirmButtonText: "Save & Continue",
			closeOnConfirm: false,
			allowOutsideClick: false
		}, function () {
			var acknowledgeDate = $.trim($('#swal_acknowledge_until_date').val());
			if (!acknowledgeDate) {
				$('#swal_acknowledge_until_date_error').text('Please select a date').show();
				return;
			}

			var selected = new Date(acknowledgeDate + 'T00:00:00');
			var today = new Date();
			today.setHours(0, 0, 0, 0);
			var maxDate = getAcknowledgeMaxDate();

			if (selected < today) {
				$('#swal_acknowledge_until_date_error').text('Date cannot be in the past').show();
				return;
			}
			if (selected > maxDate) {
				$('#swal_acknowledge_until_date_error')
					.text('Date cannot be after ' + formatAcknowledgeDate(formatYmd(maxDate)))
					.show();
				return;
			}

			$('#swal_acknowledge_until_date_error').hide();

			$.ajax({
				url: base_url + 'Dashboard/acknowledge_timesheet_lock',
				type: 'POST',
				dataType: 'json',
				data: { acknowledge_until_date: acknowledgeDate },
				success: function (res) {
					if (res && res.success) {
						closeSwalIfOpen();
						dayTotals = $.extend({}, dayTotals || {}, {
							is_timesheet_locked: 0,
							acknowledge_until_date: acknowledgeDate,
							lock_message: null
						});
						display_toast(null, res.message || 'Acknowledged', toast_option_success);
					} else {
						$('#swal_acknowledge_until_date_error')
							.text((res && res.message) || 'Failed to acknowledge')
							.show();
						display_toast(null, (res && res.message) || 'Failed to acknowledge', toast_option_error);
					}
				},
				error: function () {
					$('#swal_acknowledge_until_date_error').text('Failed to acknowledge').show();
					display_toast(null, 'Failed to acknowledge', toast_option_error);
				}
			});
		});

		// SweetAlert puts text inside <p>, which strips <input>. Inject field after render.
		setTimeout(injectAcknowledgeDateField, 50);
		setTimeout(injectAcknowledgeDateField, 250);
	}

	function formatAcknowledgeDate(dateStr) {
		if (!dateStr) return '';
		var d = new Date(dateStr + 'T00:00:00');
		if (isNaN(d.getTime())) return dateStr;
		var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
		var day = ('0' + d.getDate()).slice(-2);
		return day + ' ' + months[d.getMonth()] + ', ' + d.getFullYear();
	}

	function showFillReminderDialog(acknowledgeUntilDate) {
		activeDialog = 'fill';
		var deadlineHtml = '';
		if (acknowledgeUntilDate) {
			var formattedAcknowledgeUntilDate = formatAcknowledgeDate(acknowledgeUntilDate);
			deadlineHtml = " Your deadline to complete the timesheet was <strong>" +
				$('<div/>').text(formattedAcknowledgeUntilDate).html() +
				"</strong>.";
		}

		swal({
			title: "<span style='font-size:17px;font-weight:600;'>Fill Timesheet</span>",
			text:
				"<span style='font-size:15px;line-height:1.5;'>" +
					"Please fill the timesheet." +
					deadlineHtml +
					"<br><br>You can continue using other modules, or open <strong>Time Logs</strong> now." +
				"</span>",
			html: true,
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#28a745",
			confirmButtonText: "Go to Time Logs",
			cancelButtonText: "Cancel",
			closeOnConfirm: true,
			closeOnCancel: true,
			allowOutsideClick: true
		}, function (isConfirm) {
			setFillReminderDismissed();
			activeDialog = null;
			if (isConfirm) {
				openPmsTimelogs();
			}
			// Cancel (or after confirm): close popup and allow all modules.
		});
	}

	function applyLockUi(data) {
		dayTotals = data || null;
		var locked = Number(data && data.is_timesheet_locked) === 1;
		var pastDeadline = isPastAcknowledgeDate(data && data.acknowledge_until_date);
		var lockMessage = (data && (data.lock_message || data.deviation_message)) ||
			'Your timesheet is locked. Please choose a date by when you will fill your timesheet to continue.';

		if (!locked) {
			clearFillReminderDismissed();
			closeSwalIfOpen();
			return;
		}

		// Past acknowledge deadline: reminder only — do not block modules.
		if (pastDeadline) {
			if (isFillReminderDismissed()) {
				if (activeDialog === 'fill') {
					closeSwalIfOpen();
				}
				return;
			}
			if (activeDialog !== 'fill') {
				showFillReminderDialog(data.acknowledge_until_date);
			}
			return;
		}

		// Acknowledge dialog still blocks other modules (except In/Out Time).
		if (isAllowedModulePath()) {
			closeSwalIfOpen();
			return;
		}

		clearFillReminderDismissed();
		if (activeDialog !== 'ack') {
			showAcknowledgeDialog(lockMessage);
		}
	}

	function checkTimesheetLockStatus() {
		$.ajax({
			url: base_url + 'Dashboard/get_day_wise_totals',
			type: 'GET',
			dataType: 'json',
			success: function (res) {
				if (res && res.success) {
					applyLockUi(res.data);
				}
			}
		});
	}

	$(function () {
		checkTimesheetLockStatus();

		// When user returns from PMS, re-check so popup can close if unlocked.
		$(window).on('focus', function () {
			checkTimesheetLockStatus();
		});
		document.addEventListener('visibilitychange', function () {
			if (!document.hidden) {
				checkTimesheetLockStatus();
			}
		});
	});
})(jQuery);
</script>
<?php } ?>
