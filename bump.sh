#!/usr/bin/env bash
set -euo pipefail

MAIN_FILE="bronto-elementor-addons.php"
VERSION_CONSTANT="BRONTO_ELEMENTOR_ADDONS_VERSION"

if [[ $# -ne 1 ]]; then
    echo "Usage: ./bump.sh major|minor|patch|MAJOR.MINOR.PATCH" >&2
    exit 1
fi

if [[ ! -f "$MAIN_FILE" ]]; then
    echo "Error: main plugin file not found: $MAIN_FILE." >&2
    exit 1
fi

python3 - "$MAIN_FILE" "$VERSION_CONSTANT" "$1" <<'PY'
from pathlib import Path
import re
import sys

file = Path(sys.argv[1])
constant = sys.argv[2]
request = sys.argv[3]
content = file.read_text(encoding="utf-8")

header_pattern = re.compile(
    r"(?m)^(?P<prefix>\s*\*?\s*Version:\s*)(?P<version>\d+\.\d+\.\d+)(?P<suffix>\s*)$"
)
header_matches = list(header_pattern.finditer(content))
if len(header_matches) != 1:
    raise SystemExit("Error: expected exactly one Version header using SemVer.")

current = header_matches[0].group("version")
major, minor, patch = map(int, current.split("."))

if request == "major":
    new = f"{major + 1}.0.0"
elif request == "minor":
    new = f"{major}.{minor + 1}.0"
elif request == "patch":
    new = f"{major}.{minor}.{patch + 1}"
elif re.fullmatch(r"\d+\.\d+\.\d+", request):
    new = request
else:
    raise SystemExit("Error: use major, minor, patch, or MAJOR.MINOR.PATCH.")

if tuple(map(int, new.split("."))) <= tuple(map(int, current.split("."))):
    raise SystemExit(f"Error: new version {new} must be greater than {current}.")

constant_pattern = re.compile(
    r"(?P<prefix>define\(\s*['\"]"
    + re.escape(constant)
    + r"['\"]\s*,\s*['\"])(?P<version>\d+\.\d+\.\d+)(?P<suffix>['\"]\s*\)\s*;)"
)
constant_matches = list(constant_pattern.finditer(content))
if len(constant_matches) != 1:
    raise SystemExit(f"Error: expected exactly one definition of {constant}.")
if constant_matches[0].group("version") != current:
    raise SystemExit("Error: plugin header and version constant do not match.")

content = header_pattern.sub(
    lambda match: f"{match.group('prefix')}{new}{match.group('suffix')}",
    content,
    count=1,
)
content = constant_pattern.sub(
    lambda match: f"{match.group('prefix')}{new}{match.group('suffix')}",
    content,
    count=1,
)
file.write_text(content, encoding="utf-8")

readme = Path("readme.txt")
if readme.exists():
    text = readme.read_text(encoding="utf-8")
    stable_pattern = re.compile(
        r"(?mi)^(?P<prefix>Stable tag:\s*)(?P<version>\d+\.\d+\.\d+)(?P<suffix>\s*)$"
    )
    stable_matches = list(stable_pattern.finditer(text))
    if len(stable_matches) > 1:
        raise SystemExit("Error: readme.txt contains more than one Stable tag.")
    if stable_matches:
        text = stable_pattern.sub(
            lambda match: f"{match.group('prefix')}{new}{match.group('suffix')}",
            text,
            count=1,
        )
        readme.write_text(text, encoding="utf-8")

print(f"Previous version: {current}")
print(f"New version: {new}")
PY
