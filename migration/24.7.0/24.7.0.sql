-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.6.0 to 24.7.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|contacts|usergroups_services|emails

ALTER TABLE contacts DROP COLUMN IF EXISTS is_confidential;
ALTER TABLE contacts ADD COLUMN is_confidential BOOLEAN NOT NULL DEFAULT false;
UPDATE contacts SET is_confidential = true WHERE hidden_fields IS NOT NULL AND hidden_fields::text != '[]' AND hidden_fields::text != '{}';
ALTER TABLE contacts DROP COLUMN IF EXISTS hidden_fields;


ALTER TABLE contacts_parameters DROP COLUMN IF EXISTS confidential;
ALTER TABLE contacts_parameters ADD COLUMN confidential BOOLEAN NOT NULL DEFAULT false;
