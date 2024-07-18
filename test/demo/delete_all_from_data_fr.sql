-- Begin transaction
BEGIN;

-- Truncate tables
TRUNCATE TABLE acknowledgement_receipts CASCADE;
TRUNCATE TABLE actions CASCADE;
TRUNCATE TABLE actions_categories CASCADE;
TRUNCATE TABLE actions_groupbaskets CASCADE;
TRUNCATE TABLE address_sectors CASCADE;
TRUNCATE TABLE adr_attachments CASCADE;
TRUNCATE TABLE adr_letterbox CASCADE;
TRUNCATE TABLE attachment_types CASCADE;
TRUNCATE TABLE basket_persistent_mode CASCADE;
TRUNCATE TABLE baskets CASCADE;
TRUNCATE TABLE blacklist CASCADE;
TRUNCATE TABLE configurations CASCADE;
TRUNCATE TABLE contacts CASCADE;
TRUNCATE TABLE contacts_civilities CASCADE;
TRUNCATE TABLE contacts_custom_fields_list CASCADE;
TRUNCATE TABLE contacts_filling CASCADE;
TRUNCATE TABLE contacts_groups CASCADE;
TRUNCATE TABLE contacts_groups_lists CASCADE;
TRUNCATE TABLE contacts_parameters CASCADE;
TRUNCATE TABLE convert_stack CASCADE;
TRUNCATE TABLE custom_fields CASCADE;
TRUNCATE TABLE difflist_types CASCADE;
TRUNCATE TABLE docserver_types CASCADE;
TRUNCATE TABLE docservers CASCADE;
TRUNCATE TABLE doctypes CASCADE;
TRUNCATE TABLE doctypes_first_level CASCADE;
TRUNCATE TABLE doctypes_indexes CASCADE;
TRUNCATE TABLE doctypes_second_level CASCADE;
TRUNCATE TABLE emails CASCADE;
TRUNCATE TABLE entities CASCADE;
TRUNCATE TABLE entities_folders CASCADE;
TRUNCATE TABLE exports_templates CASCADE;
TRUNCATE TABLE folders CASCADE;
TRUNCATE TABLE groupbasket CASCADE;
TRUNCATE TABLE groupbasket_redirect CASCADE;
TRUNCATE TABLE history CASCADE;
TRUNCATE TABLE history_batch CASCADE;
TRUNCATE TABLE indexing_models CASCADE;
TRUNCATE TABLE indexing_models_fields CASCADE;
TRUNCATE TABLE lc_cycle_steps CASCADE;
TRUNCATE TABLE lc_cycles CASCADE;
TRUNCATE TABLE lc_policies CASCADE;
TRUNCATE TABLE lc_stack CASCADE;
TRUNCATE TABLE list_templates CASCADE;
TRUNCATE TABLE list_templates_items CASCADE;
TRUNCATE TABLE listinstance CASCADE;
TRUNCATE TABLE listinstance_history CASCADE;
TRUNCATE TABLE listinstance_history_details CASCADE;
TRUNCATE TABLE message_exchange CASCADE;
TRUNCATE TABLE note_entities CASCADE;
TRUNCATE TABLE notes CASCADE;
TRUNCATE TABLE notif_email_stack CASCADE;
TRUNCATE TABLE notif_event_stack CASCADE;
TRUNCATE TABLE notifications CASCADE;
TRUNCATE TABLE parameters CASCADE;
TRUNCATE TABLE password_history CASCADE;
TRUNCATE TABLE password_rules CASCADE;
TRUNCATE TABLE priorities CASCADE;
TRUNCATE TABLE redirected_baskets CASCADE;
TRUNCATE TABLE res_attachments CASCADE;
TRUNCATE TABLE res_letterbox CASCADE;
TRUNCATE TABLE res_mark_as_read CASCADE;
TRUNCATE TABLE resource_contacts CASCADE;
TRUNCATE TABLE resources_folders CASCADE;
TRUNCATE TABLE resources_tags CASCADE;
TRUNCATE TABLE search_templates CASCADE;
TRUNCATE TABLE shipping_templates CASCADE;
TRUNCATE TABLE shippings CASCADE;
TRUNCATE TABLE status CASCADE;
TRUNCATE TABLE status_images CASCADE;
TRUNCATE TABLE tags CASCADE;
TRUNCATE TABLE templates CASCADE;
TRUNCATE TABLE templates_association CASCADE;
TRUNCATE TABLE tiles CASCADE;
TRUNCATE TABLE unit_identifier CASCADE;
TRUNCATE TABLE user_signatures CASCADE;
TRUNCATE TABLE usergroup_content CASCADE;
TRUNCATE TABLE usergroups CASCADE;
TRUNCATE TABLE usergroups_services CASCADE;
TRUNCATE TABLE users CASCADE;
TRUNCATE TABLE users_baskets_preferences CASCADE;
TRUNCATE TABLE users_email_signatures CASCADE;
TRUNCATE TABLE users_entities CASCADE;
TRUNCATE TABLE users_followed_resources CASCADE;
TRUNCATE TABLE users_pinned_folders CASCADE;
TRUNCATE TABLE registered_mail_issuing_sites CASCADE;
TRUNCATE TABLE registered_mail_issuing_sites_entities CASCADE;
TRUNCATE TABLE registered_mail_number_range CASCADE;
TRUNCATE TABLE difflist_roles CASCADE;
TRUNCATE TABLE "security" CASCADE;
TRUNCATE TABLE indexing_models_entities CASCADE;

-- Reset sequences to start from 1 again
DO $$ DECLARE
seq_name TEXT;
BEGIN
FOR seq_name IN
SELECT sequence_name FROM information_schema.sequences
WHERE sequence_schema = 'public'
    LOOP
        EXECUTE 'ALTER SEQUENCE ' || quote_ident(seq_name) || ' RESTART WITH 1;';
END LOOP;
END $$;

-- Commit transaction
COMMIT;
