<!-- Tiny core v<?= ($core_version ?? "0.1.0") . "-" . ($core_state ?? "dev") ?> (Copyright © 2026 Armin Deck – Licencia de Uso No Transferible) – https://github.com/armindeck/tiny -->
<!DOCTYPE html>
<html lang="<?= $lang ?? 'en' ?>">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= secureString($translate->t('dashboard') . ' — ' . ($page_name ?? 'Tiny')) ?></title>
	<link rel="preload" href="<?= $base_url ?? "./" ?>assets/img/favicon.png" as="image">
	<link rel="icon" type="image/png" href="<?= $base_url ?? "./" ?>assets/img/favicon.png" sizes="128x128">
	<meta name="description" content="<?= $translate->t("dashboard") ?>" />
	<meta property="og:title" content="<?= $translate->t("dashboard") ?>" />
	<meta property="og:description" content="<?= $translate->t("dashboard") ?>" />
	<meta property="og:url" content="<?= $url ?? "" ?>">
	<link rel="canonical" href="<?= $url ?? "" ?>">
	<meta property="og:image" content="<?= ($base_url ?? "./") . "assets/img/thumbnail.png" ?>" />
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="<?= $page_name ?? "" ?>" />
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?= $translate->t("dashboard") ?>">
	<meta name="twitter:description" content="<?= $translate->t("dashboard") ?>">
	<meta name="twitter:image" content="<?= ($base_url ?? "./") . "assets/img/thumbnail.png" ?>">
	<meta name="keywords" content="<?= "dashboard, admin, " . ($page_name ?? "") . ", " . ($page_link ?? "") ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;700&family=Orbitron:wght@400;500;700&family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
  <style type="text/css">
    <?= $style ?? '' ?>
  </style>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Italic.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-MediumItalic.woff2" as="font" type="font/woff2" crossorigin>
  <script src="<?= $base_url ?? './' ?>assets/js/app.js" defer></script>
</head>

<body data-theme="<?= $theme ?? 'obsidian' ?>">
  <input type="checkbox" class="check-container-nav" id="check-container-nav" hidden>
  <header class="header">
    <div class="">
      <a class="a-label-check-container-nav">
        <label for="check-container-nav" class="label-check-container-nav"></label>
      </a>
      <a data-theme-toggle href="?theme=<?= $theme_alternative ?? 'dark' ?>" title="<?= $translate->t('switch_theme') ?>"><?= $theme_icon ?? '🌑🌕' ?></a>
    </div>
    <div class="">
      <a href="<?= $base_url ?? './' ?>">⚡ <?= $page_name ?? 'Tiny' ?></a>
    </div>
    <nav>
      <a href="<?= $base_url ?? './' ?>">🏡 <?= $translate->t('home') ?></a>
      <a href="<?= $base_url ?? './' ?>blog">📚 <?= $translate->t('blog') ?></a>
    </nav>
  </header>
  <main class="container">
    <nav class="container-nav">
      <div class="container-nav--content">
        <strong>📊 <?= $translate->t('dashboard') ?></strong>
        <ul>
          <li><a href="?sc=post&type=new">➕ <?= $translate->t('post') ?></a></li>
          <li><a href="?sc=page&type=new">➕ <?= $translate->t('page') ?></a></li>
          <li><a href="?sc=post&type=show-all">📚 <?= $translate->t('posts') ?></a></li>
          <li><a href="?sc=page&type=show-all">📚 <?= $translate->t('pages') ?></a></li>
          <li><a href="?sc=comments">💬 <?= $translate->t('comments') ?></a></li>
          <li><a href="?sc=users">👥 <?= $translate->t('users') ?></a></li>
          <li><a href="?sc=upload">☁️ <?= $translate->t('upload') ?></a></li>
          <li><a href="?sc=ads">📰 <?= $translate->t('ads') ?></a></li>
          <li><a href="?sc=settings">🛠 <?= $translate->t('settings') ?></a></li>
          <li><a href="?sc=template">📑 <?= $translate->t('template') ?></a></li>
          <li><a href="?sc=explorer">📁 <?= $translate->t('explorer') ?></a></li>
          <li><a href="?sc=about">🚜 <?= $translate->t('about') ?></a></li>
        </ul>

        <strong>🌐 <?= $translate->t('languages') ?></strong>
        <ul>
          <li><a data-language-option="en" href="?lang=en">🗣️ <?= $translate->t('english') ?></a></li>
          <li><a data-language-option="es" href="?lang=es">🗣️ <?= $translate->t('spanish') ?></a></li>
          <li><a data-language-option="ja" href="?lang=ja">🗣️ <?= $translate->t('japanese') ?></a></li>
        </ul>
        <strong>🎨 <?= $translate->t('themes') ?></strong>
        <ul>
          <li><a data-theme-option="light" href="?theme=light">🌕 <?= $translate->t('light') ?></a></li>
          <li><a data-theme-option="dark" href="?theme=dark">🌑 <?= $translate->t('dark') ?></a></li>
          <li><a data-theme-option="obsidian" href="?theme=obsidian">⚫ Obsidian</a></li>
          <li><a data-theme-option="matrix" href="?theme=matrix">🟢 Matrix</a></li>
          <li><a data-theme-option="cyberpunk" href="?theme=cyberpunk">⚡ Cyberpunk</a></li>
          <li><a data-theme-option="pink" href="?theme=pink">🌸 Pink</a></li>
          <li><a data-theme-option="fuchsia" href="?theme=fuchsia">💗 Fuchsia</a></li>
        </ul>
        <strong>🔤 <?= $translate->t('fonts') ?></strong>
        <ul>
          <li><a data-font-option="jetbrains" href="#font-jetbrains">🔸 JetBrains Mono</a></li>
          <li><a data-font-option="pixel" href="#font-pixel">🔹 Press Start 2P · Pixel Art</a></li>
          <li><a data-font-option="matrix" href="#font-matrix">🔸 VT323 · Matrix</a></li>
          <li><a data-font-option="cyberpunk" href="#font-cyberpunk">🔹 Orbitron · Cyberpunk</a></li>
          <li><a data-font-option="fira" href="#font-fira">🔸 Fira Code</a></li>
        </ul>
      </div>
    </nav>
    <?= view("admin/".($sc ?? "dashboard")) ?>
  </main>
  <footer class="footer">
    <small>&copy; <?= $page_year ?? 2026 ?> <a href="<?= $core_link ?? "" ?>"><?= $core_name ?? 'Tiny' ?></a></small>
    <small style="float: right;">v<?= ($core_version ?? "0.1.0") . "-" . ($core_state ?? "dev2") ?></small>
  </footer>
</body>

</html>