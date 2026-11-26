<?php
// Шаблон получает переменные от контроллера. Здесь нет SQL и обработки POST.
?>
<section class="section form-section" id="add-part">
  <?php if ($errors !== []): ?>
    <div class="form-errors" role="alert"><strong>Проверьте данные:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form class="part-form" action="<?= e($formAction) ?>" method="POST">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="view" value="<?= e($engine) ?>">
    <div class="form-grid">
      <label>Название запчасти *<input name="name" type="text" minlength="2" maxlength="100" required placeholder="Масляный фильтр" value="<?= e($part['name'] ?? '') ?>"></label>
      <label>Производитель *<input name="brand" type="text" maxlength="80" required placeholder="Bosch" value="<?= e($part['brand'] ?? '') ?>"></label>
      <label>Категория *<select name="category" required>
        <option value="">Выберите категорию</option>
        <?php foreach ($categories as $category): ?>
        <option value="<?= e($category['code']) ?>" <?= ($part['category'] ?? '') === $category['code'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label>Марка и модель автомобиля *<input name="car_model" type="text" maxlength="100" required placeholder="Volkswagen Golf" value="<?= e($part['car_model'] ?? '') ?>"></label>
      <label>Год выпуска автомобиля *<input name="year" type="number" min="1950" max="<?= $currentYear + 1 ?>" required value="<?= e($part['year'] ?? '') ?>"></label>
      <label>Цена (MDL) *<input name="price" type="number" min="0.01" max="1000000" step="0.01" required value="<?= e($part['price'] ?? '') ?>"></label>
      <label>Количество на складе *<input name="quantity" type="number" min="0" max="100000" step="1" required value="<?= e($part['quantity'] ?? '') ?>"></label>
      <label>Дата производства *<input name="production_date" type="date" max="<?= date('Y-m-d') ?>" required value="<?= e($part['production_date'] ?? '') ?>"></label>
      <fieldset class="condition-field"><legend>Состояние детали *</legend>
        <label><input type="radio" name="condition" value="New" required <?= ($part['condition'] ?? '') === 'New' ? 'checked' : '' ?>> Новая</label>
        <label><input type="radio" name="condition" value="Used" <?= ($part['condition'] ?? '') === 'Used' ? 'checked' : '' ?>> Б/у</label>
      </fieldset>
      <label class="full-width">Описание *<textarea name="description" minlength="5" maxlength="1000" rows="4" required><?= e($part['description'] ?? '') ?></textarea></label>
    </div>
    <div class="form-bottom"><small>* Все поля обязательны. Данные проверяются PHP на сервере.</small><button class="btn btn-red" type="submit"><?= e($submitLabel) ?></button></div>
  </form>
</section>
