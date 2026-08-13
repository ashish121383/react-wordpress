#!/usr/bin/env bash
# Idempotent dependency refresh for the React/Vite frontend of the WordPress theme.
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
theme_dir="$repo_root/my-react-theme"

if [ ! -f "$theme_dir/package.json" ]; then
  echo "my-react-theme/package.json not found; nothing to install. Skipping."
  exit 0
fi

cd "$theme_dir"

# Prefer a clean, lockfile-faithful install; fall back to npm install if the
# lockfile and package.json ever drift so setup still converges.
if [ -f package-lock.json ]; then
  npm ci
else
  npm install
fi

echo "Frontend dependencies installed in my-react-theme."
