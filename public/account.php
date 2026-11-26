<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';

requireLogin();
view()->render('account', ['title' => 'Личный кабинет — AutoDrive'], engine());
