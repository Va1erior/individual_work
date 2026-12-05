#!/usr/bin/env bash
set -euo pipefail

php_bin="${PHP_BIN:-php}"
php_options=()

if ! command -v "$php_bin" >/dev/null 2>&1; then
    printf '%s\n' 'PHP не найден. Установите PHP 8.1 или новее.' >&2
    exit 1
fi

if ! "$php_bin" -r 'exit(extension_loaded("pdo_pgsql") ? 0 : 1);'; then
    extension_dir="$("$php_bin" -r 'echo ini_get("extension_dir");')"
    for driver in "$extension_dir/pdo_pgsql.so" "${XDG_DATA_HOME:-$HOME/.local/share}/php/pdo_pgsql.so" "$HOME/.local/lib/php/pdo_pgsql.so"; do
        if [[ -f "$driver" ]] && "$php_bin" -d "extension=$driver" -r 'exit(extension_loaded("pdo_pgsql") ? 0 : 1);' >/dev/null 2>&1; then
            php_options=(-d "extension=$driver")
            break
        fi
    done
    if [[ ${#php_options[@]} -eq 0 ]]; then
        printf '%s\n' 'Для запуска требуется расширение PHP pdo_pgsql.' \
            'Установите php-pgsql для текущей версии PHP.' >&2
        exit 1
    fi
fi

exec "$php_bin" "${php_options[@]}" "$@"
