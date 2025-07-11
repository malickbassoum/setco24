-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.5.0 to 24.6.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--

ALTER TABLE shippings DROP COLUMN IF EXISTS maileva_template_id;
ALTER TABLE shippings ADD COLUMN maileva_template_id integer DEFAULT NULL;
