<main>
  <section class="hero">
    <div class="hero-content">
      <p class="eyebrow">АВТОЗАПЧАСТИ ДЛЯ ТЕХ, КТО ЦЕНИТ КАЧЕСТВО</p>
      <h1>DRIVE BETTER.<br><span>DRIVE</span> FURTHER.</h1>
      <p class="hero-description">Качественные автозапчасти для популярных марок и моделей.</p>
      <form class="vehicle-search" action="records.php" method="GET">
        <strong>НАЙДИТЕ ДЕТАЛИ ДЛЯ СВОЕГО АВТОМОБИЛЯ</strong>
        <input type="hidden" name="view" value="<?= e($engine) ?>">
        <div class="search-row"><input type="text" name="car_model" maxlength="100" aria-label="Марка и модель" placeholder="Марка и модель"><input type="number" name="year" min="1950" max="<?= $currentYear + 1 ?>" aria-label="Год выпуска" placeholder="Год"><button class="btn btn-red">НАЙТИ ДЕТАЛИ</button></div>
      </form>
    </div>
    <div class="hero-art" aria-hidden="true"><img class="hero-image" src="images/car-blueprint.png" alt="" width="265" height="150" fetchpriority="high"></div>
  </section>
  <section class="section categories-section" id="categories">
    <div class="section-heading centered"><p class="eyebrow">НАЙДИТЕ НУЖНУЮ ДЕТАЛЬ</p><h2>КАТЕГОРИИ ЗАПЧАСТЕЙ</h2></div>
    <div class="category-grid">
      <?php foreach ($categories as $category): ?>
      <a class="category-item" href="<?= e(app_url('records.php', ['category' => $category['code']])) ?>"><span class="category-picture"><?= e($category['icon']) ?></span><strong><?= e($category['name']) ?></strong><small>СМОТРЕТЬ ДЕТАЛИ</small></a>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="section products-section" id="best-sellers">
    <div class="section-heading"><div><p class="eyebrow">НОВЫЕ ПОСТУПЛЕНИЯ</p><h2>ТОВАРЫ В КАТАЛОГЕ</h2></div><a class="text-link" href="<?= e(app_url('records.php')) ?>">СМОТРЕТЬ ВСЁ →</a></div>
    <?php if ($featured !== []): ?><div class="product-grid">
      <?php foreach ($featured as $item): ?>
      <article class="product-card"><div class="product-visual"><span>AD</span><i>AD</i></div><div class="product-info"><small><?= e($item['brand']) ?> · <?= e($item['category_name']) ?></small><h3><?= e($item['name']) ?></h3><p><?= e($item['car_model']) ?> · <?= e($item['year']) ?></p><strong><?= number_format((float)$item['price'], 2, ',', ' ') ?> MDL</strong></div></article>
      <?php endforeach; ?>
    </div><?php else: ?><div class="empty-products"><span>⚙</span><h3>Пока нет деталей</h3><p>Новые позиции появятся здесь после добавления в каталог.</p></div><?php endif; ?>
  </section>
</main>
