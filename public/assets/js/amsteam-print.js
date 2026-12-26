(function () {
	"use strict";

	document.addEventListener("DOMContentLoaded", function () {
		var printButtons = document.querySelectorAll(".amsteam-print-btn");

		printButtons.forEach(function (button) {
			button.addEventListener("click", function (event) {
				event.preventDefault();
				window.print();
			});
		});
	});
})();
