<div class="entry-page">
  <a class="entry-back" href="<?= $base_url ?? './' ?>blog">← <?= $translate->t('back_to_blog') ?></a>
  <article class="entry-article">
    <?php if (!empty($post["image"])): ?>
      <img class="entry-hero" src="<?= ($base_url ?? "./") . secureString($post["image"]) ?>" alt="<?= secureString($post["title"] ?? "") ?>">
    <?php endif; ?>
    <div class="entry-body">
      <?php if (!empty($post["date_published"])): ?>
        <p class="entry-meta"><time datetime="<?= secureString($post["date_published"]) ?>"><?= $translate->t("published_on") ?>: <?= secureString($post["date_published"]) ?></time></p>
      <?php endif; ?>
      <h1><?= secureString($post["title"] ?? "") ?></h1>
      <?php if (!empty($post["fragment"])): ?>
        <p class="entry-summary"><?= secureString($post["fragment"]) ?></p>
      <?php endif; ?>
      <div class="entry-content">
        <?= michelf\MarkdownExtra::defaultTransform(secureString($post["content"] ?? "")) ?>
      </div>
    </div>
  </article>
</div>
