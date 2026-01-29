-- Soft delete support for kontak table
-- Adds flags to mark trash (is_deleted=1) and timestamp when trashed.
-- Run in MySQL 8+ (supports IF NOT EXISTS on columns).

ALTER TABLE kontak
  ADD COLUMN IF NOT EXISTS is_deleted TINYINT(1) NOT NULL DEFAULT 0 AFTER is_read,
  ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER is_deleted;

-- Optional: backfill deleted_at for already-flagged rows
UPDATE kontak SET deleted_at = IFNULL(deleted_at, NOW()) WHERE is_deleted = 1;
