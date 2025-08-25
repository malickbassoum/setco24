-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.5.0 to 24.6.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|contacts|usergroups_services|emails

ALTER TABLE shippings DROP COLUMN IF EXISTS maileva_template_id;
ALTER TABLE shippings ADD COLUMN maileva_template_id integer DEFAULT NULL;

ALTER TABLE contacts DROP COLUMN IF EXISTS hidden_fields;
ALTER TABLE contacts ADD COLUMN hidden_fields jsonb DEFAULT '[]';

INSERT INTO configurations (privilege, value) VALUES ('admin_goodflag', '{}') ON CONFLICT (id) DO NOTHING;

-- Grant new confidential contact information permissions to all user groups
-- that currently have admin_contacts service access.
-- This adds 'view_confidential_contact_information' and
-- 'update_confidential_contact_information' services to existing admin groups,
-- but only if they don't already have these permissions to avoid duplicates.
INSERT INTO usergroups_services (group_id, service_id)
SELECT DISTINCT
    ug.group_id,
    new_services.service_id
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

-- Migrate email address format from simple string arrays to structured objects.
-- Converts recipients, cc, and cci fields from format: ["email1", "email2"]
-- to structured format: [{"type": "email", "email": "email1"}, {"type": "email", "email": "email2"}]
-- Only processes records where recipients field matches the old string array format.
UPDATE emails
SET
    recipients = CASE
                     WHEN recipients::text ~ '^\[("[^"]*",?\s*)*\]$'
                         THEN (
                         SELECT COALESCE(json_agg(json_build_object('type', 'email', 'email', email_value)), '[]'::json)
                         FROM jsonb_array_elements_text(recipients::jsonb) AS email_value
                     )::json
                     ELSE recipients
        END,
    cc = CASE
             WHEN cc::text ~ '^\[("[^"]*",?\s*)*\]$'
                 THEN (
                 SELECT COALESCE(json_agg(json_build_object('type', 'email', 'email', email_value)), '[]'::json)
                 FROM jsonb_array_elements_text(cc::jsonb) AS email_value
             )::json
             ELSE '[]'::json
        END,
    cci = CASE
              WHEN cci::text ~ '^\[("[^"]*",?\s*)*\]$'
                  THEN (
                  SELECT COALESCE(json_agg(json_build_object('type', 'email', 'email', email_value)), '[]'::json)
                  FROM jsonb_array_elements_text(cci::jsonb) AS email_value
              )::json
              ELSE '[]'::json
        END
WHERE
    recipients::text ~ '^\[("[^"]*",?\s*)*\]$';

