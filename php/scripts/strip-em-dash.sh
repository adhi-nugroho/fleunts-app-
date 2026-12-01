#!/usr/bin/env bash
# Normalizes em dashes: placeholder glyphs become "-", prose separators become " - ".
# Kept as a script so the same rule can be re-applied after new files land.
set -euo pipefail

cd "$(dirname "$0")/../.."

mapfile -t files < <(
    grep -rl "—" \
        --include=*.php --include=*.ts --include=*.tsx --include=*.blade.php \
        --include=*.md --include=*.txt --include=*.html \
        resources modules app config routes database tests versioning docs lang 2>/dev/null
)

for f in "${files[@]}"; do
    # Byte-wise on purpose: the patterns are literal UTF-8 bytes, so no encoding layer.
    perl -i -pe '
        s/([\x27"])—([\x27"])/$1-$2/g;
        s/>—</>-</g;
        s/(?:—){2,}/---/g;
        s/ — / - /g;
        s/—/ - /g;
    ' "$f"
done

printf 'normalized %d files\n' "${#files[@]}"
grep -rl "—" --include=*.php --include=*.ts --include=*.tsx --include=*.blade.php \
    --include=*.md --include=*.txt --include=*.html \
    resources modules app config routes database tests versioning docs lang 2>/dev/null || echo "no em dashes left"
