<!-- Tiny core v<?= ($core_version ?? "0.1.0") . "-" . ($core_state ?? "dev") ?> (Copyright © 2026 Armin Deck – Licencia de Uso No Transferible) – https://github.com/armindeck/tiny -->
<!DOCTYPE html>
<html lang="<?= $lang ?? 'en' ?>">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= secureString(($post["title"] ?? "") . ' — ' . ($page_name ?? 'Tiny')) ?></title>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/img/favicon.png" as="image">
  <link rel="icon" type="image/png" href="<?= $base_url ?? "./" ?>assets/img/favicon.png" sizes="128x128">
  <meta name="description" content="<?= secureString($post["fragment"] ?? "") ?>" />
  <meta property="og:title" content="<?= secureString($post["title"] ?? "") ?>" />
  <meta property="og:description" content="<?= secureString($post["fragment"] ?? "") ?>" />
  <meta property="og:url" content="<?= $url ?? "" ?>">
  <link rel="canonical" href="<?= $url ?? "" ?>">
  <meta property="og:image" content="<?= ($base_url ?? "./") . secureString($post["image"] ?? "") ?>" />
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= $page_name ?? "" ?>" />
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= secureString($post["title"] ?? "") ?>">
  <meta name="twitter:description" content="<?= secureString($post["fragment"] ?? "") ?>">
  <meta name="twitter:image" content="<?= ($base_url ?? "./") . secureString($post["image"] ?? "") ?>">
  <meta name="keywords" content="<?= secureString($post["tags"] ?? "") . ", " . ($page_name ?? "") . ", " . ($page_link ?? "") ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= $base_url ?? "./" ?>assets/css/tiny.css">
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-Italic.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= $base_url ?? "./" ?>assets/fonts/JetBrainsMono-MediumItalic.woff2" as="font" type="font/woff2" crossorigin>
</head>

<body data-theme="<?= $theme ?? 'light' ?>">
  <header class="header">
    <nav class="navbar">
      <button class="menu" aria-label="Abrir menu" aria-expanded="false">
        <span class="menu-span"></span>
        <span class="menu-span"></span>
        <span class="menu-span"></span>
      </button>
      <a href="?theme=<?= $theme_alternative ?? 'dark' ?>" title="<?= $translate->t('switch_theme') ?>" class="mode-theme"><?= $theme_icon ?? '🌑🌕' ?></a>
    </nav>
    <a href="<?= $base_url ?? './' ?>">⚡ <?= $page_name ?? 'Tiny' ?></a>
    <nav class="navbar">
      <a href="<?= $base_url ?? './' ?>">🏠 <?= $translate->t('home') ?></a>
      <a href="<?= $base_url ?? './' ?>blog">📚 <?= $translate->t('blog') ?></a>
    </nav>
  </header>
  <div class="container">
    <div class="row">
      <!-- SIDEBAR -->
      <div class="column column-left">
        <nav class="sidebar" aria-label="Abrir sidebar" aria-expanded="false">
          <strong>👤 <?= $translate->t('account') ?></strong>
          <a href="<?= $base_url ?? './' ?>admin">📊 <?= $translate->t('dashboard') ?></a>
          <a href="<?= $base_url ?? './' ?>profile">👤 <?= $translate->t('profile') ?></a>
          <a href="<?= $base_url ?? './' ?>settings">🛠 <?= $translate->t('settings') ?></a>
          <?php if ($is_auth ?? false): ?>
            <?php if ($is_admin ?? false): ?>
            <?php else: ?>
              <a href="<?= $base_url ?? './' ?>logout">🚪 <?= $translate->t('logout') ?></a>
              <a href="<?= $base_url ?? './' ?>login">👤 <?= $translate->t('login') ?></a>
            <?php endif; ?>
          <?php endif; ?>
          <strong>🌐 <?= $translate->t('languages') ?></strong>
          <a href="?lang=en">🗣️ <?= $translate->t('english') ?></a>
          <a href="?lang=es">🗣️ <?= $translate->t('spanish') ?></a>
          <a href="?lang=ja">🗣️ <?= $translate->t('japanese') ?></a>
          <strong>🎨 <?= $translate->t('themes') ?></strong>
          <a href="?theme=light">🌕 <?= $translate->t('light') ?></a>
          <a href="?theme=dark">🌑 <?= $translate->t('dark') ?></a>
          <strong>🔗 <?= $translate->t('links') ?></strong>
          <a href="<?= $base_url ?? './' ?>">🏡 <?= $translate->t('home') ?></a>
          <a href="<?= $base_url ?? './' ?>blog">📚 <?= $translate->t('blog') ?></a>
          <a href="<?= $base_url ?? './' ?>about">🚜 <?= $translate->t('about') ?></a>
        </nav>
      </div>
      <!-- MAIN -->
      <div class="column column-content">
        <main class="main">
          <?php if (($post["template"] ?? "") == "blog"): ?>
            <section class="section">
              <img src="<?= ($base_url ?? "./") . secureString($post["image"] ?? "") ?>" alt="<?= secureString($post["title"] ?? "") ?>" title="<?= secureString($post["title"] ?? "") ?>" loading="lazy">
              <h1><?= secureString($post["title"] ?? "") ?></h1>
              <?= michelf\MarkdownExtra::defaultTransform(secureString($post["content"] ?? "")) ?>
              <hr>
              <small>
                <i><?= $translate->t("published_on") ?>: <?= secureString($post["date_published"] ?? "") ?></i>
              </small>
            </section>
          <?php endif; ?>
          <!-- POST -->
          <section class="section">
            <h1>Post</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quidem consectetur amet eius, rerum quas possimus sed architecto aut voluptates quaerat aperiam ratione nisi quibusdam qui culpa dolor porro necessitatibus. Sapiente.</p>
            <div class="post">
              <a href="#">
                <article class="card">
                  <header class="card-top">🚀</header>
                  <div class="card-body">
                    <h2>Title content</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, sequi? Voluptatum soluta neque eveniet aliquam fugit hic minima quia voluptas ad quas cumque consequatur nam, sed necessitatibus, debitis a tempore?</p>
                  </div>
                  <footer></footer>
                </article>
              </a>
              <a href="#">
                <article class="card">
                  <header class="card-top">🚀</header>
                  <div class="card-body">
                    <h2>Title content</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, sequi? Voluptatum soluta neque eveniet aliquam fugit hic minima quia voluptas ad quas cumque consequatur nam, sed necessitatibus, debitis a tempore?</p>
                  </div>
                  <footer></footer>
                </article>
              </a>
            </div>
          </section>
        </main>
      </div>
      <!-- ASIDE -->
      <div class="column column-right">
        <aside class="aside">
          <strong>📢 <?= $translate->t('announcements') ?></strong>
          <a href="#">
            <img src="https://dbproject.rf.gd/assets/img/min-daam.png" alt="ads" loading="lazy">
          </a>
          <strong>💘 <?= $translate->t('follow_us') ?></strong>
          <a target="_blank" href="https://github.com/armindeck">🔸 Github</a>
          <a target="_blank" href="https://dbproject.rf.gd">🔹 dbproject</a>
          <a target="_blank" href="https://facebook.com/tobix64">🔸 Facebook</a>
          <a target="_blank" href="https://youtube.com/@tobix64">🔹 Youtube</a>
        </aside>
      </div>
    </div>
  </div>
  <footer class="footer">
    <small>&copy; <?= $page_year ?? 2026 ?> <a href="<?= $core_link ?? "" ?>"><?= $core_name ?? 'Tiny' ?></a></small>
    <small style="float: right;">v<?= ($core_version ?? "0.1.0") . "-" . ($core_state ?? "dev2") ?></small>
  </footer>
  <script src="<?= $base_url ?? "./" ?>assets/js/app.js"></script>
</body>

</html>