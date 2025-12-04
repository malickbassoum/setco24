-- *************************************************************************--
--                                                                          --
--                                                                          --
-- Model migration script - 24.4.0 to 24.5.0                            --
--                                                                          --
--                                                                          --
-- *************************************************************************--
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date)
VALUES ('canUpdateProfile', 'Possibilité de modifier les informations de son profil (0 = interdit, 1 = autorisé)', NULL, 1, NULL)
    ON CONFLICT (id) DO NOTHING;
