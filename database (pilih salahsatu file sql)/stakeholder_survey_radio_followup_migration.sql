-- Add optional/required essay follow-ups to RADIO questions.
-- Run after stakeholder_survey.sql. This migration is additive and idempotent.
SET @comment_required_column_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'stakeholder_survey_questions'
    AND COLUMN_NAME = 'comment_required'
);

SET @comment_required_migration = IF(
  @comment_required_column_exists = 0,
  'ALTER TABLE stakeholder_survey_questions ADD COLUMN comment_required ENUM(''Y'',''N'') NOT NULL DEFAULT ''N'' AFTER comment_prompt_indonesian',
  'SELECT 1'
);

PREPARE comment_required_statement FROM @comment_required_migration;
EXECUTE comment_required_statement;
DEALLOCATE PREPARE comment_required_statement;

SET @answer_comment_column_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'stakeholder_survey_answers'
    AND COLUMN_NAME = 'comment'
);

SET @answer_comment_migration = IF(
  @answer_comment_column_exists = 0,
  'ALTER TABLE stakeholder_survey_answers ADD COLUMN comment TEXT NULL AFTER answer',
  'SELECT 1'
);

PREPARE answer_comment_statement FROM @answer_comment_migration;
EXECUTE answer_comment_statement;
DEALLOCATE PREPARE answer_comment_statement;
