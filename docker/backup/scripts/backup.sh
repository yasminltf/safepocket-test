#!/bin/bash

# Database backup script for SafePocket
# This script creates automated database backups with rotation

set -e

# Configuration
BACKUP_DIR="/backups"
DB_HOST="mysql"
DB_NAME="${MYSQL_DATABASE}"
DB_USER="root"
DB_PASSWORD="${MYSQL_ROOT_PASSWORD}"
RETENTION_DAYS=30

# Create backup directory if it doesn't exist
mkdir -p $BACKUP_DIR

# Generate timestamp
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="$BACKUP_DIR/safepocket_backup_$TIMESTAMP.sql"

echo "Starting database backup at $(date)"

# Create database backup
mysqldump -h $DB_HOST -u $DB_USER -p$DB_PASSWORD \
    --single-transaction \
    --lock-tables=false \
    --routines \
    --triggers \
    $DB_NAME > $BACKUP_FILE

# Compress the backup
gzip $BACKUP_FILE

echo "Database backup completed: ${BACKUP_FILE}.gz"

# Remove old backups (older than retention period)
find $BACKUP_DIR -name "safepocket_backup_*.sql.gz" -mtime +$RETENTION_DAYS -delete

echo "Old backups cleaned up (retention: $RETENTION_DAYS days)"

# Optional: Upload to cloud storage (uncomment and configure as needed)
# aws s3 cp ${BACKUP_FILE}.gz s3://your-backup-bucket/database/
# rclone copy ${BACKUP_FILE}.gz remote:backups/database/

echo "Backup process completed at $(date)" 