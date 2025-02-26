-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.2.0 to 24.3.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|res_attachments|res_letterbox|adr_letterbox|users

ALTER TABLE res_attachments DROP COLUMN IF EXISTS is_annotated;
ALTER TABLE res_attachments ADD COLUMN is_annotated boolean DEFAULT FALSE NOT NULL;

ALTER TABLE res_letterbox DROP COLUMN IF EXISTS is_annotated;
ALTER TABLE res_letterbox ADD COLUMN is_annotated boolean DEFAULT FALSE NOT NULL;

ALTER TABLE adr_letterbox DROP COLUMN IF EXISTS is_annotated;
ALTER TABLE adr_letterbox ADD COLUMN is_annotated boolean DEFAULT FALSE NOT NULL;

ALTER TABLE users DROP COLUMN IF EXISTS long_time_token;
ALTER TABLE users ADD COLUMN long_time_token jsonb DEFAULT '[]';
