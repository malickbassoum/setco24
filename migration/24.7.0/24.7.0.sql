-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.6.0 to 24.7.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--

INSERT INTO configurations (privilege, value) VALUES ('admin_goodflag', '{}') ON CONFLICT (id) DO NOTHING;