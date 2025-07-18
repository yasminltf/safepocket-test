#!/bin/bash

# Exit immediately if a command exits with a non-zero status.
set -e

# Check if backup file is provided
if [ $# -eq 0 ]; then
    echo "Usage: $0 <backup_file.tar.gz>"
    echo "Example: $0 ./backups/storage_backup_20231201_143022.tar.gz"
    exit 1
fi

BACKUP_FILE="$1"

# Check if backup file exists
if [ ! -f "$BACKUP_FILE" ]; then
    echo "Error: Backup file '$BACKUP_FILE' not found!"
    exit 1
fi

echo "--- Stopping services to prevent data corruption... ---"
docker compose -f docker-compose.prod.yml down

echo "--- Restoring uploaded files from backup... ---"
# Restore the storage volume from backup
docker run --rm \
  -v safepocket_app_storage:/data \
  -v "$(pwd):/backup" \
  alpine tar xzf "/backup/$BACKUP_FILE" -C /data

echo "--- Starting services... ---"
docker compose -f docker-compose.prod.yml up -d

echo "--- Restore completed successfully! ---"
echo "--- Services are now running with restored data ---" 