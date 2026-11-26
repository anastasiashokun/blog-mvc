<?php
$parsedown = new Parsedown();
$parsedown->setSafeMode(true); // захист від XSS у Markdown
?>
<?php include __DIR__ . '/layout/header.php'; ?>

<!-- Форма пошуку -->
<form method="get" class="d-flex mb-4">
  <input type="text" name="q" class="form-control me-2"
         placeholder="Пошук за назвою..." value="<?= htmlspecialchars($query) ?>">
  <button class="btn btn-primary" type="submit">Знайти</button>
</form>

<?php if (empty($posts)): ?>
  <p class="text-center">Нічого не знайдено.</p>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
  <article class="card mb-3 shadow-sm">
    <div class="card-body">
      <h2 class="card-title h4"><?= htmlspecialchars($post->title) ?></h2>
      <h6 class="card-subtitle mb-2 text-muted"><?= $post->formattedDate() ?></h6>
      <div class="card-text"><?= $parsedown->text($post->content) ?></div>
    </div>
  </article>
<?php endforeach; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
