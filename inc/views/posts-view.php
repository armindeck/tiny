<?php
$is_home = in_array($slug ?? 'home', ['', 'home', 'index'], true);
$visible_posts = [];
foreach (($posts ?? []) as $candidate_post) {
  if (is_array($candidate_post) && ($candidate_post["type"] ?? "") === "post" && ($candidate_post["template"] ?? "") === "blog") {
    $visible_posts[] = $candidate_post;
  }
}
?>
<?php if ($is_home && ($post["type"] ?? "") === "page"): ?>
  <section class="home-intro" aria-labelledby="home-intro-title">
    <div class="home-intro--body">
      <p class="home-intro--eyebrow">⚡ Tiny</p>
      <h1 id="home-intro-title"><?= secureString($post["title"] ?? "") ?></h1>
      <?php if (!empty($post["fragment"])): ?>
        <p class="home-intro--summary"><?= secureString($post["fragment"]) ?></p>
      <?php endif; ?>
      <div class="home-intro--content">
        <?= michelf\MarkdownExtra::defaultTransform(secureString($post["content"] ?? "")) ?>
      </div>
      <div class="home-intro--actions">
        <a href="<?= $base_url ?? './' ?>blog"><?= $translate->t('posts') ?> →</a>
        <a href="<?= $base_url ?? './' ?>about"><?= $translate->t('about') ?></a>
      </div>
    </div>
    <?php if (!empty($post["image"])): ?>
      <img class="home-intro--image" src="<?= ($base_url ?? "./") . secureString($post["image"]) ?>" alt="<?= secureString($post["title"] ?? "") ?>" fetchpriority="high">
    <?php endif; ?>
  </section>
<?php endif; ?>

<section class="post-list" aria-labelledby="post-list-title">
  <h1 id="post-list-title"><?= $translate->t(($slug ?? 'home') === 'blog' ? 'blog' : 'posts') ?></h1>
  <?php if ($visible_posts): ?>
    <div class="post-grid <?= ($slug ?? 'home') === 'blog' ? 'post-grid--blog' : 'post-grid--home' ?>">
      <?php foreach ($visible_posts as $listed_post): ?>
        <?php
        $post_slug = trim((string) ($listed_post["slug"] ?? ""), "/");
        $post_url = ($base_url ?? "./") . secureString($post_slug);
        ?>
        <article class="post-card">
          <?php if (!empty($listed_post["image"])): ?>
            <a class="post-card--thumbnail" href="<?= $post_url ?>">
              <img src="<?= ($base_url ?? "./") . secureString($listed_post["image"]) ?>" alt="<?= secureString($listed_post["title"] ?? "") ?>" loading="lazy">
            </a>
          <?php else: ?>
            <div class="post-card--thumbnail post-card--placeholder" aria-hidden="true"></div>
          <?php endif; ?>
          <div class="post-card--body">
            <?php if (!empty($listed_post["date_published"])): ?>
              <div class="post-card--meta"><time datetime="<?= secureString($listed_post["date_published"]) ?>"><?= secureString($listed_post["date_published"]) ?></time></div>
            <?php endif; ?>
            <h2><a href="<?= $post_url ?>"><?= secureString($listed_post["title"] ?? "") ?></a></h2>
            <?php if (!empty($listed_post["fragment"])): ?>
              <p class="post-card--excerpt"><?= secureString($listed_post["fragment"]) ?></p>
            <?php endif; ?>
            <a class="post-card--readmore" href="<?= $post_url ?>"><?= $translate->t("read_post") ?> <span aria-hidden="true">→</span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="post-list--empty"><?= $translate->t('no_posts') ?></p>
  <?php endif; ?>
</section>
