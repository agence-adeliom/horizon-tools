#!/usr/bin/env bash
#
# Contrôle des catalogues de traduction (languages/) :
#   1. le .pot contient exactement les chaînes du code (wp i18n make-pot sur src/) ;
#   2. chaque .po est valide (msgfmt --check), a les mêmes chaînes que le .pot et les traduit toutes ;
#   3. chaque .mo correspond à son .po (recompilé avec msgfmt).
#
# Prérequis : WP-CLI (commande i18n) et gettext. Usage : tests/i18n-check.sh
# Pour corriger : wp i18n make-pot src languages/horizon-tools.pot --domain=horizon-tools --skip-js
#   --skip-block-json --skip-theme-json --skip-audit, compléter les .po, puis msgfmt -o x.mo x.po.

set -uo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
LANGS="$ROOT/languages"
POT="$LANGS/horizon-tools.pot"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
FAILURES=0

fail() {
    echo "  ÉCHEC $1"
    FAILURES=$((FAILURES + 1))
}

# Clés « contexte|msgid » d'un catalogue, sans l'en-tête, triées.
keys() {
    msgcat --no-wrap --no-location "$1" | awk '
        /^msgctxt "/ { ctx = substr($0, 10, length($0) - 10); next }
        /^msgid "/   { id = substr($0, 8, length($0) - 8); if (id != "") print ctx "|" id; ctx = "" }
    ' | sort -u
}

echo "Chaînes du code et .pot"
wp i18n make-pot "$ROOT/src" "$TMP/code.pot" --domain=horizon-tools \
    --skip-js --skip-block-json --skip-theme-json --skip-audit --quiet || { fail "make-pot"; exit 1; }
keys "$TMP/code.pot" > "$TMP/code.keys"
keys "$POT" > "$TMP/pot.keys"
missing="$(comm -23 "$TMP/code.keys" "$TMP/pot.keys")"
stale="$(comm -13 "$TMP/code.keys" "$TMP/pot.keys")"
[ -z "$missing" ] && echo "  OK    toutes les chaînes du code sont dans le .pot" || fail "chaînes du code absentes du .pot :"$'\n'"$missing"
[ -z "$stale" ] && echo "  OK    aucune chaîne périmée dans le .pot" || fail "chaînes du .pot absentes du code :"$'\n'"$stale"

for po in "$LANGS"/horizon-tools-*.po; do
    name="$(basename "$po" .po)"
    echo "$name"

    if msgfmt --check -o "$TMP/$name.mo" "$po" 2> "$TMP/msgfmt.log"; then
        echo "  OK    .po valide"
    else
        fail ".po invalide : $(grep -v 'header field' "$TMP/msgfmt.log")"
        continue
    fi

    diff -q <(keys "$po") "$TMP/pot.keys" > /dev/null && echo "  OK    mêmes chaînes que le .pot" || fail "chaînes différentes du .pot"

    untranslated="$(msgattrib --untranslated --no-obsolete --no-wrap "$po" | grep -c '^msgid "..*"' || true)"
    fuzzy="$(msgattrib --only-fuzzy --no-obsolete --no-wrap "$po" | grep -c '^msgid "..*"' || true)"
    [ "$untranslated" -eq 0 ] && [ "$fuzzy" -eq 0 ] && echo "  OK    tout est traduit" || fail "$untranslated chaîne(s) non traduite(s), $fuzzy floue(s)"

    if [ -f "$LANGS/$name.mo" ] && diff -q <(msgunfmt "$LANGS/$name.mo") <(msgunfmt "$TMP/$name.mo") > /dev/null; then
        echo "  OK    .mo à jour"
    else
        fail ".mo absent ou différent du .po (msgfmt -o languages/$name.mo languages/$name.po)"
    fi
done

echo
if [ "$FAILURES" -eq 0 ]; then
    echo "Tous les contrôles passent."
else
    echo "$FAILURES contrôle(s) en échec."
    exit 1
fi
