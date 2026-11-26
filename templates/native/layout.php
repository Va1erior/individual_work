<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="<?= ($isEdit ?? false) ? 'inner-page' : '' ?>">
<header class="site-header">
  <a class="logo" href="<?= e(app_url('index.php')) ?>"><span class="logo-mark" aria-hidden="true">A</span><span>AUTO<span class="red">DRIVE</span></span></a>
  <nav class="main-nav" aria-label="Основное меню">
    <a href="<?= e(app_url('index.php')) ?>#categories">Категории</a>
    <a href="<?= e(app_url('records.php')) ?>">Каталог</a>
    <?php if ($user !== null && $user['role'] === 'admin'): ?><a href="<?= e(app_url('admin.php')) ?>">Панель управления</a><?php endif; ?>
  </nav>
  <div class="account-nav">
    <?php if ($user === null): ?>
      <a href="<?= e(app_url('auth.php', ['mode' => 'register'])) ?>">Регистрация</a>
      <a class="header-link" href="<?= e(app_url('auth.php')) ?>">Войти</a>
    <?php else: ?>
      <a href="<?= e(app_url('account.php')) ?>">Личный кабинет</a>
      <form action="<?= e(app_url('auth.php', ['mode' => 'logout'])) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <button class="header-link" type="submit">Выйти</button>
      </form>
    <?php endif; ?>
  </div>
</header>
<?php if ($hasTwig): ?>
<div class="template-switch">
  <span>Шаблон</span>
  <a class="<?= $engine === 'native' ? 'selected' : '' ?>" href="<?= e($nativeSwitch) ?>">PHP</a>
  <a class="<?= $engine === 'twig' ? 'selected' : '' ?>" href="<?= e($twigSwitch) ?>">Twig</a>
</div>
<?php endif; ?>
<?php if ($flash !== null): ?>
  <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
<?= $content /* Пользовательские значения экранируются в шаблонах страниц. */ ?>
<footer class="site-footer"><div class="footer-bottom"><span>© <?= date('Y') ?> AutoDrive</span><a href="<?= e(app_url('index.php')) ?>">На главную ↑</a></div></footer>
</body>
</html>
