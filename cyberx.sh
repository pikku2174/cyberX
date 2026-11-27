#!/usr/bin/env bash
set -euo pipefail
PORT="${1:-8080}"
ROOT="$(cd "$(dirname "$0")" && pwd)"

if ! command -v php >/dev/null 2>&1; then
  echo "PHP is missing. Install it with: sudo apt update && sudo apt install php"
  exit 1
fi
if [[ ! "$PORT" =~ ^[0-9]+$ ]] || (( PORT < 1024 || PORT > 65535 )); then
  echo "Usage: ./cyberx.sh [port 1024-65535]"
  exit 1
fi

echo "CyberX starting at http://127.0.0.1:${PORT}"
echo "Press Ctrl+C to stop."
exec php -S "0.0.0.0:${PORT}" -t "$ROOT"
