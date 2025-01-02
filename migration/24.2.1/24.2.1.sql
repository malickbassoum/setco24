-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.1.0 to 24.2.1                                --
--                                                                          --
--                                                                          --
-- *************************************************************************--
ALTER TABLE templates DROP COLUMN IF EXISTS docserver_id;
ALTER TABLE templates ADD COLUMN docserver_id character varying(255);

UPDATE templates SET docserver_id =
                         (SELECT docserver_id FROM docservers WHERE docserver_type_id = 'TEMPLATES' AND is_readonly <> 'Y')
WHERE templates.docserver_id IS NULL;
