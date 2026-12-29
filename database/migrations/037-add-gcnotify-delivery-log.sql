SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS `tblgcnotifydeliverylog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `triageid` int(11) DEFAULT NULL,
  `request_id` varchar(50) NOT NULL DEFAULT '',
  `team_id` int(11) DEFAULT NULL,
  `audience` varchar(20) NOT NULL DEFAULT '',
  `event` varchar(50) NOT NULL DEFAULT '',
  `recipient_role` varchar(50) NOT NULL DEFAULT '',
  `intended_recipient` varchar(255) NOT NULL DEFAULT '',
  `final_recipient` varchar(255) NOT NULL DEFAULT '',
  `mode` varchar(20) NOT NULL DEFAULT '',
  `result` varchar(50) NOT NULL,
  `http_status` int(11) DEFAULT NULL,
  `error_summary` varchar(500) NOT NULL DEFAULT '',
  `provider_id` varchar(128) NOT NULL DEFAULT '',
  `createdby` int(11) DEFAULT NULL,
  `datecreated` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gcnotify_delivery_date` (`datecreated`),
  KEY `idx_gcnotify_delivery_triage` (`triageid`),
  KEY `idx_gcnotify_delivery_result` (`result`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
