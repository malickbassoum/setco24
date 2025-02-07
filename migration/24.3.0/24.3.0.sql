-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.2.0 to 24.3.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|res_attachments

ALTER TABLE res_attachments DROP COLUMN IF EXISTS is_annotated;
ALTER TABLE res_attachments ADD COLUMN is_annotated boolean DEFAULT FALSE NOT NULL;

ALTER TABLE actions_groupbaskets DROP COLUMN IF EXISTS absent_users;
ALTER TABLE actions_groupbaskets ADD COLUMN absent_users boolean DEFAULT FALSE NOT NULL;
