<?php // Provided by Armindeck: https://github.com/armindeck/tiny

use inc\Translate, inc\Config, inc\Core;

session_start([
  "cookie_secure" => true, // Solo HTTPS
  "cookie_httponly" => true, // No accesible desde JS
  "cookie_samesite" => "lax", // Protección CSRF
  "use_strict_mode" => true // Evita session fixation
]);

require_once __DIR__.'/inc/function.php';
require_once __DIR__.'/inc/model.php';
require_once __DIR__.'/inc/lib/Markdown.php';
require_once __DIR__.'/inc/lib/MarkdownExtra.php';

$slug = secureString($_GET['slug'] ?? 'home');
$base_url = route();
$core = (new Core())->getAll();
$config = (new Config())->getAll();
$supported_languages = ["en", "es", "ja"];
$default_lang = secureString($config['page_lang'] ?? 'en');
if (!in_array($default_lang, $supported_languages, true)) {
  $default_lang = 'en';
}
$lang_value = $_GET['lang'] ?? $_COOKIE['tiny_lang'] ?? $default_lang;
$lang = is_string($lang_value) ? secureString($lang_value) : $default_lang;
if (!in_array($lang, $supported_languages, true)) {
  $lang = $default_lang;
}

date_default_timezone_set($config["page_timezone"] ?? "America/Bogota");
error_reporting($config["page_debug"] ?? false);

$translate = new Translate($lang);
$lang_data = $translate->getAll();
$posts = readJson("posts");
$users = readJson("users");
$home_page = [];
foreach ($posts as $candidate_page) {
  if (
    is_array($candidate_page)
    && ($candidate_page["type"] ?? "") === "page"
    && trim((string) ($candidate_page["slug"] ?? ""), "/") === "home"
  ) {
    $home_page = $candidate_page;
    break;
  }
}

$style = str_replace("{{ base_url }}", $base_url, file_get_contents(dirIni("/assets/css/tiny" . ($slug == "admin" ? "-admin" : "") . ".css")) ?? '');
$supported_themes = ["light", "dark", "obsidian", "matrix", "cyberpunk", "pink", "fuchsia"];
$theme_value = $_GET['theme'] ?? 'obsidian';
$theme = is_string($theme_value) && in_array($theme_value, $supported_themes, true)
  ? $theme_value
  : 'obsidian';
$theme_index = (int) array_search($theme, $supported_themes, true);
$theme_alternative = $supported_themes[($theme_index + 1) % count($supported_themes)];
$theme_icons = [
  "light" => "🌕",
  "dark" => "🌑",
  "obsidian" => "⚫",
  "matrix" => "🟢",
  "cyberpunk" => "⚡",
  "pink" => "🌸",
  "fuchsia" => "💗",
];
$theme_icon = $theme_icons[$theme_alternative];

$data = array_merge($core, $config, $lang_data, [
  "post" => in_array($slug, ["home", "", "index"]) ? $home_page : [],
  "posts" => $posts,
  "slug" => $slug,
  "base_url" =>  $base_url,
  "style" => $style,
  "theme" => $theme,
  "lang" => $lang,
  "translate" => $translate,
  "theme_alternative" => $theme_alternative,
  "theme_icon" => $theme_icon,
  "lang_data" => $lang_data,
  "is_auth" => true, //auth()
  "is_admin" => true, //isAdmin()
]);

require_once __DIR__.'/inc/web.php';