-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.7.0 to 24.8.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
--DATABASE_BACKUP|attachment_types

ALTER TABLE attachment_types DROP COLUMN IF EXISTS in_signatory_book_default;
ALTER TABLE attachment_types ADD COLUMN in_signatory_book_default boolean DEFAULT FALSE NOT NULL;

UPDATE attachment_types SET in_signatory_book_default = true WHERE signable = true;
