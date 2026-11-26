<main class="catalog-page">
  <div class="catalog-title"><p><a href="<?= e(app_url('admin.php')) ?>">← Панель управления</a></p>
    <h1><?= $isEdit ? 'Редактирование запчасти' : 'Новая запчасть' ?></h1>
  </div>
  <?php require __DIR__ . '/form.php'; ?>
</main>
