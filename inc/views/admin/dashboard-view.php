<div class="container-content">
  <?php if (($post["template"] ?? "") == "blog"): ?>
    <div class="container-blog">
      <div class="container-blog--thumbnail">
        <img src="<?= ($base_url ?? "./") . "assets/img/thumbnail.png" ?>" alt="<?= secureString($post["title"] ?? "") ?>" title="<?= secureString($post["title"] ?? "") ?>" loading="lazy">
      </div>
      <h1><?= secureString($post["title"] ?? "") ?></h1>
      <?= michelf\MarkdownExtra::defaultTransform(secureString($post["content"] ?? "")) ?>
      <hr>
      <small><i><?= $translate->t("published_on") ?>: <?= secureString($post["date_published"] ?? "") ?></i></small>
    </div>
  <?php endif; ?>
</div>
<!--
<aside class="aside">
  <div class="aside-content">
    <strong>📢 <?= $translate->t('announcements') ?></strong>
    <a href="#">
      <img src="https://dbproject.rf.gd/assets/img/min-daam.png" alt="ads" loading="lazy">
    </a>
    <strong>💘 <?= $translate->t('follow_us') ?></strong>
    <ul>
      <li><a target="_blank" href="https://github.com/armindeck">🔸 Github</a></li>
      <li><a target="_blank" href="https://dbproject.rf.gd">🔹 dbproject</a></li>
      <li><a target="_blank" href="https://facebook.com/tobix64">🔸 Facebook</a></li>
      <li><a target="_blank" href="https://youtube.com/@tobix64">🔹 Youtube</a></li>
    </ul>
  </div>
</aside>
-->