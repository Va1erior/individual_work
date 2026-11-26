<main class="account-page">
  <section class="account-card">
    <h1>Личный кабинет</h1>
    <dl class="account-profile">
      <dt>Имя</dt><dd><?= e($user['name']) ?></dd>
      <dt>Email</dt><dd><?= e($user['email']) ?></dd>
      <dt>Роль</dt><dd><?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></dd>
    </dl>
    <a class="btn btn-red" href="<?= e(app_url($user['role'] === 'admin' ? 'admin.php' : 'records.php')) ?>"><?= $user['role'] === 'admin' ? 'Открыть панель управления' : 'Перейти в каталог' ?></a>
  </section>
</main>
