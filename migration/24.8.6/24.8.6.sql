-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.8.0 to 24.8.6                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|attachment_types|res_attachments

-- Migration: Rename numeric attachment type IDs to a string by appending '_'
-- Example: '14' -> '14_'

BEGIN;

-- Create a temporary mapping table for this migration.
DROP TABLE IF EXISTS tmp_attachment_type_numeric_migration;

CREATE TEMP TABLE tmp_attachment_type_numeric_migration AS
SELECT
    type_id AS old_type_id,
    type_id || '_' AS new_type_id
FROM attachment_types
WHERE type_id ~ '^[0-9]+$';

-- Abort if one of the target type_id values already exists.
DO $$
    BEGIN
        IF EXISTS (
            SELECT 1
            FROM tmp_attachment_type_numeric_migration m
                     JOIN attachment_types at
                          ON at.type_id = m.new_type_id
        ) THEN
            RAISE EXCEPTION 'Migration aborted: at least one target type_id already exists in attachment_types.';
        END IF;
    END $$;

-- Update attachment references first.
UPDATE res_attachments ra
SET attachment_type = m.new_type_id
FROM tmp_attachment_type_numeric_migration m
WHERE ra.attachment_type = m.old_type_id;

-- Update attachment type IDs.
UPDATE attachment_types at
SET type_id = m.new_type_id
FROM tmp_attachment_type_numeric_migration m
WHERE at.type_id = m.old_type_id;

DROP TABLE tmp_attachment_type_numeric_migration;

COMMIT;
----------------------------------------------------------