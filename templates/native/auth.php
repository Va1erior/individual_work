<main class="account-page">
  <section class="account-card">
    <h1><?= e($title) ?></h1>
    <?php if ($errors !== []): ?>
      <ul class="form-errors" role="alert"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form class="account-form" method="post" action="<?= e($formAction) ?>">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <?php if ($mode !== 'login'): ?><label>Имя<input name="name" autocomplete="name" minlength="2" maxlength="80" required value="<?= e($name) ?>"></label><?php endif; ?>
      <label>Email<input name="email" type="email" autocomplete="username" maxlength="254" required value="<?= e($email) ?>"></label>
      <label>Пароль<input name="password" type="password" autocomplete="<?= $mode === 'login' ? 'current-password' : 'new-password' ?>" required minlength="8" maxlength="72"></label>
      <?php if ($mode !== 'login'): ?><small>Минимум 8 символов, максимум 72 байта.</small><?php endif; ?>
      <button class="btn btn-red" type="submit"><?= $mode === 'login' ? 'Войти' : 'Создать аккаунт' ?></button>
    </form>
    <?php if ($mode === 'login'): ?>
      <p><a href="<?= e(app_url('auth.php', ['mode' => 'register'])) ?>">Создать аккаунт</a></p>
    <?php elseif ($mode === 'register'): ?>
      <p><a href="<?= e(app_url('auth.php')) ?>">У меня уже есть аккаунт</a></p>
    <?php else: ?>
      <p><a href="<?= e(app_url('admin.php')) ?>">Вернуться в панель управления</a></p>
    <?php endif; ?>
  </section>
</main>
