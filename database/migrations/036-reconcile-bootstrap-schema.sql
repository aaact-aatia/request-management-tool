-- Reconcile databases migrated from the original split schema with fresh installs.

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

SET @sql = IF(
  EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'tbltriage' AND column_name = 'nsd'
  ),
  'ALTER TABLE `tbltriage` DROP COLUMN `nsd`',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
  EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'tblusers' AND column_name = 'environment'
  ),
  'ALTER TABLE `tblusers` DROP COLUMN `environment`',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
  EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'tblteams' AND column_name = 'dateadded'
  ),
  'SELECT 1',
  'ALTER TABLE `tblteams` ADD COLUMN `dateadded` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `team_lead_user_id`'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
  EXISTS (
    SELECT 1 FROM information_schema.statistics
    WHERE table_schema = DATABASE() AND table_name = 'tblteams'
      AND index_name = 'status' AND seq_in_index = 1
  ),
  'SELECT 1',
  'ALTER TABLE `tblteams` ADD KEY `status` (`status`)'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
