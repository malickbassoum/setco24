-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.1.0 to 24.2.1                                --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|templates|user_signatures|templates|parameters

ALTER TABLE templates DROP COLUMN IF EXISTS docserver_id;
ALTER TABLE templates ADD COLUMN docserver_id character varying(255) DEFAULT NULL::character varying;

UPDATE templates SET docserver_id =
                         (SELECT docserver_id FROM docservers WHERE docserver_type_id = 'TEMPLATES' AND is_readonly <> 'Y')
WHERE templates.docserver_id IS NULL;


ALTER TABLE user_signatures DROP COLUMN IF EXISTS docserver_id;
ALTER TABLE user_signatures ADD COLUMN docserver_id character varying(255) DEFAULT NULL::character varying;

UPDATE user_signatures SET docserver_id =
                         (SELECT docserver_id FROM docservers WHERE docserver_type_id = 'TEMPLATES' AND is_readonly <> 'Y')
WHERE user_signatures.docserver_id IS NULL;

-- If the parameters are missing, add them for instances that did not receive the 2301.3.0 migration correction in time and are migrating directly from 2301 to 24.
-- noteVisibilityOffAction
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date)
VALUES ('noteVisibilityOffAction', 'Visibilité par défaut des annotations hors actions (0 = toutes les entités, 1 = restreint)', NULL, 0, NULL)
    ON CONFLICT (id) DO NOTHING;

-- noteVisibilityOnAction
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date)
VALUES ('noteVisibilityOnAction', 'Visibilité par défaut des annotations sur les actions (0 = toutes les entités, 1 = restreint)', NULL, 0, NULL);
ON CONFLICT (id) DO NOTHING;
