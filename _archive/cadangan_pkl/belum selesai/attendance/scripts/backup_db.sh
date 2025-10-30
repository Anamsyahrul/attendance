#!/usr/bin/env bash
set -euo pipefail

# Configuration via environment variables with sensible defaults
DB_HOST=${DB_HOST:-127.0.0.1}
DB_USER=${DB_USER:-root}
DB_PASS=${DB_PASS:-}
DB_NAME=${DB_NAME:-attendance}
BACKUP_DIR=${BACKUP_DIR:-backups}

mkdir -p "$BACKUP_DIR"
STAMP=$(date '+%Y%m%d_%H%M%S')
OUTPUT="$BACKUP_DIR/${DB_NAME}_${STAMP}.sql"

if [ -n "$DB_PASS" ]; then
  MYSQL_PWD="$DB_PASS" mysqldump -h "$DB_HOST" -u "$DB_USER" "$DB_NAME" > "$OUTPUT"
else
  mysqldump -h "$DB_HOST" -u "$DB_USER" "$DB_NAME" > "$OUTPUT"
fi

echo "Backup tersimpan di $OUTPUT"
