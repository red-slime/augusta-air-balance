/**
 * BrowserSync configuration.
 * Update `proxy` to match your Local site URL if different.
 */
module.exports = {
	proxy: 'http://augusta-air-balance-company-llc.local',
	files: [
		'style.css',
		'theme.json',
		'templates/**/*.html',
		'parts/**/*.html',
		'patterns/**/*.php',
		'**/*.php',
	],
	injectChanges: true,
	open: false,
	notify: false,
	ui: false,
};
