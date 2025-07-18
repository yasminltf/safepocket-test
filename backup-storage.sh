#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

# Configuration
BACKUP_DIR="./backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_NAME="storage_backup_${TIMESTAMP}.tar.gz"

echo "--- Creating backup directory... ---"
mkdir -p "$BACKUP_DIR"

echo "--- Creating backup of uploaded files... ---"
# Create a backup of the storage volume
docker run --rm \
  -v safepocket_app_storage:/data \
  -v "$(pwd)/$BACKUP_DIR:/backup" \
  alpine tar czf "/backup/$BACKUP_NAME" -C /data .

echo "--- Backup completed successfully! ---"
echo "--- Backup saved to: $BACKUP_DIR/$BACKUP_NAME ---"
echo "--- To restore: docker run --rm -v safepocket_app_storage:/data -v \$(pwd)/$BACKUP_DIR:/backup alpine tar xzf /backup/$BACKUP_NAME -C /data ---" 