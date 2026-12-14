<article class="container-blog">
  <?php if (!empty($post["image"])): ?>
    <div class="container-blog--thumbnail">
      <img src="<?= ($base_url ?? "./") . secureString($post["image"]) ?>" alt="<?= secureString($post["title"] ?? "") ?>" loading="lazy">
    </div>
  <?php endif; ?>
  <h1><?= secureString($post["title"] ?? "") ?></h1>
  <?php if (!empty($post["fragment"])): ?>
    <p><?= secureString($post["fragment"]) ?></p>
  <?php endif; ?>
  <?= michelf\MarkdownExtra::defaultTransform(secureString($post["content"] ?? "")) ?>
  <?php if (!empty($post["date_published"])): ?>
    <hr>
    <small><i><?= $translate->t("published_on") ?>: <?= secureString($post["date_published"]) ?></i></small>
  <?php endif; ?>
</article>
