#!/usr/bin/env bash
# Copy the newest server backup to this computer (a copy off the VPS), keep the last 10 here.
#   bash tools/pull-backup.sh
set -euo pipefail
HOST="${DEPLOY_HOST:-grabsgames}"
DEST="${BACKUP_DIR:-$HOME/Backups/grabsgames}"
mkdir -p "$DEST"
latest=$(ssh "$HOST" 'ls -1t /var/backups/grabsgames/grabsgames-*.tar.gz | head -1')
name=$(basename "$latest")
if [ -f "$DEST/$name" ]; then
  echo "already here: $DEST/$name"
else
  scp -q "$HOST:$latest" "$DEST/$name.part" && mv "$DEST/$name.part" "$DEST/$name"
  echo "saved $DEST/$name ($(( $(wc -c < "$DEST/$name") / 1048576 )) MB)"
fi
ls -1t "$DEST"/grabsgames-*.tar.gz | tail -n +11 | xargs -r rm -f
