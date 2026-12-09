#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
THEME_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${THEME_DIR}"

DEFAULT_VERSION="$(grep -m1 '^Version:' style.css | awk '{print $2}' | tr -d '\r' || true)"
VERSION="${1:-${DEFAULT_VERSION:-1.0.0}}"
THEME_SLUG="firman-dev"
DIST_DIR="dist"
STAGE_DIR="${DIST_DIR}/${THEME_SLUG}"
ZIP_FILE="${DIST_DIR}/${THEME_SLUG}-v${VERSION}.zip"

rm -rf "${STAGE_DIR}" "${ZIP_FILE}"
mkdir -p "${STAGE_DIR}"

rsync -av \
	--exclude='.git*' \
	--exclude='dist' \
	--exclude='scripts' \
	--exclude='.editorconfig' \
	--exclude='node_modules' \
	--exclude='vendor' \
	--exclude='.vscode' \
	--exclude='.idea' \
	--exclude='.DS_Store' \
	--exclude='Thumbs.db' \
	--exclude='*.log' \
	--exclude='*.zip' \
	./ "${STAGE_DIR}/"

(cd "${DIST_DIR}" && zip -r "${THEME_SLUG}-v${VERSION}.zip" "${THEME_SLUG}")
rm -rf "${STAGE_DIR}"

echo "✅ WordPress Theme release ready to install: ${ZIP_FILE}"
