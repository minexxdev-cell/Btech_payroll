<?php
// Language Configuration
// Note: session_start() is already called in config.php, so we don't call it here

// Default language is English
$default_language = 'en';
$available_languages = array(
	'en' => array('name' => 'English', 'flag' => '🇬🇧'),
	'fr' => array('name' => 'Français', 'flag' => '🇫🇷'),
	'ky' => array('name' => 'Kinyarwanda', 'flag' => '🇷🇼')
);

// Initialize session language variable if not set
if (!isset($_SESSION)) {
	$_SESSION = array();
}

// Get current language from request or session
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $available_languages)) {
	$_SESSION['language'] = $_GET['lang'];
} elseif (!isset($_SESSION['language'])) {
	$_SESSION['language'] = $default_language;
}

$current_language = $_SESSION['language'];

// Make variables global for use in templates
$GLOBALS['available_languages'] = $available_languages;
$GLOBALS['current_language'] = $current_language;
$GLOBALS['default_language'] = $default_language;

// Load language file
$lang_file = dirname(__FILE__) . '/languages/' . $current_language . '.php';
if (file_exists($lang_file)) {
	include $lang_file;
} else {
	// Fallback to English
	include dirname(__FILE__) . '/languages/en.php';
}

// Ensure $lang array is available globally
if (!isset($GLOBALS['lang'])) {
	$GLOBALS['lang'] = isset($lang) ? $lang : array();
}

// Helper function to get translation
function __($key) {
	$lang = isset($GLOBALS['lang']) ? $GLOBALS['lang'] : array();
	return isset($lang[$key]) ? $lang[$key] : $key;
}
?>

