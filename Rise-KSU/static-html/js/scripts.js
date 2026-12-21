/* Kennesaw State University - Discover: site scripts */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		// Keep the footer copyright year current
		document.querySelectorAll('[data-year]').forEach(function (el) {
			el.textContent = new Date().getFullYear();
		});
	});
})();
