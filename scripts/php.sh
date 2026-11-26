#!/usr/bin/env bash
set -euo pipefail

project_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
php_bin="${PHP_BIN:-php}"
php_options=()

if ! "$php_bin" -r 'exit(extension_loaded("pdo_pgsql") ? 0 : 1);'; then
    local_driver="$project_dir/.runtime/php/pdo_pgsql.so"
    if [[ ! -f "$local_driver" ]]; then
        printf '%s\n' 'Для запуска требуется расширение PHP pdo_pgsql.' \
            'В CachyOS/Arch установите php-pgsql и включите extension=pdo_pgsql в php.ini.' >&2
        exit 1
    fi
    php_options=(-d "extension=$local_driver")
    if ! "$php_bin" "${php_options[@]}" -r 'exit(extension_loaded("pdo_pgsql") ? 0 : 1);'; then
        printf '%s\n' 'Локальный драйвер pdo_pgsql несовместим с PHP. Установите php-pgsql для текущей версии PHP.' >&2
        exit 1
    fi
fi

exec "$php_bin" "${php_options[@]}" "$@"
