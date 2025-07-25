-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.5.0 to 24.6.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--

ALTER TABLE shippings DROP COLUMN IF EXISTS maileva_template_id;
ALTER TABLE shippings ADD COLUMN maileva_template_id integer DEFAULT NULL;

ALTER TABLE contacts DROP COLUMN IF EXISTS hidden_fields;
ALTER TABLE contacts ADD COLUMN hidden_fields json DEFAULT '{}';

INSERT INTO usergroups_services (group_id, service_id, parameters)
SELECT DISTINCT
    ug.group_id,
    new_services.service_id,
    NULL as parameters
FROM usergroups_services ug
         CROSS JOIN (
    VALUES
        ('view_confidential_contact_information'),
        ('update_confidential_contact_information')
) AS new_services(service_id)
WHERE ug.service_id = 'admin_contacts'
  AND NOT EXISTS (
    SELECT 1
    FROM usergroups_services existing
    WHERE existing.group_id = ug.group_id
      AND existing.service_id = new_services.service_id
);
