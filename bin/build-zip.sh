#!/usr/bin/env bash
# Sestaví instalační balíček dist/nasepravda.zip ze složky nasepravda/.
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/nasepravda.zip
zip -rq -X dist/nasepravda.zip nasepravda -x '*.DS_Store' -x '*/Thumbs.db'
echo "Hotovo: dist/nasepravda.zip"
