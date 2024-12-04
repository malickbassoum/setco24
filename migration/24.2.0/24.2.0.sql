
-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.1.0 to 24.2.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--

ALTER TABLE users DROP COLUMN IF EXISTS signature_substitutes;
ALTER TABLE users ADD COLUMN signature_substitutes jsonb DEFAULT '[]';