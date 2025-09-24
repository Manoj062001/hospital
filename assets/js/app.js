// Placeholder JS for filter actions and counters
(function () {
	'use strict';

	// Simple demo to set counts based on card badges
	function updateCounts() {
		var active = 0, discharged = 0, deceased = 0;
		document.querySelectorAll('#patients-grid .badge').forEach(function (el) {
			var status = el.textContent.trim().toLowerCase();
			if (status === 'discharged') discharged++;
			else if (status === 'deceased') deceased++;
			else active++;
		});
		document.getElementById('count-active').textContent = active;
		document.getElementById('count-discharged').textContent = discharged;
		document.getElementById('count-deceased').textContent = deceased;
	}

	function applyFilters() {
		var status = (document.getElementById('status').value || '').toLowerCase();
		document.querySelectorAll('#patients-grid .col-12').forEach(function (col) {
			var badge = col.querySelector('.badge');
			var s = badge ? badge.textContent.trim().toLowerCase() : '';
			var match = !status || s === status;
			col.style.display = match ? '' : 'none';
		});
		updateCounts();
	}

	document.addEventListener('DOMContentLoaded', function () {
		updateCounts();
		document.getElementById('apply-filters').addEventListener('click', applyFilters);
	});
})();


