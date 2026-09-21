#!/usr/bin/env bash
set -euo pipefail

PLUGIN_SLUG="bronto-elementor-addons"
MAIN_FILE="bronto-elementor-addons.php"
VERSION_CONSTANT="BRONTO_ELEMENTOR_ADDONS_VERSION"
DISTRIBUTABLE_ITEMS=(
  "$MAIN_FILE"
  "includes"
  "widgets"
  "assets"
  "README.md"
  "CHANGELOG.md"
  "LICENSE"
)

MODE="development"
if [[ ${1:-} == "--production" ]]; then
  MODE="production"
elif [[ $# -gt 0 ]]; then
  echo "Usage: ./build-zip.sh [--production]" >&2
  exit 1
fi

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

for command_name in python3 unzip shasum; do
  command -v "$command_name" >/dev/null || {
    echo "Error: $command_name is required." >&2
    exit 1
  }
done

if [[ ! -f "$MAIN_FILE" ]]; then
  echo "Error: main plugin file not found: $MAIN_FILE." >&2
  exit 1
fi

for item in "${DISTRIBUTABLE_ITEMS[@]}"; do
  if [[ -L "$item" || ! -e "$item" ]]; then
    echo "Error: required distribution item is missing or is a symlink: $item" >&2
    exit 1
  fi
done

VERSION="$(
  python3 - "$MAIN_FILE" "$VERSION_CONSTANT" <<'PY'
from pathlib import Path
import re
import sys

content = Path(sys.argv[1]).read_text(encoding="utf-8")
constant = sys.argv[2]
header = re.findall(r"(?m)^\s*\*?\s*Version:\s*(\d+\.\d+\.\d+)\s*$", content)
pattern = re.compile(
    r"define\(\s*['\"]" + re.escape(constant) + r"['\"]\s*,\s*['\"](\d+\.\d+\.\d+)['\"]\s*\)\s*;"
)
internal = pattern.findall(content)
if len(header) != 1 or len(internal) != 1:
    raise SystemExit("Error: could not determine exactly one synchronized version.")
if header[0] != internal[0]:
    raise SystemExit("Error: plugin header and version constant do not match.")
print(header[0])
PY
)"

if [[ "$MODE" == "production" && "${VERSION%%.*}" -lt 1 ]]; then
  echo "Error: production requires version 1.0.0 or greater; found $VERSION." >&2
  exit 1
fi

if command -v php >/dev/null; then
  for item in "$MAIN_FILE" includes widgets; do
    if [[ -f "$item" ]]; then
      php -l "$item" >/dev/null
    else
      while IFS= read -r -d '' php_file; do
        php -l "$php_file" >/dev/null
      done < <(find "$item" -type f -name '*.php' -print0)
    fi
  done
else
  echo "Warning: PHP is unavailable; runtime PHP syntax checks were skipped." >&2
fi

mkdir -p "$ROOT/dist"
ZIP="$ROOT/dist/$PLUGIN_SLUG-$VERSION.zip"
if [[ -e "$ZIP" ]]; then
  echo "Error: release artifact already exists: $ZIP" >&2
  echo "Refusing to replace an existing artifact." >&2
  exit 1
fi

TEMP_ZIP="$(mktemp "${TMPDIR:-/tmp}/$PLUGIN_SLUG-$VERSION.XXXXXX.zip")"

python3 - "$TEMP_ZIP" "$PLUGIN_SLUG" "${DISTRIBUTABLE_ITEMS[@]}" <<'PY'
from pathlib import Path
import sys
import zipfile

archive = Path(sys.argv[1])
slug = sys.argv[2]
items = [Path(item) for item in sys.argv[3:]]
forbidden_directories = {
    "test", "tests", "node_modules", "dist", ".git", ".atl", ".agents",
    ".codex", ".cursor", ".claude", ".pi-subagents", ".vscode", ".idea",
    "coverage", ".cache", "tmp", "backup", "backups", "__macosx",
    "__pycache__",
}
forbidden_files = {"auth.json", "wp-config.php", ".ds_store", "thumbs.db"}
forbidden_suffixes = (
    ".pem", ".key", ".p12", ".pfx", ".crt", ".cer", ".sql", ".sql.gz",
    ".log", ".bak", ".zip",
)


def reject(path: Path) -> None:
    relative = path.as_posix()
    parts = [part.lower() for part in path.parts]
    if any(part in forbidden_directories for part in parts[:-1]):
        raise SystemExit(f"Error: forbidden directory in distribution allowlist: {relative}")
    name = parts[-1]
    if name in forbidden_files or name.startswith(".env") or name.endswith(forbidden_suffixes):
        raise SystemExit(f"Error: forbidden file in distribution allowlist: {relative}")


entries = []
for item in items:
    if item.is_symlink():
        raise SystemExit(f"Error: symlink in distribution allowlist: {item}")
    if item.is_file():
        reject(item)
        entries.append(item)
        continue
    for path in sorted(item.rglob("*")):
        if path.is_symlink():
            raise SystemExit(f"Error: symlink in distribution allowlist: {path}")
        if path.is_dir():
            reject(path / ".directory")
            continue
        if path.is_file():
            reject(path)
            entries.append(path)

with zipfile.ZipFile(archive, "w", compression=zipfile.ZIP_DEFLATED) as package:
    for path in entries:
        package.write(path, f"{slug}/{path.as_posix()}")
PY

ENTRIES="$(unzip -Z1 "$TEMP_ZIP")"
if [[ -z "$ENTRIES" ]] || printf '%s\n' "$ENTRIES" | grep -Ev "^${PLUGIN_SLUG}/" >/dev/null; then
  echo "Error: ZIP must contain exactly one $PLUGIN_SLUG/ root." >&2
  exit 1
fi

if ! printf '%s\n' "$ENTRIES" | grep -Fx "$PLUGIN_SLUG/$MAIN_FILE" >/dev/null; then
  echo "Error: ZIP does not contain the expected main plugin file." >&2
  exit 1
fi

FORBIDDEN_PATTERN='(^|/)(tests?|node_modules|dist|\.git|\.atl|\.agents|\.codex|\.cursor|\.claude|\.pi-subagents|\.vscode|\.idea|coverage|\.cache|tmp|backups?|__MACOSX|__pycache__)(/|$)|(^|/)\.env[^/]*$|(^|/)(auth\.json|wp-config\.php|\.DS_Store|Thumbs\.db)$|\.(pem|key|p12|pfx|crt|cer|sql|sql\.gz|log|bak|zip)$'
FORBIDDEN_ENTRY="$(printf '%s\n' "$ENTRIES" | grep -Eim1 "$FORBIDDEN_PATTERN" || true)"
if [[ -n "$FORBIDDEN_ENTRY" ]]; then
  echo "Error: ZIP contains a forbidden file or directory: $FORBIDDEN_ENTRY" >&2
  exit 1
fi

HASH="$(shasum -a 256 "$TEMP_ZIP" | awk '{print $1}')"
mv "$TEMP_ZIP" "$ZIP"
echo "Version: $VERSION"
echo "SHA-256: $HASH"
echo "ZIP ready: $ZIP"
