-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.0.0 to 24.1.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|res_letterbox|res_attachments|templates

ALTER TABLE res_letterbox DROP COLUMN IF EXISTS template_id;
ALTER TABLE res_letterbox ADD COLUMN template_id INTEGER DEFAULT NULL;

ALTER TABLE res_attachments DROP COLUMN IF EXISTS template_id;
ALTER TABLE res_attachments ADD COLUMN template_id INTEGER DEFAULT NULL;

ALTER TABLE res_letterbox DROP COLUMN IF EXISTS signature_positions;
ALTER TABLE res_letterbox ADD COLUMN signature_positions jsonb DEFAULT '[]';

ALTER TABLE res_attachments DROP COLUMN IF EXISTS signature_positions;
ALTER TABLE res_attachments ADD COLUMN signature_positions jsonb DEFAULT '[]';

ALTER TABLE templates DROP COLUMN IF EXISTS signature_positions;
ALTER TABLE templates ADD COLUMN signature_positions jsonb DEFAULT '[]';
