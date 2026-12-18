#!/usr/bin/env bash
# /usr/local/bin/grabsgames-backup: nightly backup of the site data.
# Archive: database (consistent SQLite copy), uploads (without the image cache) and .env.
# Keeps the last 14 archives in /var/backups/grabsgames (root only: .env holds passwords).
set -euo pipefail
APP=/var/www/grabsgames/backend
DEST=/var/backups/grabsgames
STAMP=$(date +%F)
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT

mkdir -p "$DEST"
chmod 700 "$DEST"
sqlite3 "$APP/database/database.sqlite" ".backup '$TMP/database.sqlite'"
sqlite3 "$TMP/database.sqlite" "PRAGMA integrity_check;" | grep -qx ok
cp "$APP/.env" "$TMP/env"
tar --exclude='public/_cache' -czf "$DEST/grabsgames-$STAMP.tar.gz.part" \
    -C "$TMP" database.sqlite env \
    -C "$APP/storage/app" public
mv "$DEST/grabsgames-$STAMP.tar.gz.part" "$DEST/grabsgames-$STAMP.tar.gz"
chmod 600 "$DEST/grabsgames-$STAMP.tar.gz"
ls -1t "$DEST"/grabsgames-*.tar.gz | tail -n +15 | xargs -r rm -f
echo "backup $DEST/grabsgames-$STAMP.tar.gz $(du -h "$DEST/grabsgames-$STAMP.tar.gz" | cut -f1)"
