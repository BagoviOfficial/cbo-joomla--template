#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"
OUT="${1:-mcsjc-joomla-template-1.0.0.zip}"
command -v zip >/dev/null 2>&1 || { echo "The zip utility is required (install it with your package manager)." >&2; exit 1; }
zip -r "$OUT" templateDetails.xml index.php README.md css js language images
echo "Created: $OUT"
