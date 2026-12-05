#!/usr/bin/env bash
set -euo pipefail

project_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
address="${1:-127.0.0.1:8000}"
cd -- "$project_dir"

"$project_dir/scripts/php.sh" -r '
try {
    require "src/setup.php";
    connection()->query("SELECT 1 FROM categories, parts, users LIMIT 0");
} catch (PDOException $error) {
    fwrite(STDERR, "Не удалось подключиться к базе AutoDrive.\nПроверьте, что PostgreSQL запущен и настройки в config.local.php верны.\nДля новой базы выполните database/schema.sql и database/users.sql.\n");
    exit(1);
}
'

printf '\nAutoDrive: http://%s\nОстановить сервер: Ctrl+C\n\n' "$address"
exec "$project_dir/scripts/php.sh" -S "$address" -t "$project_dir/public"
