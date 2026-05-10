(function () {
	const selectors = [".header-padding", ".custom-logo"];

	const elements = selectors.flatMap((sel) =>
		Array.from(document.querySelectorAll(sel)),
	);

	if (!elements.length) return;

	function update() {
		const scrolled = window.scrollY > 0;
		elements.forEach((el) => el.classList.toggle("is-scrolled", scrolled));
	}

	window.addEventListener("scroll", update, { passive: true });
	update();
})();
