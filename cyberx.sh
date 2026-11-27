#!/usr/bin/env bash
set -euo pipefail

PORT="${1:-8080}"
HOST="127.0.0.1"

if ! command -v php >/dev/null 2>&1; then
  echo "PHP is not installed."
  echo "Install it on Kali with: sudo apt update && sudo apt install php"
  exit 1
fi

if [[ ! "$PORT" =~ ^[0-9]+$ ]] || (( PORT < 1024 || PORT > 65535 )); then
  echo "Choose a port between 1024 and 65535."
  exit 1
fi

if command -v ss >/dev/null 2>&1 && ss -ltn | grep -q ":${PORT} "; then
  echo "Port ${PORT} is already in use. Try: ./cyberx.sh 8081"
  exit 1
fi

echo "Starting CyberX locally at http://${HOST}:${PORT}"
echo "Only this computer can access it. Press Ctrl+C to stop."
if command -v xdg-open >/dev/null 2>&1; then
  (sleep 1; xdg-open "http://${HOST}:${PORT}" >/dev/null 2>&1 || true) &
fi

exec php -S "${HOST}:${PORT}" -t "$(cd "$(dirname "$0")" && pwd)"
