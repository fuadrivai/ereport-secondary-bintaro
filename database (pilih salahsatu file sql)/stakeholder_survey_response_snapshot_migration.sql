-- Add the response snapshot column to existing survey installations.
-- Run after stakeholder_survey.sql has created stakeholder_survey_responses.
-- Existing response content is not backfilled: historical wording cannot be
-- reconstructed if the related questions or labels have already changed.
SET @response_snapshot_column_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'stakeholder_survey_responses'
    AND COLUMN_NAME = 'response_snapshot'
);

SET @response_snapshot_migration = IF(
  @response_snapshot_column_exists = 0,
  'ALTER TABLE stakeholder_survey_responses ADD COLUMN response_snapshot LONGTEXT NULL AFTER submitted_at',
  'SELECT 1'
);

PREPARE response_snapshot_statement FROM @response_snapshot_migration;
EXECUTE response_snapshot_statement;
DEALLOCATE PREPARE response_snapshot_statement;
