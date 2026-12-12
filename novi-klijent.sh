#!/bin/bash
# Pravi child temu za novog klijenta iz šablona.
# Upotreba: ./novi-klijent.sh slug "Naziv radnje" [putanja/do/wp-content/themes]
# Primer:   ./novi-klijent.sh pekara-zrno "Pekara Zrno" "/c/Users/Petar/Local Sites/pekara-zrno/app/public/wp-content/themes"
set -e
SLUG="$1"; NAZIV="$2"; THEMES="$3"
[ -z "$SLUG" ] || [ -z "$NAZIV" ] && { echo 'Upotreba: ./novi-klijent.sh slug "Naziv radnje" [themes-folder]'; exit 1; }
DIR="$(cd "$(dirname "$0")" && pwd)"
[ -e "$DIR/$SLUG" ] && { echo "Već postoji: $DIR/$SLUG"; exit 1; }
cp -r "$DIR/_sablon-klijent" "$DIR/$SLUG"
find "$DIR/$SLUG" -type f -exec sed -i "s/__NAZIV__/$NAZIV/g; s/__SLUG__/$SLUG/g" {} +
echo "Napravljeno: $DIR/$SLUG"
if [ -n "$THEMES" ]; then
  cp -r "$DIR/lokal" "$THEMES/"
  cp -r "$DIR/$SLUG" "$THEMES/"
  echo "Kopirano u $THEMES (lokal + $SLUG). Aktiviraj temu '$NAZIV' u Izgled → Teme."
fi
