/**
 * Language Switching Function
 * Handles dynamic language switching for the application
 */

function changeLanguage(langCode) {
	// Store selected language in session via cookie
	document.cookie = "selected_language=" + langCode + "; path=/";
	
	// Reload the page with language parameter
	var currentUrl = new URL(window.location);
	currentUrl.searchParams.set('lang', langCode);
	window.location.href = currentUrl.toString();
}

// Function to get current language
function getCurrentLanguage() {
	// Check if language is in URL
	var urlParams = new URLSearchParams(window.location.search);
	if (urlParams.has('lang')) {
		return urlParams.get('lang');
	}
	
	// Check cookie
	var name = "selected_language=";
	var decodedCookie = decodeURIComponent(document.cookie);
	var cookieArray = decodedCookie.split(';');
	for (var i = 0; i < cookieArray.length; i++) {
		var cookie = cookieArray[i].trim();
		if (cookie.indexOf(name) === 0) {
			return cookie.substring(name.length, cookie.length);
		}
	}
	
	// Default to English
	return 'en';
}

// Initialize language on page load
document.addEventListener('DOMContentLoaded', function() {
	var currentLang = getCurrentLanguage();
	
	// Mark active language in dropdown
	var langDropdown = document.querySelectorAll('.dropdown-menu a');
	langDropdown.forEach(function(link) {
		var href = link.getAttribute('href');
		if (href.includes('lang=' + currentLang)) {
			link.parentElement.style.backgroundColor = '#f0f0f0';
			link.style.fontWeight = 'bold';
		}
	});
});
