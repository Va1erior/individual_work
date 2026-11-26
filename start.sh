#!/usr/bin/env bash
set -euo pipefail

project_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
exec "$project_dir/scripts/php.sh" -S "${1:-127.0.0.1:8000}" -t "$project_dir/public"
