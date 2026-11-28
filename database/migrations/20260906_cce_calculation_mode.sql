-- Existing CCE plans remain percentage-based. Schools may opt individual
-- class-group/exam-group plans into actual-marks contribution mode.
SET @cce_mode_column_exists = (
  SELECT COUNT(*)
  FROM `information_schema`.`COLUMNS`
  WHERE `TABLE_SCHEMA` = DATABASE()
    AND `TABLE_NAME` = 'exam_cce_group_exam_weights'
    AND `COLUMN_NAME` = 'calculation_mode'
);
SET @cce_mode_sql = IF(
  @cce_mode_column_exists = 0,
  "ALTER TABLE `exam_cce_group_exam_weights` ADD COLUMN `calculation_mode` ENUM('percentage','marks') NOT NULL DEFAULT 'percentage' AFTER `weightage`",
  'SELECT 1'
);
PREPARE cce_mode_statement FROM @cce_mode_sql;
EXECUTE cce_mode_statement;
DEALLOCATE PREPARE cce_mode_statement;
