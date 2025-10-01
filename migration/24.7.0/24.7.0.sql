-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.6.0 to 24.7.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|contacts|contacts_parameters|configurations

-- Ajout de la nouvelle colonne is_confidential si elle n'existe pas
ALTER TABLE contacts DROP COLUMN IF EXISTS is_confidential;
ALTER TABLE contacts ADD COLUMN is_confidential BOOLEAN NOT NULL DEFAULT false;

-- Migration des données AVANT de supprimer hidden_fields
-- Vérification que la colonne existe
DO $$
    BEGIN
        IF EXISTS (SELECT 1 FROM information_schema.columns
                   WHERE table_name = 'contacts' AND column_name = 'hidden_fields') THEN
            UPDATE contacts SET is_confidential = true
            WHERE hidden_fields IS NOT NULL
              AND hidden_fields::text != '[]'
              AND hidden_fields::text != '{}';
        END IF;
    END $$;

-- Suppression de hidden_fields
ALTER TABLE contacts DROP COLUMN IF EXISTS hidden_fields;

-- MAJ de contacts_parameters
ALTER TABLE contacts_parameters DROP COLUMN IF EXISTS confidential;
ALTER TABLE contacts_parameters ADD COLUMN confidential BOOLEAN NOT NULL DEFAULT false;

-- Mise à jour des paramètres confidentiels par défaut
UPDATE contacts_parameters
SET confidential = true
WHERE identifier IN (
    'addressNumber',
    'addressTown',
    'addressPostcode',
    'addressStreet',
    'email',
    'addressCountry',
    'phone',
    'addressAdditional1',
    'addressAdditional2'
);

INSERT INTO configurations (privilege, value) VALUES ('admin_goodflag', '{}') ON CONFLICT (id) DO NOTHING;
