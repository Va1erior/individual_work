<main class="catalog-page">
  <div class="catalog-title">
    <h1><?= $adminPage ? 'Панель управления' : 'Каталог запчастей' ?></h1>
    <?php if ($adminPage): ?><div class="admin-actions">
      <a class="btn btn-red" href="<?= e(app_url('create.php')) ?>">Добавить запчасть</a>
      <a class="btn btn-outline" href="<?= e(app_url('auth.php', ['mode' => 'admin'])) ?>">Создать администратора</a>
    </div><?php endif; ?>
  </div>
  <form class="filter-bar" method="GET" action="<?= e($catalogPage) ?>">
    <input type="hidden" name="view" value="<?= e($engine) ?>">
    <input name="q" maxlength="100" aria-label="Название или бренд" value="<?= e($filters['q']) ?>" placeholder="Поиск по названию / бренду">
    <input name="car_model" maxlength="100" aria-label="Марка и модель автомобиля" value="<?= e($filters['car_model']) ?>" placeholder="Марка автомобиля">
    <input type="number" name="year" aria-label="Год выпуска" min="1950" max="<?= $currentYear + 1 ?>" value="<?= e($filters['year']) ?>" placeholder="Год">
    <select name="category" aria-label="Категория"><option value="">Все категории</option>
    <?php foreach ($categories as $category): ?><option value="<?= e($category['code']) ?>" <?= $filters['category'] === $category['code'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-red" type="submit">НАЙТИ</button><a class="btn btn-outline" href="<?= e(app_url($catalogPage)) ?>">СБРОСИТЬ</a>
  </form>
  <?php if ($errors !== []): ?><ul class="form-errors" role="alert"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php else: ?>
  <div class="catalog-toolbar"><strong>НАЙДЕНО ПОЗИЦИЙ: <?= count($parts) ?></strong><div class="sort-links">
    <?php foreach (['name'=>'Название','price'=>'Цена','category'=>'Категория','created_at'=>'Дата'] as $key=>$label): ?>
      <?php $next = $filters['sort'] === $key && $filters['order'] === 'asc' ? 'desc' : 'asc'; ?>
      <a href="<?= e(app_url($catalogPage, array_merge($filters, ['sort'=>$key,'order'=>$next]))) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </div></div>
  <?php if ($parts !== []): ?>
    <div class="table-wrap"><table class="parts-table"><thead><tr><th>Запчасть</th><th>Производитель</th><th>Категория</th><th>Автомобиль</th><th>Год</th><th>Цена</th><th>Кол-во</th><th>Состояние</th><th>Дата производства</th><?php if ($adminPage): ?><th>Действия</th><?php endif; ?></tr></thead><tbody>
      <?php foreach ($parts as $item): ?><tr>
        <td><strong><?= e($item['name']) ?></strong><small class="table-description"><?= e($item['description']) ?></small></td>
        <td><?= e($item['brand']) ?></td><td><?= e($item['category_name']) ?></td><td><?= e($item['car_model']) ?></td>
        <td><?= e($item['year']) ?></td><td class="price-cell"><?= number_format((float)$item['price'], 2, ',', ' ') ?> MDL</td>
        <td><?= e($item['quantity']) ?></td><td><?= $item['condition'] === 'New' ? 'Новая' : 'Б/у' ?></td><td><?= e($item['production_date']) ?></td>
        <?php if ($adminPage): ?><td class="row-actions"><a class="edit-link" href="<?= e(app_url('edit.php', ['id' => $item['id']])) ?>">Редактировать</a>
          <form method="POST" action="delete.php"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="view" value="<?= e($engine) ?>"><input type="hidden" name="id" value="<?= e($item['id']) ?>"><button type="submit" class="delete-button" onclick="return confirm('Удалить эту запчасть?')">Удалить</button></form>
        </td><?php endif; ?>
      </tr><?php endforeach; ?>
    </tbody></table></div>
  <?php else: ?><div class="empty-products catalog-empty"><span>⚙</span><h2>Запчасти не найдены</h2><p>Измените параметры поиска.</p></div><?php endif; ?>
  <?php endif; ?>
</main>
