------------
-- DATA SAMPLE 24
-- (Launch the application to update data to the last tag)
------------
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (3, '', 'Retourner au service Courrier', 'RET', 'N', 'confirm_status', 'confirmAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (5, '', 'Remettre en traitement', 'COU', 'N', 'confirm_status', 'confirmAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (6, '', 'Supprimer le courrier', 'DEL', 'N', 'confirm_status', 'confirmAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (19, '', 'Traiter courrier', 'COU', 'N', 'confirm_status', 'confirmAction', 'N', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (20, '', 'Cloturer', 'END', 'N', 'close_mail', 'closeMailAction', 'Y', '{"requiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (37, '', 'Donner un avis', '_NOSTATUS_', 'N', 'avis_workflow_simple', 'giveOpinionParallelAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (114, '', 'Marquer comme lu', '', 'N', 'mark_as_read', 'resMarkAsReadAction', 'N', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (400, '', 'Envoyer un AR', '_NOSTATUS_', 'N', 'send_attachments_to_contact', 'createAcknowledgementReceiptsAction', 'Y', '{"mode": "manual"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (421, '', 'Retourner au Service Courrier', 'RET', 'N', 'confirm_status', 'confirmAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (500, '', 'Transférer au système d''archivage', 'SEND_SEDA', 'N', 'export_seda', 'sendToRecordManagementAction', 'Y', '{"errorStatus": "END", "successStatus": "SEND_SEDA"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (501, '', 'Valider la réception du courrier par le système d''archivage', 'ACK_SEDA', 'N', 'check_acknowledgment', 'checkAcknowledgmentRecordManagementAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (502, '', 'Valider l''archivage du courrier', 'REPLY_SEDA', 'N', 'check_reply', 'checkReplyRecordManagementAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (529, '', 'Envoyer un pli postal Maileva', '_NOSTATUS_', 'N', 'send_shipping', 'sendShippingAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (530, '', 'Générer à nouveau les accusés de réception pour impression', '_NOSTATUS_', 'N', 'create_acknowledgement_receipt', 'createAcknowledgementReceiptsAction', 'Y', '{"mode": "both"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (4, '', 'Enregistrer les modifications', '_NOSTATUS_', 'N', 'no_confirm_status', 'noConfirmAction', 'N', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (36, '', 'Envoyer pour avis simultané', 'EAVIS', 'N', 'send_docs_to_recommendation', 'sendToParallelOpinion', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (538, '', 'Soumettre à l''instruction Cabinet', 'VAL_CAB', 'N', 'confirm_status', 'confirmAction', 'Y', '{"fillRequiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (540, '', 'Soumettre à l''instruction Maire', 'VAL_MAIRE', 'N', 'confirm_status', 'confirmAction', 'Y', '{"fillRequiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (22, '', 'Distribuer dans les services', 'NEW', 'N', 'confirm_status', 'confirmAction', 'Y', '{"fillRequiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (543, '', 'Affecter à un utilisateur', 'COU', 'N', 'confirm_status', 'confirmAction', 'Y', '{"fillRequiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (539, 'redirect', 'Soumettre à l''instruction Cabinet', 'VAL_CAB', 'N', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": true, "keepDestForRedirection": false, "keepOtherRoleForRedirection": true}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (541, 'redirect', 'Soumettre à l''instruction Maire', 'VAL_MAIRE', 'N', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": true, "keepDestForRedirection": false, "keepOtherRoleForRedirection": true}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (545, '', 'Enregistrer le courrier', 'COU', 'N', 'confirm_status', 'confirmAction', 'Y', '{"fillRequiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (542, 'redirect', 'Distribuer dans les services', 'NEW', 'N', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": true, "keepDestForRedirection": false, "keepOtherRoleForRedirection": true}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (527, '', 'Envoyer vers un parapheur externe ', 'ATT_MP', 'N', 'sendToExternalSignatureBook', 'sendExternalSignatoryBookAction', 'Y', '{"errorStatus": "END", "successStatus": "ESIG"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (548, '', 'Envoyer pour avis séquentiel', 'EAVIS_SEQ', 'N', 'send_to_avis', 'sendToOpinionCircuitAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (420, '', 'Classer sans suite', 'SSUITE', 'N', 'close_mail', 'closeMailAction', 'Y', '{"requiredFields": []}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (416, '', 'Valider et poursuivre le circuit', '_NOSTATUS_', 'N', 'visa_workflow', 'continueVisaCircuitAction', 'Y', '{"errorStatus": "END", "successStatus": "_NOSTATUS_"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (549, '', 'Donner un avis séquentiel', '_NOSTATUS_', 'N', 'avis_workflow', 'continueOpinionCircuitAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (407, '', 'Renvoyer au rédacteur pour correction', 'REJ_SIGN', 'N', 'rejection_visa_redactor', 'resetVisaAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (408, '', 'Refuser le visa et remonter le circuit', '_NOSTATUS_', 'N', 'rejection_visa_previous', 'rejectVisaBackToPreviousAction', 'Y', '{}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (410, '', 'Envoyer la réponse signée', 'EENV', 'N', 'visa_workflow', 'continueVisaCircuitAction', 'Y', '{"successStatus": "EENV"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (528, '', 'Générer les accusés de réception', '_NOSTATUS_', 'N', 'create_acknowledgement_receipt', 'createAcknowledgementReceiptsAction', 'Y', '{"mode": "both"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (414, '', 'Envoyer pour visa signature', '_NOSTATUS_', 'N', 'send_to_visa', 'sendSignatureBookAction', 'Y', '{"errorStatus": "_NOSTATUS_", "successStatus": "EVIS"}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (544, 'redirect', 'Affecter à un utilisateur', 'COU', 'N', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": true, "keepDestForRedirection": false, "keepOtherRoleForRedirection": true}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (546, 'redirect', 'M''affecter le courrier', 'COU', 'N', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": true, "keepDestForRedirection": false, "keepOtherRoleForRedirection": true}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (1, 'redirect', 'Rediriger', '_NOSTATUS_', 'Y', 'redirect', 'redirectAction', 'Y', '{"keepCopyForRedirection": false, "keepDestForRedirection:": false, "keepOtherRoleForRedirection": false}');
INSERT INTO actions (id, keyword, label_action, id_status, is_system, action_page, component, history, parameters) VALUES (550, '', 'Demander l''impression pour signature', '_NOSTATUS_', 'N', 'visa_workflow', 'continueVisaCircuitAction', 'Y', '{"successStatus": "IMP"}');


INSERT INTO actions_categories (action_id, category_id) VALUES (20, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (20, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (20, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (20, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (543, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (543, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (543, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (543, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (414, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (414, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (414, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (414, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (544, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (544, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (544, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (544, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (544, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (546, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (530, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (530, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (530, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (530, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (530, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (4, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (4, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (4, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (4, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (4, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (546, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (546, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (546, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (546, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (538, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (538, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (538, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (538, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (538, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (543, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (540, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (540, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (540, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (540, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (540, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (545, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (545, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (545, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (545, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (545, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (548, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (548, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (548, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (548, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (548, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (36, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (36, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (36, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (36, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (36, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (527, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (527, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (527, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (527, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (527, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (420, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (539, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (539, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (539, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (539, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (539, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (541, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (541, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (541, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (541, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (541, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (420, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (420, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (420, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (420, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (549, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (549, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (549, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (549, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (549, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (22, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (22, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (22, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (22, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (542, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (542, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (542, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (542, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (542, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (410, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (410, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (410, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (410, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (410, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (1, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (1, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (1, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (1, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (1, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (550, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (550, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (550, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (550, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (550, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (528, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (528, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (528, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (528, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (528, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (416, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (416, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (416, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (416, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (416, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (407, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (407, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (407, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (407, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (407, 'registeredMail');
INSERT INTO actions_categories (action_id, category_id) VALUES (408, 'incoming');
INSERT INTO actions_categories (action_id, category_id) VALUES (408, 'outgoing');
INSERT INTO actions_categories (action_id, category_id) VALUES (408, 'internal');
INSERT INTO actions_categories (action_id, category_id) VALUES (408, 'ged_doc');
INSERT INTO actions_categories (action_id, category_id) VALUES (408, 'registeredMail');


INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (544, '', 'ENCADREMENT', 'Basket_NewMyEntities', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (528, '', 'ENCADREMENT', 'Basket_NewMyEntities', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (421, '', 'ENCADREMENT', 'Basket_NewMyEntities', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (544, '', 'RESPONSABLE', 'Basket_NewMyEntities', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (528, '', 'RESPONSABLE', 'Basket_NewMyEntities', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (421, '', 'RESPONSABLE', 'Basket_NewMyEntities', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (544, '', 'ENCADREMENT', 'Basket_MyEntities', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (20, '', 'AGENT', 'Basket_Imp', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (529, '', 'AGENT', 'Basket_Imp', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (544, '', 'RESPONSABLE', 'Basket_MyEntities', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (542, '', 'COURRIER', 'Basket_OutlookMails', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (539, '', 'COURRIER', 'Basket_OutlookMails', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (542, '', 'COURRIER', 'Basket_Ret', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (539, '', 'COURRIER', 'Basket_Ret', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (19, '', 'RESPONSABLE', 'ValidAnswerBasket', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (541, '', 'COURRIER', 'Basket_Ret', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (544, '', 'RESPONSABLE', 'Basket_COU', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (420, '', 'RESPONSABLE', 'Basket_COU', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (36, '', 'RESPONSABLE', 'Basket_COU', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (414, '', 'RESPONSABLE', 'Basket_COU', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (528, '', 'RESPONSABLE', 'Basket_COU', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (420, '', 'AGENT', 'Basket_CouMyEntities', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (546, '', 'AGENT', 'Basket_CouMyEntities', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'AGENT', 'Basket_ParaphSuivi', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'RESPONSABLE', 'Basket_ParaphSuivi', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (420, '', 'AGENT', 'Basket_ParaphRet', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (36, '', 'AGENT', 'Basket_ParaphRet', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (414, '', 'AGENT', 'Basket_ParaphRet', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (420, '', 'RESPONSABLE', 'Basket_ParaphRet', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (19, '', 'CABINET', 'SuiviBasket', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (36, '', 'RESPONSABLE', 'Basket_ParaphRet', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (414, '', 'RESPONSABLE', 'Basket_ParaphRet', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (542, '', 'CABINET', 'Basket_ValCab', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'CABINET', 'Basket_ValCab', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (541, '', 'CABINET', 'Basket_ValCab', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'RESPONSABLE', 'Basket_ParaphVisaSign', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (408, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND sequence > 0
)', 'ELU', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (407, '', 'ELU', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (416, '', 'ELU', 'Basket_Paraf', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (408, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND sequence > 0
)', 'RESPONSABLE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (407, '', 'RESPONSABLE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (416, '', 'RESPONSABLE', 'Basket_Paraf', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (37, '', 'AGENT', 'Basket_AvisP_COU', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (408, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND sequence > 0
)', 'ENCADREMENT', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (407, '', 'ENCADREMENT', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (416, '', 'ENCADREMENT', 'Basket_Paraf', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (408, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND sequence > 0
)', 'MAIRE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (407, '', 'MAIRE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (416, '', 'MAIRE', 'Basket_Paraf', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (20, '', 'RESPONSABLE', 'Basket_Imp', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (529, '', 'RESPONSABLE', 'Basket_Imp', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (420, '', 'AGENT', 'Basket_COU', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (36, '', 'AGENT', 'Basket_COU', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (414, '', 'AGENT', 'Basket_COU', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (528, '', 'AGENT', 'Basket_COU', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (542, '', 'MAIRE', 'Basket_ValMaire', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (421, '', 'MAIRE', 'Basket_ValMaire', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (5, '', 'RESPONSABLE', 'Basket_AvisP_ATT', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (37, '', 'RESPONSABLE', 'Basket_AvisP_COU', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (542, '', 'COURRIER', 'Basket_Qualif', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (539, '', 'COURRIER', 'Basket_Qualif', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (541, '', 'COURRIER', 'Basket_Qualif', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (500, '', 'ARCHIVISTE', 'Basket_Archive', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (502, '', 'ARCHIVISTE', 'Basket_Archive', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (501, '', 'ARCHIVISTE', 'Basket_Archive', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (5, '', 'AGENT', 'Basket_AvisP_ATT', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'AGENT', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'DIRECTEUR', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'CABINET', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'MAIRE', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'RESPONSABLE', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'ENCADREMENT', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (3, '', 'ELU', 'Basket_CopieRecherche', 'Y', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (114, '', 'AGENT', 'Basket_Copie', 'Y', 'N', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (114, '', 'ELU', 'Basket_Copie', 'Y', 'N', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (114, '', 'RESPONSABLE', 'Basket_Copie', 'Y', 'N', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (20, '', 'AGENT', 'Basket_Env', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (529, '', 'AGENT', 'Basket_Env', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (20, '', 'RESPONSABLE', 'Basket_Env', 'N', 'Y', 'Y', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (529, '', 'RESPONSABLE', 'Basket_Env', 'Y', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (410, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND item_mode = ''sign''
)', 'ELU', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (410, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND item_mode = ''sign''
)', 'ENCADREMENT', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (410, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND item_mode = ''sign''
)', 'MAIRE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (410, 'res_id in (
SELECT res_id
FROM listinstance
WHERE difflist_type=''VISA_CIRCUIT''
AND item_id = @user_id
AND process_date is null
AND item_mode = ''sign''
)', 'RESPONSABLE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (550, 'res_id in (
SELECT res_id FROM listinstance li
WHERE res_view_letterbox.res_id = li.res_id
AND difflist_type = ''VISA_CIRCUIT''
AND process_date ISNULL
AND item_mode = ''visa''
GROUP BY res_id
HAVING count(res_id) = 1
)', 'ELU', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (550, 'res_id in (
SELECT res_id FROM listinstance li
WHERE res_view_letterbox.res_id = li.res_id
AND difflist_type = ''VISA_CIRCUIT''
AND process_date ISNULL
AND item_mode = ''visa''
GROUP BY res_id
HAVING count(res_id) = 1
)', 'ENCADREMENT', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (550, 'res_id in (
SELECT res_id FROM listinstance li
WHERE res_view_letterbox.res_id = li.res_id
AND difflist_type = ''VISA_CIRCUIT''
AND process_date ISNULL
AND item_mode = ''visa''
GROUP BY res_id
HAVING count(res_id) = 1
)', 'MAIRE', 'Basket_Paraf', 'N', 'Y', 'N', false);
INSERT INTO actions_groupbaskets (id_action, where_clause, group_id, basket_id, used_in_basketlist, used_in_action_page, default_action_list, absent_users) VALUES (550, 'res_id in (
SELECT res_id FROM listinstance li
WHERE res_view_letterbox.res_id = li.res_id
AND difflist_type = ''VISA_CIRCUIT''
AND process_date ISNULL
AND item_mode = ''visa''
GROUP BY res_id
HAVING count(res_id) = 1
)', 'RESPONSABLE', 'Basket_Paraf', 'N', 'Y', 'N', false);

INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (2, 'response_project', 'Projet de réponse', true, true, true, false, 'R', true, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (3, 'signed_response', 'Réponse signée', false, true, false, true, '', true, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (7, 'summary_sheet', 'Fiche de liaison', false, false, false, false, '', true, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (8, 'acknowledgement_record_management', 'Accusé de réception (Archivage)', false, false, false, false, '', true, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (9, 'reply_record_management', 'Réponse au transfert (Archivage)', false, false, false, false, '', true, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (10, 'shipping_deposit_proof', 'Preuve de dépôt Maileva', false, false, false, false, 'M', false, false, false);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (11, 'shipping_acknowledgement_of_receipt', 'Accusé de réception Maileva', false, false, false, false, 'M', false, false, false);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (4, 'simple_attachment', 'Annexe(s)', true, false, false, false, 'PJ', false, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (5, 'incoming_mail_attachment', 'Pièce jointe capturée', false, false, false, false, '', false, true, true);
INSERT INTO attachment_types (id, type_id, label, visible, email_link, signable, signed_by_default, icon, chrono, version_enabled, new_version_default) VALUES (6, 'outgoing_mail', 'Courrier départ spontané', true, false, true, false, 'DS', true, true, true);


INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (71, 'letterbox_coll', 'Basket_ParaphSuivi', '🔎 Mes courriers en circuit de visa/signature', 'Mes courriers en circulation dans les parapheurs électroniques', 'status in (''ESIG'', ''EVIS'') AND dest_user = @user_id', 'Y', 'Y', 24, '#0000ff', 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (39, 'letterbox_coll', 'Basket_Archive', '📦 Courriers à archiver', 'Courriers arrivés en fin de DUC à envoyer en archive intermédiaire', 'status = ''EXP_SEDA'' OR status = ''END'' OR status = ''SEND_SEDA''', 'Y', 'Y', 34, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (42, 'letterbox_coll', 'Basket_AR_ToSend', 'AR - A envoyer', 'Accusé de réception non envoyés ', 'dest_user = @user_id AND res_id NOT IN(select distinct res_id from acknowledgement_receipts) and status not in (''END'') and category_id = ''incoming''', 'Y', 'Y', 14, '#008000', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (41, 'letterbox_coll', 'Basket_AR_Send', 'AR transmis', 'Accusés de réception géré nominatif en masse : transmis', 'dest_user = @user_id AND ((res_id IN(SELECT distinct res_id FROM acknowledgement_receipts WHERE creation_date is not null AND send_date is not null) and status not in (''END'')) OR res_id IN (SELECT distinct res_id FROM acknowledgement_receipts WHERE creation_date is not null AND send_date is null ))', 'Y', 'Y', 15, '#008000', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (43, 'letterbox_coll', 'Basket_AvisSeq_COU', '💡Avis séquentiel à donner', 'Avis séquentiel à donner', 'status in (''EAVIS_SEQ'')
AND ((res_id, @user_id) IN (
SELECT res_id, item_id
FROM listinstance
WHERE difflist_type = ''AVIS_CIRCUIT''
AND process_date ISNULL
AND res_view_letterbox.res_id = res_id
ORDER BY listinstance_id asc limit 1))', 'Y', 'Y', 19, '#800080', 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (48, 'letterbox_coll', 'Basket_Copie', '🔎 Mes courriers en copie', 'Courriers en copie qui ne sont pas dans un statut de clôture / suppression', '(res_id in (select res_id from listinstance WHERE item_type = ''user_id'' and item_id = @user_id and item_mode = ''cc'') or

 res_id in (select res_id from listinstance WHERE item_type = ''entity_id'' and item_mode = ''cc'' and item_id in (@my_entities_id))) and status not in ( ''DEL'', ''END'', ''SSUITE'') and res_id not in (select res_id from res_mark_as_read WHERE user_id = @user_id)', 'Y', 'Y', 22, '#0000ff', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (40, 'letterbox_coll', 'Basket_clos', 'Courriers clos', 'Courriers clôturés depuis moins de 3 mois', 'status in (''END'') and destination in (@my_entities) and (confidentiality <> ''Y'' OR dest_user = @user_id) and closing_date < now() + ''3 month''', 'Y', 'Y', 32, NULL, 'alt_identifier asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (47, 'letterbox_coll', 'Basket_CopieRecherche', '🔎 Courriers en copie recherche', 'Courrier en copie recherche. Bannette permettant de conserver les courriers dans son périmètre documentaire même "marqué comme lu"', '(res_id in (select res_id from listinstance WHERE item_type = ''user_id'' and item_id = @user_id and item_mode = ''cc'') or res_id in (select res_id from listinstance WHERE item_type = ''entity_id'' and item_mode = ''cc'' and item_id in (@my_entities_id))) ', 'N', 'Y', NULL, '#0000ff', 'alt_identifier asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (45, 'letterbox_coll', 'Basket_AvisSeq_END', '💡Avis séquentiel terminé', 'Avis séquentiel terminé', 'status=''EAVIS_SEQ''
AND dest_user=@user_id
AND ((
SELECT count(res_id)
FROM listinstance
WHERE res_view_letterbox.res_id = res_id
AND difflist_type = ''AVIS_CIRCUIT''
AND process_date is NULL) = 0)', 'Y', 'Y', 21, '#800080', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (57, 'letterbox_coll', 'Basket_Week', '🔎Courriers de la semaine', 'Courrier de la semaine', 'creation_date > now()- interval ''7 days'' And confidentiality != ''Y'' ', 'Y', 'Y', 27, '#0000ff', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (65, 'letterbox_coll', 'Basket_Qualif', '🖨️ Courriers à qualifier', 'Bannette de qualification', 'status=''INIT''', 'Y', 'Y', 1, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (64, 'letterbox_coll', 'Basket_OutlookMails', '@ Courriels importés', 'Bannette des courriels importés par capture de mail', 'status in (''OUT'')', 'Y', 'Y', 1, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (60, 'letterbox_coll', 'Basket_ValMaire', '❓ Mes courriers réservés à valider', 'Courriers réservés à valider par le maire', 'status=''VAL_MAIRE''', 'Y', 'Y', 4, NULL, 'alt_identifier desc', 'Y');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (58, 'letterbox_coll', 'Basket_ImpMyEntities', '✅ Courriers à imprimer pour signature manuscrite de mon entité', 'Courrier revenue visé du parapheur à imprimer pour signature manuscrite de mon entité et sous entité en cascade', 'status = ''IMP'' and destination in (@my_entities) And confidentiality != ''Y'' ', 'Y', 'Y', 29, NULL, 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (50, 'letterbox_coll', 'Basket_Paraf', '🖋️ Mes parapheurs électroniques', 'Courriers à viser ou signer dans mon parapheur', 'status in (''ESIG'', ''EVIS'') AND ((res_id, @user_id) IN (SELECT res_id, item_id FROM listinstance WHERE difflist_type = ''VISA_CIRCUIT'' and process_date IS NULL and res_view_letterbox.res_id = res_id order by listinstance_id asc limit 1))
', 'Y', 'Y', 11, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (54, 'letterbox_coll', 'Basket_Env', '✅  Mes courriers à envoyer', 'Courriers visés/signés prêts à être envoyés dont je suis l''attributaire', 'status=''EENV'' and dest_user = @user_id ', 'Y', 'Y', 12, NULL, 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (61, 'letterbox_coll', 'Basket_LateCOU', '⏱️ Mes courriers en retard', 'Courriers à traiter en retard dont je suis l''attributaire', 'status in (''COU'') and dest_user = @user_id  and (now() > process_limit_date)', 'Y', 'Y', 8, NULL, 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (56, 'letterbox_coll', 'Basket_Imp', '✅ Mes courriers à imprimer pour signature manuscrite', 'Courrier revenue visé du parapheur à imprimer pour signature manuscrite', 'status = ''IMP'' and dest_user = @user_id', 'Y', 'Y', 13, NULL, 'process_limit_date asc', 'Y');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (59, 'letterbox_coll', 'Basket_TypID1202', 'Demandes de voirie', 'Demandes d''''intervention voirie à traiter (clause avec seulement un type de courrier particulier)', 'status in (''NEW'', ''COU'') and dest_user = @user_id and type_id = 1202', 'Y', 'Y', 31, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (51, 'letterbox_coll', 'Basket_AvisP_COU', '💡 Avis à émettre', 'Courriers nécessitant un avis pour lesquels les dates limite de traitement n''est pas dépassée.', 'status in (''EAVIS'') AND res_id IN (SELECT res_id FROM listinstance WHERE item_type = ''user_id'' AND item_id = @user_id AND  item_mode = ''avis'' and process_date is NULL AND now() <= opinion_limit_date)', 'Y', 'Y', 16, '#800080', 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (69, 'letterbox_coll', 'Basket_SSuiteMyEntities', '🔎 Courrier classé sans suite', 'Courrier classé sans suite de mes services', 'Status = ''SSUITE'' AND destination in (@my_entities,@subentities[@my_entities]) AND confidentiality != ''Y'' ', 'Y', 'Y', 33, '#0000ff', 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (52, 'letterbox_coll', 'Basket_COU', '📝 Mes courriers à traiter', 'Bannette de traitement des courriers en cours de traitement pour lesquels je suis l''attributaire / Des courriers en retour d''avis répondu / Des courriers ou la date limite d''avis est dépassée', 'status in (''COU'') and dest_user = @user_id

OR (status in (''EAVIS'') and (res_id IN (SELECT res_id FROM listinstance WHERE item_mode = ''avis'' and difflist_type = ''entity_id'' and process_date is not NULL and res_view_letterbox.res_id = res_id group by res_id) and dest_user = @user_id )

OR now() >= opinion_limit_date) and (status = ''EAVIS'') and dest_user = @user_id', 'Y', 'Y', 9, NULL, 'alt_identifier desc', 'Y');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (53, 'letterbox_coll', 'Basket_MyEntities', '🔎 Courriers de mes entités', 'Bannette de supervision permettant de voir tout les courriers non clôturé à destination de mes entités et sous entités en cascade ', 'destination in (@my_entities, @subentities[@my_entities]) and (status NOT IN (''DEL'',''END'',''SSUITE'')) And confidentiality != ''Y'' ', 'Y', 'Y', 23, '#0000ff', 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (55, 'letterbox_coll', 'Basket_EnvMyEntities', '✅ Courriers à envoyer de mon entité', 'Courriers visés/signés prêts à être envoyés de mes entités et sous entité en cascade', 'status=''EENV'' and destination in (@my_entities) And confidentiality != ''Y'' ', 'Y', 'Y', 28, NULL, 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (46, 'letterbox_coll', 'Basket_Confidentiel', '🕵️ Mes courriers confidentiels', 'Courriers confidentiel dont je suis l''attributaire et qui ne sont pas dans un statut de clôture, visa, avis', 'dest_user = @user_id And confidentiality != ''N'' AND status not in ( ''DEL'', ''END'', ''SSUITE'', ''EVIS'',''ESIG'', ''EAVIS'')', 'Y', 'Y', 30, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (63, 'letterbox_coll', 'Basket_M2M', 'Plis extérieurs Maarch', 'Plis numériques à qualifier', 'status = ''NUMQUAL''', 'Y', 'Y', 2, NULL, 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (62, 'letterbox_coll', 'Basket_NewMyEntities', '📩 Nouveaux courriers', 'Nouveau courrier à affecter à destination de mes entités et sous entité en cascade', 'Status = ''NEW'' AND DESTINATION in (@my_entities,@immediate_children[@my_entities]) AND confidentiality != ''Y'' ', 'Y', 'Y', 6, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (68, 'letterbox_coll', 'Basket_Ret', '❌ Retours Courrier', 'Courriers retournés au opérateur de numérisation', 'STATUS=''RET''', 'Y', 'Y', 3, NULL, 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (74, 'letterbox_coll', 'Basket_ParaphVisaSign', '🔎 Mes courriers visés / signés', 'Bannette de visualisation des documents que j''ai visé / signé ', 'status in (''ESIG'', ''EVIS'',''EENV'') AND ((res_id, @user_id) IN (SELECT res_id, item_id FROM listinstance WHERE difflist_type = ''VISA_CIRCUIT'' and process_date IS NOT NULL ))', 'Y', 'Y', 25, '#0000ff', 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (70, 'letterbox_coll', 'Basket_ParaphRet', '❌ Mes courriers refusés en parapheur', 'Courriers envoyés en parapheur rejetés', 'status in (''REJ_SIGN'') AND dest_user = @user_id', 'Y', 'Y', 10, '#ff0000', 'process_limit_date asc', 'Y');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (73, 'letterbox_coll', 'Basket_ValCab', '❓Mes courriers réservés à valider', 'Courriers réservés à valider au cabinet', 'status=''VAL_CAB''', 'Y', 'Y', 5, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (49, 'letterbox_coll', 'Basket_CouMyEntities', '📝 Courriers à traiter de mes entités', 'Courrier à traiter à destination de mes entités. Courrier revenu de circuit d''avis parallèle. Courrier dont la date limite d''avis est dépassé', 'status in (''COU'',''NEW'') and destination in (@my_entities) And confidentiality != ''Y''

OR (status in (''EAVIS'') and (res_id IN (SELECT res_id FROM listinstance WHERE item_mode = ''avis'' and difflist_type = ''entity_id'' and process_date is not NULL and res_view_letterbox.res_id = res_id group by res_id) and destination in (@my_entities)) And confidentiality != ''Y''

OR now() >= opinion_limit_date) and (status = ''EAVIS'') and destination in (@my_entities) And confidentiality != ''Y'' ', 'Y', 'Y', 7, NULL, 'alt_identifier desc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (66, 'letterbox_coll', 'Basket_AvisP_ATT', '💡Avis en attente de réponse', 'Courriers en attente d''avis', 'status=''EAVIS'' and (dest_user = @user_id) and res_id NOT IN (SELECT res_id FROM listinstance WHERE item_mode = ''avis'' and difflist_type = ''entity_id'' and process_date is not NULL and res_view_letterbox.res_id = res_id group by res_id) AND res_id IN (SELECT res_id FROM listinstance WHERE item_mode = ''avis'' and difflist_type = ''entity_id'' and process_date is NULL and now() <= opinion_limit_date and res_view_letterbox.res_id = res_id group by res_id) ', 'Y', 'Y', 17, '#800080', 'alt_identifier asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (67, 'letterbox_coll', 'Basket_AvisP_END', '💡Avis retours partiels', 'Courriers avec avis reçus', 'status=''EAVIS'' and (dest_user = @user_id) and res_id IN (SELECT res_id FROM listinstance WHERE item_mode = ''avis'' and difflist_type = ''entity_id'' and process_date is not NULL and res_view_letterbox.res_id = res_id group by res_id) ', 'Y', 'Y', 18, '#800040', 'process_limit_date asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (44, 'letterbox_coll', 'Basket_AvisSeq_ATT', '💡Avis séquentiel en cours', 'Avis séquentiel en cours', 'status=''EAVIS_SEQ''
AND dest_user=@user_id
AND ((
SELECT count(res_id)
FROM listinstance
WHERE res_view_letterbox.res_id = res_id
AND difflist_type = ''AVIS_CIRCUIT''
AND process_date is NULL) != 0)', 'Y', 'Y', 20, '#800080', 'res_id asc', 'N');
INSERT INTO baskets (id, coll_id, basket_id, basket_name, basket_desc, basket_clause, is_visible, enabled, basket_order, color, basket_res_order, flag_notif) VALUES (72, 'letterbox_coll', 'Basket_ParaphSuiviMyEntities', '🔎 Courriers en circuit de visa/signature de mon entité', 'Courriers en circulation dans les parapheurs électroniques dont mon entité et mes sous entités en cascade sont initiatrice ', 'status in (''ESIG'', ''EVIS'') and destination in (@my_entities) And confidentiality != ''Y'' ', 'Y', 'Y', 26, '#0000ff', 'process_limit_date asc', 'N');


INSERT INTO configurations (id, privilege, value) VALUES (2, 'admin_search', '{"listEvent": {"defaultTab": "dashboard"}, "listDisplay": {"subInfos": [{"icon": "fa-traffic-light", "value": "getPriority", "cssClasses": ["align_leftData"]}, {"icon": "fa-calendar", "value": "getCreationAndProcessLimitDates", "cssClasses": ["align_leftData"]}, {"icon": "fa-sitemap", "value": "getAssignee", "cssClasses": ["align_leftData"]}, {"icon": "fa-suitcase", "value": "getDoctype", "cssClasses": ["align_leftData"]}, {"icon": "fa-user", "value": "getRecipients", "cssClasses": ["align_leftData"]}, {"icon": "fa-book", "value": "getSenders", "cssClasses": ["align_leftData"]}], "templateColumns": 6}}');
INSERT INTO configurations (id, privilege, value) VALUES (3, 'admin_sso', '{"url": "", "mapping": [{"ssoId": "", "maarchId": "login"}]}');
INSERT INTO configurations (id, privilege, value) VALUES (5, 'admin_parameters_watermark', '{"font": "helvetica", "posX": 30, "posY": 35, "size": 10, "text": "Copie conforme de [alt_identifier] le [date_now] [hour_now]", "angle": 0, "color": [20, 192, 30], "enabled": true, "opacity": 0.5}');
INSERT INTO configurations (id, privilege, value) VALUES (6, 'admin_shippings', '{"uri": "", "authUri": "", "enabled": false}');
INSERT INTO configurations (id, privilege, value) VALUES (7, 'admin_addin_outlook', '{"typeId": 1203, "statusId": 42, "indexingModelId": 8, "attachmentTypeId": 5}');
INSERT INTO configurations (id, privilege, value) VALUES (8, 'admin_organization_email_signatures', '{"signatures": [{"label": "Signature Organisation", "content": "<div><span><span><strong>[user.firstname] </strong></span></span><span>[user.lastname]</span></div>\\n<div><span><span><span><span><strong>[userPrimaryEntity.entity_label]</strong></span></span></span></span></div>\\n<div><span>[user.phone]</span></div>\\n<div><span><span>[userPrimaryEntity.address_number] [userPrimaryEntity.address_street], [userPrimaryEntity.address_postcode] [userPrimaryEntity.address_town]</span></span></div>\\n<div>&nbsp;</div>"}]}');
INSERT INTO configurations (id, privilege, value) VALUES (9, 'admin_export_seda', '{}');
INSERT INTO configurations (id, privilege, value) VALUES (10, 'admin_mercure', '{"mws": {"url": "", "login": "", "password": "", "tokenMws": "", "loginMaarch": "", "passwordMaarch": ""}, "enabledLad": true, "mwsLadPriority": false}');
INSERT INTO configurations (id, privilege, value) VALUES (4, 'admin_document_editors', '{"java": [], "default": "", "onlyoffice": {"ssl": true, "uri": "onlyoffice7.maarchcourrier.com", "port": "443", "token": "", "authorizationHeader": "Authorization"}}');
INSERT INTO configurations (id, privilege, value) VALUES (1, 'admin_email_server', '{"auth": true, "from": "test.maarch.courrier@maarch.org", "host": "smtp-relay.sendinblue.com", "port": 587, "type": "smtp", "user": "communication@xelians.fr", "online": true, "secure": "tls", "charset": "utf-8", "password": "CXCn4qLDf9IQiFYCyOU409irRWWpTUGQos9UN22A/g6nciNe3rP/yNVb4gd5ddLcKVkZ3esrVizKNifSOCxxCyMVT3aYVM720yaTMFmhZItJ3Ekl2S17xFvYwSSaQkUhA30OWJTviRrxlw=="}');


INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (1, 1, 'Jean-Louis', 'ERCOLANI', 'MAARCH', '', 'Directeur Général', '11', 'Boulevard du Sud-Est', '', '', '99000', 'MAARCH LES BAINS', 'France', 'dev.maarch@maarch.org', '', NULL, 'Editeur du logiciel libre Maarch', 21, '2015-04-24 12:43:54.97424', '2016-07-25 16:28:38.498185', true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (4, 1, 'Nicolas', 'MARTIN', 'Préfecture de Maarch Les Bains', NULL, NULL, '13', 'RUE LA PREFECTURE', NULL, NULL, '99000', 'MAARCH LES BAINS', NULL, NULL, NULL, '{"url": "https://cchaplin:maarch@demo.maarchcourrier.com"}', NULL, 21, '2018-04-18 12:43:54.97424', '2020-03-24 15:06:58.16582', true, NULL, '{"m2m": "45239273100025/COU"}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (5, 2, 'Brigitte', 'BERGER', 'ACME', '', 'Directrice Générale', '25', 'PLACE DES MIMOSAS', NULL, '', '99000', 'MAARCH LES BAINS', 'FRANCE', 'dev.maarch@maarch.org', '', NULL, 'Archivage et Conservation des Mémoires Electroniques', 21, '2015-04-24 12:43:54.97424', '2016-07-25 16:28:38.498185', true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (6, 1, 'Bernard', 'PASCONTENT', '', '', '', '25', 'route de Pampelone', NULL, '', '99000', 'MAARCH-LES-BAINS', '', 'bernard.pascontent@gmail.com', '06 08 09 07 55', NULL, '', 21, '2019-03-20 13:59:09.23436', NULL, true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (7, 1, 'Jacques', 'DUPONT', '', '', '', '1', 'rue du Peuplier', NULL, '', '92000', 'NANTERRE', '', '', '', NULL, '', 21, '2019-03-20 13:59:09.23436', NULL, true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (8, 1, 'Pierre', 'BRUNEL', '', '', '', '5', 'allée des Pommiers', NULL, '', '99000', 'MAARCH-LES-BAINS', '', 'dev.maarch@maarch.org', '06 08 09 07 55', NULL, '', 21, '2019-03-20 13:59:09.23436', NULL, true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (9, 1, 'Eric', 'MACKIN', '', '', '', '13', 'rue du Square Carré', NULL, '', '99000', 'MAARCH-LES-BAINS', '', '', '06 11 12 13 14', NULL, '', 21, '2019-03-20 13:59:09.23436', NULL, true, '{}', '{}', NULL, false);
INSERT INTO contacts (id, civility, firstname, lastname, company, department, function, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, phone, communication_means, notes, creator, creation_date, modification_date, enabled, custom_fields, external_id, sector, lad_indexation) VALUES (11, 1, 'Martin Donald', 'PELLE', '', '', '', '17', 'rue de la Demande', NULL, '', '99000', 'MAARCH-LES-BAINS', '', 'dev.maarch@maarch.org', '01 23 24 21 22', NULL, '', 21, '2019-03-20 13:59:09.23436', NULL, true, '{}', '{}', NULL, false);


INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (1, 'Monsieur', 'M.');
INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (2, 'Madame', 'Mme');
INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (3, 'Mademoiselle', 'Mlle');
INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (4, 'Messieurs', 'MM.');
INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (5, 'Mesdames', 'Mmes');
INSERT INTO contacts_civilities (id, label, abbreviation) VALUES (6, 'Mesdemoiselles', 'Mlles');


INSERT INTO contacts_filling (id, enable, first_threshold, second_threshold) VALUES (1, true, 33, 66);


INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (1, 'civility', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (2, 'firstname', false, true, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (3, 'lastname', true, true, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (4, 'company', true, false, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (5, 'department', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (6, 'function', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (7, 'addressNumber', false, false, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (8, 'addressStreet', false, true, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (9, 'addressAdditional1', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (10, 'addressAdditional2', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (11, 'addressPostcode', false, true, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (12, 'addressTown', false, true, true, true);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (13, 'addressCountry', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (14, 'email', false, true, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (15, 'phone', false, true, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (16, 'notes', false, false, false, false);
INSERT INTO contacts_parameters (id, identifier, mandatory, filling, searchable, displayable) VALUES (17, 'sector', false, false, false, false);


INSERT INTO custom_fields (id, label, type, mode, "values") VALUES (1, 'Date de fin de contrat', 'date', 'form', '[]');
INSERT INTO custom_fields (id, label, type, mode, "values") VALUES (2, 'Adresse d''intervention', 'banAutocomplete', 'form', '[]');
INSERT INTO custom_fields (id, label, type, mode, "values") VALUES (3, 'Nature', 'select', 'form', '["Courrier simple", "Courriel", "Courrier suivi", "Courrier avec AR", "Fax", "Chronopost", "Fedex", "Courrier AR", "Coursier", "Pli numérique", "Autre"]');
INSERT INTO custom_fields (id, label, type, mode, "values") VALUES (4, 'Référence courrier expéditeur', 'string', 'form', '[]');
INSERT INTO custom_fields (id, label, type, mode, "values") VALUES (5, 'Num recommandé', 'string', 'form', '[]');


INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (1, 'dest', 'Destinataire', false);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (2, 'copy', 'En copie', true);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (3, 'visa', 'Pour visa', false);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (4, 'sign', 'Pour signature', false);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (5, 'avis', 'Pour avis', false);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (6, 'avis_copy', 'En copie (avis)', false);
INSERT INTO difflist_roles (id, role_id, label, keep_in_list_instance) VALUES (7, 'avis_info', 'Pour information (avis)', false);


INSERT INTO difflist_types (difflist_type_id, difflist_type_label, difflist_type_roles, allow_entities, is_system) VALUES ('entity_id', 'Diffusion aux services', 'dest copy avis', 'Y', 'Y');
INSERT INTO difflist_types (difflist_type_id, difflist_type_label, difflist_type_roles, allow_entities, is_system) VALUES ('type_id', 'Diffusion selon le type de document', 'dest copy', 'Y', 'Y');
INSERT INTO difflist_types (difflist_type_id, difflist_type_label, difflist_type_roles, allow_entities, is_system) VALUES ('VISA_CIRCUIT', 'Circuit de visa', 'visa sign ', 'N', 'Y');
INSERT INTO difflist_types (difflist_type_id, difflist_type_label, difflist_type_roles, allow_entities, is_system) VALUES ('AVIS_CIRCUIT', 'Circuit d''avis', 'avis ', 'N', 'Y');


INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('DOC', 'Documents numériques', 'Y', 'SHA512');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('CONVERT', 'Conversions de formats', 'Y', 'SHA256');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('FULLTEXT', 'Plein texte', 'Y', 'SHA256');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('TNL', 'Miniatures', 'Y', 'NONE');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('TEMPLATES', 'Modèles de documents', 'Y', 'NONE');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('ARCHIVETRANSFER', 'Archives numériques', 'Y', 'SHA256');
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('ACKNOWLEDGEMENT_RECEIPTS', 'Accusés de réception', 'Y', NULL);
INSERT INTO docserver_types (docserver_type_id, docserver_type_label, enabled, fingerprint_mode) VALUES ('MIGRATION', 'Sauvegarde des migrations', 'Y', NULL);


INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (1, 'FASTHD_AI', 'DOC', 'Dépôt documentaire issue d''imports de masse', 'Y', false, 50000000000, 1, '/opt/maarch/docservers/ai/', '2011-01-07 13:43:48.696644', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (8, 'FULLTEXT_MLB', 'FULLTEXT', 'Dépôt de l''extraction plein texte des documents numérisés', 'N', false, 50000000000, 0, '/opt/maarch/docservers/fulltext_resources/', '2015-03-16 14:47:49.197164', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (9, 'FULLTEXT_ATTACH', 'FULLTEXT', 'Dépôt de l''extraction plein texte des pièces jointes', 'N', false, 50000000000, 0, '/opt/maarch/docservers/fulltext_attachments/', '2015-03-16 14:47:49.197164', 'attachments_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (11, 'ARCHIVETRANSFER', 'ARCHIVETRANSFER', 'Dépôt des archives numériques', 'N', false, 50000000000, 1, '/opt/maarch/docservers/archive_transfer/', '2017-01-13 14:47:49.197164', 'archive_transfer_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (3, 'FASTHD_ATTACH', 'DOC', 'Dépôt des pièces jointes', 'N', false, 50000000000, 1, '/opt/maarch/docservers/attachments/', '2011-01-13 14:47:49.197164', 'attachments_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (5, 'CONVERT_ATTACH', 'CONVERT', 'Dépôt des formats des pièces jointes', 'N', false, 50000000000, 0, '/opt/maarch/docservers/convert_attachments/', '2015-03-16 14:47:49.197164', 'attachments_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (2, 'FASTHD_MAN', 'DOC', 'Dépôt documentaire de numérisation manuelle', 'N', false, 50000000000, 1290730, '/opt/maarch/docservers/resources/', '2011-01-13 14:47:49.197164', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (4, 'CONVERT_MLB', 'CONVERT', 'Dépôt des formats des documents numérisés', 'N', false, 50000000000, 0, '/opt/maarch/docservers/convert_resources/', '2015-03-16 14:47:49.197164', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (12, 'ACKNOWLEDGEMENT_RECEIPTS', 'ACKNOWLEDGEMENT_RECEIPTS', 'Dépôt des AR', 'N', false, 50000000000, 0, '/opt/maarch/docservers/acknowledgement_receipts/', '2019-04-19 22:22:22.201904', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (14, 'MIGRATION', 'MIGRATION', 'Dépôt de sauvegarde des migrations', 'N', false, 50000000000, 0, '/opt/maarch/docservers/migration/', '2024-06-21 10:59:00.820708', 'migration');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (7, 'TNL_ATTACH', 'TNL', 'Dépôt des maniatures des pièces jointes', 'N', false, 50000000000, 0, '/opt/maarch/docservers/thumbnails_attachments/', '2015-03-16 14:47:49.197164', 'attachments_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (6, 'TNL_MLB', 'TNL', 'Dépôt des maniatures des documents numérisés', 'N', false, 50000000000, 0, '/opt/maarch/docservers/thumbnails_resources/', '2015-03-16 14:47:49.197164', 'letterbox_coll');
INSERT INTO docservers (id, docserver_id, docserver_type_id, device_label, is_readonly, is_encrypted, size_limit_number, actual_size_number, path_template, creation_date, coll_id) VALUES (10, 'TEMPLATES', 'TEMPLATES', 'Dépôt des modèles de documents', 'N', false, 50000000000, 71511, '/opt/maarch/docservers/templates/', '2012-04-01 14:49:05.095119', 'templates');


INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 101, 'Abonnements – documentation – archives', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 30, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 102, 'Convocation', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 103, 'Demande de documents', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 30, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 104, 'Demande de fournitures et matériels', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 105, 'Demande de RDV', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 106, 'Demande de renseignements', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 107, 'Demande mise à jour de fichiers', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 108, 'Demande Multi-Objet', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 109, 'Installation provisoire dans un équipement ville', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 110, 'Invitation', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 111, 'Rapport – Compte-rendu – Bilan', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 112, 'Réservation d''un local communal et scolaire', 'Y', 1, 1, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 201, 'Pétition', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 15, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 202, 'Communication', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 203, 'Politique', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 204, 'Relations et solidarité internationales ', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 205, 'Remerciements et félicitations', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 206, 'Sécurité', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 207, 'Suggestion', 'Y', 1, 2, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 301, 'Culture', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 302, 'Demande scolaire hors inscription et dérogation', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVR');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 303, 'Éducation nationale', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 304, 'Jeunesse', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 305, 'Lycées et collèges', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 306, 'Parentalité', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 307, 'Petite Enfance', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 308, 'Sport', 'Y', 1, 3, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 401, 'Contestation financière', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 402, 'Contrat de prêt', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 403, 'Garantie d''emprunt', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 404, 'Paiement', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 405, 'Quotient familial', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 406, 'Subvention', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 407, 'Facture ou avoir', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 408, 'Proposition financière', 'Y', 1, 4, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 501, 'Hospitalisation d''office', 'Y', 1, 5, 'destruction', 'compta_3_03', NULL, 365, 2, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 502, 'Mise en demeure', 'Y', 1, 5, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 503, 'Plainte', 'Y', 1, 5, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 504, 'Recours contentieux', 'Y', 1, 5, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 505, 'Recours gracieux et réclamations', 'Y', 1, 5, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 601, 'Débits de boisson', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVR');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 602, 'Demande d’État Civil', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 603, 'Élections', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 604, 'Étrangers', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 605, 'Marché', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 606, 'Médaille du travail', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 607, 'Stationnement taxi', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 608, 'Vente au déballage', 'Y', 1, 6, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 701, 'Arrêts de travail et maladie', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 702, 'Assurance du personnel', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 703, 'Candidature', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 704, 'Carrière', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 705, 'Conditions de travail santé', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 706, 'Congés exceptionnels et concours', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 707, 'Formation', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 708, 'Instances RH', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 709, 'Retraite', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 710, 'Stage', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 711, 'Syndicats', 'Y', 1, 7, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 801, 'Aide à domicile', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 802, 'Aide Financière', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 803, 'Animations retraités', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 804, 'Domiciliation', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 805, 'Dossier de logement', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 806, 'Expulsion', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 807, 'Foyer', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 808, 'Obligation alimentaire', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 809, 'RSA', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 810, 'Scolarisation à domicile', 'Y', 1, 8, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 901, 'Aire d''accueil des gens du voyage', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 902, 'Assainissement', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 903, 'Assurance et sinistre', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 904, 'Autorisation d''occupation du domaine public', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVR');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 905, 'Contrat et convention hors marchés publics', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 906, 'Détention de chiens dangereux', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVR');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 907, 'Espaces verts – Environnement – Développement durable', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 908, 'Hygiène et Salubrité', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 909, 'Marchés Publics', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 910, 'Mobiliers urbains', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 911, 'NTIC', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 912, 'Opération d''aménagement', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 913, 'Patrimoine', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 914, 'Problème de voisinage', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 915, 'Propreté', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 916, 'Stationnement et circulation', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 917, 'Transports', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 918, 'Travaux', 'Y', 1, 9, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1001, 'Alignement', 'Y', 1, 10, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1002, 'Avis d''urbanisme', 'Y', 1, 10, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1003, 'Commerces', 'Y', 1, 10, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1004, 'Numérotation', 'Y', 1, 10, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1101, 'Autorisation de buvette', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1102, 'Cimetière', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1103, 'Demande de dérogation scolaire', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1104, 'Inscription à la cantine et activités périscolaires ', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1105, 'Inscription toutes petites sections', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 90, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1106, 'Travaux ERP', 'Y', 1, 11, 'destruction', 'compta_3_03', NULL, 365, 60, 14, 1, 'SVA');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1201, 'Appel téléphonique', 'Y', 1, 12, 'destruction', 'compta_3_03', NULL, 365, 21, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1202, 'Demande intervention voirie', 'Y', 1, 12, 'destruction', 'compta_3_03', NULL, 365, 21, 14, 1, 'NORMAL');
INSERT INTO doctypes (coll_id, type_id, description, enabled, doctypes_first_level_id, doctypes_second_level_id, retention_final_disposition, retention_rule, action_current_use, duration_current_use, process_delay, delay1, delay2, process_mode) VALUES ('', 1203, 'Courriel importé', 'Y', 1, 12, 'destruction', 'compta_3_03', NULL, 365, 21, 14, 1, 'NORMAL');


INSERT INTO doctypes_first_level (doctypes_first_level_id, doctypes_first_level_label, css_style, enabled) VALUES (1, 'COURRIERS', '#000000', 'Y');


INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (1, '01. Correspondances', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (2, '02. Cabinet', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (3, '03. Éducation', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (4, '04. Finances', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (5, '05. Juridique', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (6, '06. Population ', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (7, '07. Ressources Humaines', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (8, '08. Social', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (9, '09. Technique', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (10, '10. Urbanisme', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (11, '11. Silence vaut acceptation', 1, '#000000', 'Y');
INSERT INTO doctypes_second_level (doctypes_second_level_id, doctypes_second_level_label, doctypes_first_level_id, css_style, enabled) VALUES (12, '12. Formulaires', 1, '#000000', 'Y');


INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (1, 'VILLE', 'Ville de Maarch-les-Bains', 'Ville de Maarch-les-Bains', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/VILLE', '', 'Direction', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (2, 'CAB', 'Cabinet du Maire', 'Cabinet du Maire', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/CAB', 'VILLE', 'Direction', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (4, 'DGA', 'Direction Générale Adjointe', 'Direction Générale Adjointe', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/DGA', 'DGS', 'Bureau', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (3, 'DGS', 'Direction Générale des Services', 'Direction Générale des Services', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/DGS', 'VILLE', 'Direction', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (5, 'PCU', 'Pôle Culturel', 'Pôle Culturel', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PCU', 'DGA', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (6, 'PJS', 'Pôle Jeunesse et Sport', 'Pôle Jeunesse et Sport', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PJS', 'DGA', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (7, 'PE', 'Petite enfance', 'Petite enfance', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PE', 'PJS', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (8, 'SP', 'Sport', 'Sport', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/SP', 'PJS', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (9, 'PSO', 'Pôle Social', 'Pôle Social', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PSO', 'DGA', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (10, 'PTE', 'Pôle Technique', 'Pôle Technique', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PTE', 'DGA', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (11, 'DRH', 'Direction des Ressources Humaines', 'Direction des Ressources Humaines', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/DRH', 'DGS', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (12, 'DSG', 'Secrétariat Général', 'Secrétariat Général', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/DSG', 'DGS', 'Direction', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (15, 'PSF', 'Pôle des Services Fonctionnels', 'Services Fonctionnels', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PSF', 'DSG', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (13, 'COU', 'Service Courrier', 'Service Courrier', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/COU', 'DSG', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (14, 'COR', 'Correspondants Archive', 'Correspondants Archive', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/COR', 'COU', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (17, 'FIN', 'Direction des Finances', 'Direction des Finances', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/FIN', 'DGS', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (18, 'PJU', 'Pôle Juridique', 'Pôle Juridique', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/PJU', 'FIN', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (16, 'DSI', 'Direction des Systèmes d''Information', 'Direction des Systèmes d''Information', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/DSI', 'DGS', 'Service', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (19, 'ELUS', 'Ensemble des élus', 'ELUS:Ensemble des élus', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'FRANCE', 'mairie@maarchlesbains.fr', '45239273100025/ELUS', 'VILLE', 'Direction', NULL, NULL, NULL, '{}');
INSERT INTO entities (id, entity_id, entity_label, short_label, entity_full_name, enabled, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country, email, business_id, parent_entity_id, entity_type, ldap_id, producer_service, folder_import, external_id) VALUES (20, 'CCAS', 'Centre Communal d''Action Sociale', 'Centre Communal d''Action Sociale', NULL, 'Y', '', 'Place de la liberté', 'Hôtel de Ville', NULL, '99000', 'Maarch-les-Bains', 'France', 'mairie@maarchlesbains.fr', '45239273100025/CCAS', '', 'Direction', NULL, NULL, NULL, '{}');


INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (1, 1, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (2, 1, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (3, 1, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (4, 1, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (5, 1, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (6, 1, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (7, 1, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (8, 1, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (9, 1, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (10, 1, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (11, 1, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (12, 1, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (13, 1, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (14, 1, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (15, 1, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (16, 1, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (17, 1, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (18, 1, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (19, 1, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (20, 1, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (21, 2, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (22, 2, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (23, 2, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (24, 2, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (25, 2, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (26, 2, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (27, 2, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (28, 2, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (29, 2, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (30, 2, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (31, 2, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (32, 2, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (33, 2, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (34, 2, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (35, 2, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (36, 2, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (37, 2, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (38, 2, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (39, 2, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (40, 2, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (41, 3, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (42, 3, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (43, 3, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (44, 3, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (45, 3, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (46, 3, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (47, 3, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (48, 3, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (49, 3, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (50, 3, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (51, 3, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (52, 3, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (53, 3, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (54, 3, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (55, 3, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (56, 3, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (57, 3, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (58, 3, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (59, 3, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (60, 3, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (61, 4, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (62, 4, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (63, 4, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (64, 4, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (65, 4, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (66, 4, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (67, 4, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (68, 4, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (69, 4, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (70, 4, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (71, 4, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (72, 4, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (73, 4, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (74, 4, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (75, 4, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (76, 4, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (77, 4, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (78, 4, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (79, 4, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (80, 4, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (81, 5, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (82, 5, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (83, 5, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (84, 5, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (85, 5, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (86, 5, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (87, 5, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (88, 5, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (89, 5, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (90, 5, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (91, 5, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (92, 5, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (93, 5, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (94, 5, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (95, 5, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (96, 5, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (97, 5, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (98, 5, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (99, 5, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (100, 5, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (101, 6, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (102, 6, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (103, 6, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (104, 6, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (105, 6, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (106, 6, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (107, 6, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (108, 6, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (109, 6, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (110, 6, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (111, 6, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (112, 6, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (113, 6, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (114, 6, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (115, 6, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (116, 6, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (117, 6, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (118, 6, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (119, 6, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (120, 6, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (121, 7, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (122, 7, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (123, 7, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (124, 7, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (125, 7, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (126, 7, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (127, 7, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (128, 7, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (129, 7, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (130, 7, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (131, 7, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (132, 7, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (133, 7, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (134, 7, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (135, 7, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (136, 7, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (137, 7, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (138, 7, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (139, 7, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (140, 7, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (141, 8, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (142, 8, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (143, 8, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (144, 8, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (145, 8, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (146, 8, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (147, 8, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (148, 8, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (149, 8, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (150, 8, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (151, 8, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (152, 8, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (153, 8, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (154, 8, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (155, 8, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (156, 8, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (157, 8, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (158, 8, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (159, 8, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (160, 8, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (161, 9, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (162, 9, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (163, 9, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (164, 9, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (165, 9, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (166, 9, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (167, 9, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (168, 9, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (169, 9, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (170, 9, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (171, 9, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (172, 9, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (173, 9, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (174, 9, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (175, 9, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (176, 9, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (177, 9, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (178, 9, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (179, 9, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (180, 9, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (181, 10, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (182, 10, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (183, 10, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (184, 10, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (185, 10, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (186, 10, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (187, 10, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (188, 10, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (189, 10, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (190, 10, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (191, 10, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (192, 10, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (193, 10, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (194, 10, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (195, 10, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (196, 10, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (197, 10, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (198, 10, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (199, 10, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (200, 10, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (201, 11, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (202, 11, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (203, 11, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (204, 11, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (205, 11, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (206, 11, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (207, 11, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (208, 11, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (209, 11, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (210, 11, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (211, 11, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (212, 11, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (213, 11, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (214, 11, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (215, 11, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (216, 11, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (217, 11, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (218, 11, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (219, 11, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (220, 11, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (221, 12, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (222, 12, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (223, 12, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (224, 12, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (225, 12, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (226, 12, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (227, 12, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (228, 12, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (229, 12, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (230, 12, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (231, 12, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (232, 12, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (233, 12, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (234, 12, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (235, 12, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (236, 12, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (237, 12, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (238, 12, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (239, 12, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (240, 12, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (241, 13, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (242, 13, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (243, 13, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (244, 13, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (245, 13, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (246, 13, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (247, 13, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (248, 13, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (249, 13, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (250, 13, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (251, 13, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (252, 13, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (253, 13, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (254, 13, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (255, 13, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (256, 13, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (257, 13, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (258, 13, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (259, 13, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (260, 13, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (261, 14, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (262, 14, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (263, 14, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (264, 14, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (265, 14, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (266, 14, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (267, 14, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (268, 14, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (269, 14, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (270, 14, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (271, 14, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (272, 14, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (273, 14, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (274, 14, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (275, 14, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (276, 14, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (277, 14, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (278, 14, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (279, 14, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (280, 14, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (281, 15, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (282, 15, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (283, 15, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (284, 15, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (285, 15, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (286, 15, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (287, 15, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (288, 15, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (289, 15, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (290, 15, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (291, 15, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (292, 15, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (293, 15, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (294, 15, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (295, 15, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (296, 15, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (297, 15, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (298, 15, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (299, 15, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (300, 15, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (301, 16, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (302, 16, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (303, 16, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (304, 16, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (305, 16, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (306, 16, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (307, 16, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (308, 16, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (309, 16, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (310, 16, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (311, 16, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (312, 16, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (313, 16, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (314, 16, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (315, 16, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (316, 16, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (317, 16, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (318, 16, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (319, 16, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (320, 16, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (321, 17, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (322, 17, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (323, 17, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (324, 17, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (325, 17, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (326, 17, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (327, 17, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (328, 17, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (329, 17, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (330, 17, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (331, 17, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (332, 17, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (333, 17, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (334, 17, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (335, 17, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (336, 17, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (337, 17, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (338, 17, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (339, 17, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (340, 17, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (341, 18, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (342, 18, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (343, 18, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (344, 18, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (345, 18, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (346, 18, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (347, 18, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (348, 18, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (349, 18, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (350, 18, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (351, 18, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (352, 18, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (353, 18, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (354, 18, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (355, 18, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (356, 18, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (357, 18, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (358, 18, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (359, 18, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (360, 18, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (361, 19, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (362, 19, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (363, 19, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (364, 19, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (365, 19, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (366, 19, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (367, 19, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (368, 19, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (369, 19, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (370, 19, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (371, 19, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (372, 19, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (373, 19, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (374, 19, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (375, 19, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (376, 19, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (377, 19, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (378, 19, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (379, 19, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (380, 19, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (381, 20, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (382, 20, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (383, 20, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (384, 20, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (385, 20, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (386, 20, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (387, 20, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (388, 20, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (389, 20, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (390, 20, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (391, 20, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (392, 20, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (393, 20, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (394, 20, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (395, 20, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (396, 20, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (397, 20, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (398, 20, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (399, 20, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (400, 20, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (401, 21, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (402, 21, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (403, 21, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (404, 21, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (405, 21, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (406, 21, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (407, 21, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (408, 21, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (409, 21, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (410, 21, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (411, 21, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (412, 21, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (413, 21, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (414, 21, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (415, 21, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (416, 21, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (417, 21, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (418, 21, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (419, 21, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (420, 21, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (421, 22, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (422, 22, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (423, 22, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (424, 22, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (425, 22, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (426, 22, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (427, 22, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (428, 22, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (429, 22, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (430, 22, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (431, 22, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (432, 22, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (433, 22, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (434, 22, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (435, 22, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (436, 22, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (437, 22, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (438, 22, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (439, 22, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (440, 22, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (441, 23, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (442, 23, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (443, 23, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (444, 23, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (445, 23, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (446, 23, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (447, 23, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (448, 23, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (449, 23, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (450, 23, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (451, 23, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (452, 23, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (453, 23, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (454, 23, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (455, 23, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (456, 23, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (457, 23, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (458, 23, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (459, 23, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (460, 23, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (461, 24, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (462, 24, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (463, 24, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (464, 24, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (465, 24, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (466, 24, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (467, 24, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (468, 24, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (469, 24, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (470, 24, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (471, 24, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (472, 24, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (473, 24, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (474, 24, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (475, 24, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (476, 24, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (477, 24, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (478, 24, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (479, 24, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (480, 24, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (481, 25, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (482, 25, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (483, 25, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (484, 25, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (485, 25, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (486, 25, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (487, 25, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (488, 25, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (489, 25, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (490, 25, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (491, 25, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (492, 25, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (493, 25, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (494, 25, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (495, 25, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (496, 25, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (497, 25, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (498, 25, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (499, 25, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (500, 25, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (501, 26, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (502, 26, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (503, 26, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (504, 26, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (505, 26, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (506, 26, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (507, 26, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (508, 26, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (509, 26, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (510, 26, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (511, 26, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (512, 26, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (513, 26, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (514, 26, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (515, 26, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (516, 26, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (517, 26, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (518, 26, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (519, 26, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (520, 26, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (521, 27, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (522, 27, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (523, 27, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (524, 27, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (525, 27, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (526, 27, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (527, 27, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (528, 27, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (529, 27, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (530, 27, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (531, 27, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (532, 27, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (533, 27, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (534, 27, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (535, 27, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (536, 27, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (537, 27, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (538, 27, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (539, 27, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (540, 27, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (541, 28, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (542, 28, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (543, 28, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (544, 28, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (545, 28, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (546, 28, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (547, 28, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (548, 28, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (549, 28, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (550, 28, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (551, 28, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (552, 28, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (553, 28, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (554, 28, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (555, 28, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (556, 28, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (557, 28, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (558, 28, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (559, 28, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (560, 28, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (561, 29, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (562, 29, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (563, 29, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (564, 29, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (565, 29, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (566, 29, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (567, 29, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (568, 29, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (569, 29, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (570, 29, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (571, 29, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (572, 29, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (573, 29, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (574, 29, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (575, 29, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (576, 29, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (577, 29, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (578, 29, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (579, 29, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (580, 29, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (581, 30, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (582, 30, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (583, 30, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (584, 30, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (585, 30, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (586, 30, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (587, 30, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (588, 30, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (589, 30, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (590, 30, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (591, 30, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (592, 30, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (593, 30, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (594, 30, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (595, 30, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (596, 30, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (597, 30, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (598, 30, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (599, 30, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (600, 30, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (601, 31, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (602, 31, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (603, 31, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (604, 31, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (605, 31, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (606, 31, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (607, 31, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (608, 31, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (609, 31, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (610, 31, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (611, 31, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (612, 31, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (613, 31, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (614, 31, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (615, 31, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (616, 31, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (617, 31, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (618, 31, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (619, 31, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (620, 31, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (621, 32, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (622, 32, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (623, 32, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (624, 32, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (625, 32, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (626, 32, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (627, 32, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (628, 32, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (629, 32, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (630, 32, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (631, 32, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (632, 32, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (633, 32, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (634, 32, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (635, 32, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (636, 32, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (637, 32, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (638, 32, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (639, 32, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (640, 32, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (641, 33, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (642, 33, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (643, 33, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (644, 33, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (645, 33, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (646, 33, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (647, 33, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (648, 33, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (649, 33, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (650, 33, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (651, 33, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (652, 33, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (653, 33, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (654, 33, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (655, 33, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (656, 33, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (657, 33, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (658, 33, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (659, 33, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (660, 33, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (661, 34, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (662, 34, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (663, 34, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (664, 34, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (665, 34, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (666, 34, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (667, 34, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (668, 34, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (669, 34, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (670, 34, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (671, 34, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (672, 34, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (673, 34, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (674, 34, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (675, 34, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (676, 34, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (677, 34, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (678, 34, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (679, 34, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (680, 34, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (681, 35, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (682, 35, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (683, 35, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (684, 35, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (685, 35, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (686, 35, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (687, 35, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (688, 35, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (689, 35, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (690, 35, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (691, 35, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (692, 35, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (693, 35, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (694, 35, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (695, 35, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (696, 35, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (697, 35, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (698, 35, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (699, 35, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (700, 35, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (701, 36, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (702, 36, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (703, 36, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (704, 36, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (705, 36, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (706, 36, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (707, 36, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (708, 36, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (709, 36, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (710, 36, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (711, 36, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (712, 36, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (713, 36, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (714, 36, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (715, 36, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (716, 36, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (717, 36, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (718, 36, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (719, 36, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (720, 36, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (721, 37, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (722, 37, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (723, 37, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (724, 37, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (725, 37, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (726, 37, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (727, 37, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (728, 37, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (729, 37, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (730, 37, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (731, 37, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (732, 37, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (733, 37, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (734, 37, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (735, 37, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (736, 37, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (737, 37, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (738, 37, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (739, 37, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (740, 37, 20, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (741, 38, 1, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (742, 38, 2, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (743, 38, 4, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (744, 38, 3, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (745, 38, 5, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (746, 38, 6, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (747, 38, 7, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (748, 38, 8, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (749, 38, 9, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (750, 38, 10, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (751, 38, 11, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (752, 38, 12, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (753, 38, 15, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (754, 38, 13, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (755, 38, 14, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (756, 38, 17, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (757, 38, 18, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (758, 38, 16, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (759, 38, 19, false, NULL);
INSERT INTO entities_folders (id, folder_id, entity_id, edition, keyword) VALUES (760, 38, 20, false, NULL);


INSERT INTO exports_templates (id, user_id, delimiter, format, data) VALUES (2, 4, ';', 'csv', '[{"value":"doc_date","label":"Date du courrier","isFunction":false},{"value":"getAssignee","label":"Attributaire","isFunction":true},{"value":"getDestinationEntity","label":"Libellé de l''entité traitante","isFunction":true},{"value":"subject","label":"Objet","isFunction":false},{"value":"process_limit_date","label":"Date limite de traitement","isFunction":false}]');
INSERT INTO exports_templates (id, user_id, delimiter, format, data) VALUES (1, 4, ';', 'pdf', '[{"value":"doc_date","label":"Date du courrier","isFunction":false},{"value":"type_label","label":"Type de courrier","isFunction":false},{"value":"getAssignee","label":"Attributaire","isFunction":true},{"value":"subject","label":"Objet","isFunction":false},{"value":"process_limit_date","label":"Date limite de traitement","isFunction":false}]');


INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (1, 'Compétences fonctionnelles', true, 21, NULL, 0);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (2, 'Vie politique', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (3, 'Vie citoyenne', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (4, 'Administration municipale', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (5, 'Ressources humaines', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (6, 'Candidatures sur postes ouverts', true, 21, 5, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (7, 'Candidatures spontanées', true, 21, 5, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (8, 'Affaires juridiques', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (9, 'Finances', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (10, 'Marchés publics', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (11, 'Informatique', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (12, 'Communication', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (13, 'Événements', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (14, 'Moyens généraux (matériels et logistiques)', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (15, 'Archives', true, 21, 1, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (16, 'Compétences techniques', true, 21, NULL, 0);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (17, 'Population', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (18, 'Police - ordre public', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (19, 'Stationnement', true, 21, 18, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (20, 'Politique de la ville', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (21, 'Urbanisme opérationnel', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (22, 'Urbanisme réglementaire', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (23, 'Affaires foncières ', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (24, 'Développement du territoire ', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (25, 'Habitat', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (26, 'Biens communaux (domaine privé)', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (27, 'Espaces publics urbains (domaine public - voiries -réseaux)', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (28, 'Éclairage public', true, 21, 27, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (29, 'Ouvrages d''art', true, 21, 27, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (30, 'Hygiène', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (31, 'Santé publique', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (32, 'Enseignement', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (33, 'Sports', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (34, 'Centre de loisirs nautiques', true, 21, 33, 2);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (35, 'Jeunesse', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (36, 'Culture', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (37, 'Actions sociales', true, 21, 16, 1);
INSERT INTO folders (id, label, public, user_id, parent_id, level) VALUES (38, 'Cohésion sociale', true, 21, 16, 1);


INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (91, 'AGENT', 'Basket_AvisP_COU', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "notes", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (93, 'AGENT', 'Basket_COU', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (88, 'ENCADREMENT', 'Basket_Paraf', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light","position":0},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt","position":1},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase","position":2},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap","position":3},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user","position":4},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book","position":5},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''><\/i>&nbsp;<b color=''warn''>3 jour(s)<\/b>","cssClasses":["align_leftData"],"icon":"fa-calendar","position":6}]}', 'signatureBookAction', '{"actions": [{"id": 550, "type": "valid"}, {"id": 410, "type": "valid"}, {"id": 416, "type": "valid"}, {"id": 408, "type": "reject"}, {"id": 407, "type": "reject"}], "goToNextDocument": false, "canUpdateDocuments": true}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (92, 'RESPONSABLE', 'Basket_AvisP_COU', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "notes", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (94, 'RESPONSABLE', 'Basket_COU', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (95, 'ENCADREMENT', 'Basket_MyEntities', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (96, 'RESPONSABLE', 'Basket_MyEntities', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (97, 'AGENT', 'Basket_Env', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (98, 'RESPONSABLE', 'Basket_Env', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (100, 'RESPONSABLE', 'Basket_Imp', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (99, 'AGENT', 'Basket_Imp', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (102, 'ENCADREMENT', 'Basket_NewMyEntities', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (103, 'RESPONSABLE', 'Basket_NewMyEntities', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (104, 'COURRIER', 'Basket_OutlookMails', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (105, 'COURRIER', 'Basket_Qualif', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "info", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (113, 'CABINET', 'Basket_ValCab', '{"templateColumns":6,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (106, 'AGENT', 'Basket_AvisP_ATT', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationDate","label":"Date de création","sample":"1er janv.","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (107, 'RESPONSABLE', 'Basket_AvisP_ATT', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationDate","label":"Date de création","sample":"1er janv.","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (108, 'COURRIER', 'Basket_Ret', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "notes", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (109, 'AGENT', 'Basket_ParaphRet', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "notes", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (110, 'RESPONSABLE', 'Basket_ParaphRet', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "notes", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (111, 'AGENT', 'Basket_ParaphSuivi', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (112, 'RESPONSABLE', 'Basket_ParaphSuivi', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (72, 'ARCHIVISTE', 'Basket_Archive', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": false, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (76, 'AGENT', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (77, 'DIRECTEUR', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (78, 'CABINET', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (79, 'MAIRE', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (80, 'RESPONSABLE', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (81, 'ENCADREMENT', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (82, 'ELU', 'Basket_CopieRecherche', '{"subInfos":[],"templateColumns":0}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (83, 'AGENT', 'Basket_Copie', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (84, 'ELU', 'Basket_Copie', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (85, 'RESPONSABLE', 'Basket_Copie', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (86, 'AGENT', 'Basket_CouMyEntities', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (114, 'RESPONSABLE', 'Basket_ParaphVisaSign', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'documentDetails', NULL);
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (101, 'MAIRE', 'Basket_ValMaire', '{"templateColumns":6,"subInfos":[{"value":"getPriority","label":"Priorité","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light"},{"value":"getCategory","label":"Catégorie","sample":"Courrier arrivée","cssClasses":["align_leftData"],"icon":"fa-exchange-alt"},{"value":"getDoctype","label":"Type de courrier","sample":"Réclamation","cssClasses":["align_leftData"],"icon":"fa-suitcase"},{"value":"getAssignee","label":"Attributaire (entité traitante)","sample":"Barbara BAIN (Pôle Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap"},{"value":"getSenders","label":"Expéditeur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book"},{"value":"getCreationAndProcessLimitDates","label":"Date de création - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''></i>&nbsp;<b color=''warn''>3 jour(s)</b>","cssClasses":["align_leftData"],"icon":"fa-calendar"}]}', 'processDocument', '{"defaultTab": "dashboard", "canUpdateData": true, "canGoToNextRes": false, "canUpdateModel": false}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (87, 'ELU', 'Basket_Paraf', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorit\u00e9","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light","position":0},{"value":"getCategory","label":"Cat\u00e9gorie","sample":"Courrier arriv\u00e9e","cssClasses":["align_leftData"],"icon":"fa-exchange-alt","position":1},{"value":"getDoctype","label":"Type de courrier","sample":"R\u00e9clamation","cssClasses":["align_leftData"],"icon":"fa-suitcase","position":2},{"value":"getAssignee","label":"Attributaire (entit\u00e9 traitante)","sample":"Barbara BAIN (P\u00f4le Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap","position":3},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user","position":4},{"value":"getSenders","label":"Exp\u00e9diteur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book","position":5},{"value":"getCreationAndProcessLimitDates","label":"Date de cr\u00e9ation - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''><\/i>&nbsp;<b color=''warn''>3 jour(s)<\/b>","cssClasses":["align_leftData"],"icon":"fa-calendar","position":6}]}', 'signatureBookAction', '{"actions": [{"id": 550, "type": "valid"}, {"id": 410, "type": "valid"}, {"id": 416, "type": "valid"}, {"id": 408, "type": "reject"}, {"id": 407, "type": "reject"}], "goToNextDocument": false, "canUpdateDocuments": true}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (89, 'MAIRE', 'Basket_Paraf', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorit\u00e9","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light","position":0},{"value":"getCategory","label":"Cat\u00e9gorie","sample":"Courrier arriv\u00e9e","cssClasses":["align_leftData"],"icon":"fa-exchange-alt","position":1},{"value":"getDoctype","label":"Type de courrier","sample":"R\u00e9clamation","cssClasses":["align_leftData"],"icon":"fa-suitcase","position":2},{"value":"getAssignee","label":"Attributaire (entit\u00e9 traitante)","sample":"Barbara BAIN (P\u00f4le Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap","position":3},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user","position":4},{"value":"getSenders","label":"Exp\u00e9diteur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book","position":5},{"value":"getCreationAndProcessLimitDates","label":"Date de cr\u00e9ation - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''><\/i>&nbsp;<b color=''warn''>3 jour(s)<\/b>","cssClasses":["align_leftData"],"icon":"fa-calendar","position":6}]}', 'signatureBookAction', '{"actions": [{"id": 550, "type": "valid"}, {"id": 410, "type": "valid"}, {"id": 416, "type": "valid"}, {"id": 408, "type": "reject"}, {"id": 407, "type": "reject"}], "goToNextDocument": false, "canUpdateDocuments": true}');
INSERT INTO groupbasket (id, group_id, basket_id, list_display, list_event, list_event_data) VALUES (90, 'RESPONSABLE', 'Basket_Paraf', '{"templateColumns":7,"subInfos":[{"value":"getPriority","label":"Priorit\u00e9","sample":"Urgent","cssClasses":["align_leftData"],"icon":"fa-traffic-light","position":0},{"value":"getCategory","label":"Cat\u00e9gorie","sample":"Courrier arriv\u00e9e","cssClasses":["align_leftData"],"icon":"fa-exchange-alt","position":1},{"value":"getDoctype","label":"Type de courrier","sample":"R\u00e9clamation","cssClasses":["align_leftData"],"icon":"fa-suitcase","position":2},{"value":"getAssignee","label":"Attributaire (entit\u00e9 traitante)","sample":"Barbara BAIN (P\u00f4le Jeunesse et Sport)","cssClasses":["align_leftData"],"icon":"fa-sitemap","position":3},{"value":"getRecipients","label":"Destinataire","sample":"Patricia PETIT","cssClasses":["align_leftData"],"icon":"fa-user","position":4},{"value":"getSenders","label":"Exp\u00e9diteur","sample":"Alain DUBOIS (MAARCH)","cssClasses":["align_leftData"],"icon":"fa-book","position":5},{"value":"getCreationAndProcessLimitDates","label":"Date de cr\u00e9ation - Date limite de traitement","sample":"1er janv. - <i class=''fa fa-stopwatch''><\/i>&nbsp;<b color=''warn''>3 jour(s)<\/b>","cssClasses":["align_leftData"],"icon":"fa-calendar","position":6}]}', 'signatureBookAction', '{"actions": [{"id": 550, "type": "valid"}, {"id": 410, "type": "valid"}, {"id": 416, "type": "valid"}, {"id": 408, "type": "reject"}, {"id": 407, "type": "reject"}], "goToNextDocument": false, "canUpdateDocuments": true}');


INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (927, 'COURRIER', 'Basket_OutlookMails', 542, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (928, 'COURRIER', 'Basket_OutlookMails', 539, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (943, 'COURRIER', 'Basket_Qualif', 542, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (944, 'COURRIER', 'Basket_Qualif', 539, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (945, 'COURRIER', 'Basket_Qualif', 541, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (957, 'COURRIER', 'Basket_Ret', 542, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (958, 'COURRIER', 'Basket_Ret', 539, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (959, 'COURRIER', 'Basket_Ret', 541, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (965, 'CABINET', 'Basket_ValCab', 542, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (966, 'CABINET', 'Basket_ValCab', 541, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (967, 'ENCADREMENT', 'Basket_NewMyEntities', 544, '', 'MY_ENTITIES', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (968, 'ENCADREMENT', 'Basket_NewMyEntities', 544, '', 'ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (913, 'MAIRE', 'Basket_ValMaire', 542, '', 'ALL_ENTITIES', 'ENTITY');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (969, 'RESPONSABLE', 'Basket_NewMyEntities', 544, '', 'MY_ENTITIES', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (970, 'RESPONSABLE', 'Basket_NewMyEntities', 544, '', 'ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (971, 'ENCADREMENT', 'Basket_MyEntities', 544, '', 'MY_ENTITIES', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (972, 'ENCADREMENT', 'Basket_MyEntities', 544, '', 'ALL_ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (973, 'ENCADREMENT', 'Basket_MyEntities', 544, '', 'ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (974, 'RESPONSABLE', 'Basket_MyEntities', 544, '', 'MY_ENTITIES', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (975, 'RESPONSABLE', 'Basket_MyEntities', 544, '', 'ALL_ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (976, 'RESPONSABLE', 'Basket_MyEntities', 544, '', 'ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (977, 'RESPONSABLE', 'Basket_COU', 544, '', 'MY_ENTITIES', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (978, 'RESPONSABLE', 'Basket_COU', 544, '', 'ENTITIES_BELOW', 'USERS');
INSERT INTO groupbasket_redirect (system_id, group_id, basket_id, action_id, entity_id, keyword, redirect_mode) VALUES (979, 'AGENT', 'Basket_CouMyEntities', 546, '', 'AUTO_REDIRECT_TO_USER', 'USERS');


INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (3, 'Note Interne', 'internal', false, 23, false, NULL, true, false, false);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (1, 'Courrier Arrivée', 'incoming', true, 23, false, NULL, true, true, true);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (8, 'Courriels importés', 'incoming', false, 23, false, NULL, true, false, false);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (4, 'Document GED', 'ged_doc', false, 23, false, NULL, false, false, false);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (2, 'Courrier Départ', 'outgoing', false, 23, false, NULL, true, false, false);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (7, 'Demande de documents', 'outgoing', false, 16, true, 2, true, false, false);
INSERT INTO indexing_models (id, label, category, "default", owner, private, master, enabled, mandatory_file, lad_processing) VALUES (12, 'Demandes d''interventions', 'incoming', false, 21, true, 1, true, true, false);


INSERT INTO indexing_models_entities (id, model_id, entity_id, keyword) VALUES (2, 3, NULL, 'ALL_ENTITIES');
INSERT INTO indexing_models_entities (id, model_id, entity_id, keyword) VALUES (7, 3, NULL, 'ALL_ENTITIES');
INSERT INTO indexing_models_entities (id, model_id, entity_id, keyword) VALUES (11, 1, NULL, 'ALL_ENTITIES');
INSERT INTO indexing_models_entities (id, model_id, entity_id, keyword) VALUES (15, 8, NULL, 'ALL_ENTITIES');
INSERT INTO indexing_models_entities (id, model_id, entity_id, keyword) VALUES (16, 2, NULL, 'ALL_ENTITIES');


INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (182, 4, 'doctype', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (183, 4, 'documentDate', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (184, 4, 'subject', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (185, 4, 'senders', false, true, NULL, 'contact', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (186, 4, 'destination', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (187, 4, 'indexingCustomField_1', false, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (188, 4, 'folders', false, true, NULL, 'classifying', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (189, 4, 'tags', false, true, NULL, 'classifying', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (257, 12, 'doctype', true, true, '108', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (258, 12, 'priority', true, true, '"poiuytre1357nbvc"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (259, 12, 'documentDate', true, true, '"2018-04-17"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (260, 12, 'arrivalDate', true, true, '"2024-07-16"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (261, 12, 'subject', true, true, '"Demandes d\u2019interventions"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (22, 3, 'doctype', true, true, NULL, 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (23, 3, 'priority', true, true, NULL, 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (24, 3, 'confidentiality', true, true, NULL, 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (25, 3, 'documentDate', true, true, '"_TODAY"', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (26, 3, 'subject', true, true, NULL, 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (27, 3, 'senders', false, true, '[]', 'contact', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (28, 3, 'initiator', true, true, NULL, 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (29, 3, 'destination', true, true, NULL, 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (30, 3, 'processLimitDate', true, true, NULL, 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (31, 3, 'folders', false, true, NULL, 'classifying', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (32, 3, 'tags', false, true, NULL, 'classifying', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (262, 12, 'senders', true, true, '[{"type":"contact","id":6,"label":"Bernard PASCONTENT"}]', 'contact', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (263, 12, 'destination', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (264, 12, 'diffusionList', false, true, '[]', 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (265, 12, 'processLimitDate', true, true, '"2024-08-28"', 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (218, 8, 'doctype', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (219, 8, 'documentDate', false, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (220, 8, 'priority', false, true, '"poiuytre1357nbvc"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (221, 8, 'subject', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (222, 8, 'senders', false, true, NULL, 'contact', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (223, 8, 'destination', false, true, '"#myPrimaryEntity"', 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (224, 8, 'processLimitDate', false, true, '"2021-05-13"', 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (234, 7, 'doctype', true, true, '106', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (235, 7, 'priority', true, true, '"poiuytre1357nbvc"', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (236, 7, 'confidentiality', true, true, 'false', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (237, 7, 'documentDate', true, true, '"2021-03-25"', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (238, 7, 'subject', true, true, '"Demande de Kbis"', 'mail', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (239, 7, 'recipients', true, true, '[{"type":"contact","id":10,"label":"Carole COTIN (MAARCH)"}]', 'contact', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (240, 7, 'initiator', true, true, '10', 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (241, 7, 'destination', true, true, '10', 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (242, 7, 'diffusionList', false, true, '[{"id":16,"mode":"dest","type":"user"},{"id":12,"mode":"cc","type":"entity"},{"id":20,"mode":"cc","type":"entity"}]', 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (243, 7, 'processLimitDate', true, true, '"2021-06-18"', 'process', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (120, 1, 'doctype', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (121, 1, 'priority', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (122, 1, 'documentDate', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (123, 1, 'arrivalDate', true, true, '"_TODAY"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (124, 1, 'subject', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (125, 1, 'senders', true, true, NULL, 'contact', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (126, 1, 'destination', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (127, 1, 'processLimitDate', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (244, 7, 'folders', false, true, '[16]', 'classifying', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (245, 7, 'tags', false, true, '[4]', 'classifying', NULL);
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (246, 2, 'doctype', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (247, 2, 'priority', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (248, 2, 'confidentiality', true, true, 'false', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (249, 2, 'documentDate', true, true, '"_TODAY"', 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (250, 2, 'subject', true, true, NULL, 'mail', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (251, 2, 'recipients', true, true, NULL, 'contact', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (252, 2, 'initiator', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (253, 2, 'destination', true, true, '"#myPrimaryEntity"', 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (254, 2, 'processLimitDate', true, true, NULL, 'process', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (255, 2, 'folders', false, true, NULL, 'classifying', '[]');
INSERT INTO indexing_models_fields (id, model_id, identifier, mandatory, enabled, default_value, unit, allowed_values) VALUES (256, 2, 'tags', false, true, NULL, 'classifying', '[]');


INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (4, 'Direction Générale Adjointe', 'Direction Générale Adjointe', 'diffusionList', 4, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (5, 'Pôle Culturel', 'Pôle Culturel', 'diffusionList', 5, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (9, 'Pôle Social', 'Pôle Social', 'diffusionList', 9, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1009, 'visa Pôle Social', 'visa Pôle Social', 'visaCircuit', 9, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1010, 'visa Pôle Technique', 'visa Pôle Technique', 'visaCircuit', 10, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (11, 'Direction des Ressources Humaines', 'Direction des Ressources Humaines', 'diffusionList', 11, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (12, 'Secrétariat Général', 'Secrétariat Général', 'diffusionList', 12, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (13, 'Service Courrier', 'Service Courrier', 'diffusionList', 13, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (14, 'Correspondants Archive', 'Correspondants Archive', 'diffusionList', 14, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (15, 'Services Fonctionnels', 'Pôle des Services Fonctionnels', 'diffusionList', 15, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (16, 'Direction des Systèmes d''Information', 'Direction des Systèmes d''Information', 'diffusionList', 16, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (17, 'Direction des Finances', 'Direction des Finances', 'diffusionList', 17, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (18, 'Pôle Juridique', 'Pôle Juridique', 'diffusionList', 18, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1, 'VILLE', 'VILLE', 'diffusionList', 1, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (2, 'CAB', 'CAB', 'diffusionList', 2, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1014, 'DGA', 'DGA', 'visaCircuit', 4, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1015, 'PCU', 'PCU', 'visaCircuit', 5, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1011, 'PJS', 'PJS', 'visaCircuit', 6, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (6, 'PJS', 'PJS', 'diffusionList', 6, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (7, 'PE', 'PE', 'diffusionList', 7, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1012, 'PE', 'PE', 'visaCircuit', 7, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1016, 'SP', 'SP', 'diffusionList', 8, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1017, 'SP', 'SP', 'visaCircuit', 8, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1018, 'PTE', 'PTE', 'diffusionList', 10, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1013, 'DGS', 'DGS', 'diffusionList', 3, NULL);
INSERT INTO list_templates (id, title, description, type, entity_id, owner) VALUES (1019, 'PSF', 'PSF', 'visaCircuit', 15, NULL);


INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (8, 4, 17, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (9, 4, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (10, 4, 8, 'user', 'cc', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (11, 5, 9, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (12, 5, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (19, 9, 4, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (20, 9, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (21, 1009, 17, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (22, 1009, 10, 'user', 'sign', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (26, 1010, 17, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (27, 1010, 10, 'user', 'sign', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (28, 11, 12, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (29, 11, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (30, 12, 18, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (31, 13, 21, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (32, 13, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (33, 14, 22, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (34, 14, 14, 'user', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (35, 15, 11, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (36, 15, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (37, 16, 3, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (38, 16, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (39, 16, 2, 'user', 'cc', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (40, 17, 14, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (41, 17, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (42, 17, 6, 'user', 'cc', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (43, 18, 20, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (44, 18, 12, 'entity', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (45, 1, 10, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (62, 1014, 10, 'user', 'sign', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (63, 1015, 17, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (64, 1015, 10, 'user', 'sign', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (65, 1011, 19, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (66, 1011, 17, 'user', 'visa', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (67, 1011, 10, 'user', 'sign', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (68, 6, 19, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (69, 6, 25, 'user', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (76, 1012, 25, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (77, 1012, 19, 'user', 'visa', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (78, 1012, 17, 'user', 'visa', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (79, 1012, 10, 'user', 'sign', 3);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (82, 1016, 13, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (83, 1016, 25, 'user', 'cc', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (84, 1017, 25, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (85, 1017, 19, 'user', 'visa', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (86, 1017, 17, 'user', 'visa', 2);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (87, 1017, 10, 'user', 'sign', 3);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (88, 1018, 16, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (89, 1013, 1, 'user', 'dest', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (90, 1019, 18, 'user', 'visa', 0);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (91, 1019, 17, 'user', 'visa', 1);
INSERT INTO list_templates_items (id, list_template_id, item_id, item_type, item_mode, sequence) VALUES (92, 1019, 10, 'user', 'sign', 2);


INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (1, 'USERS', '[administration] Actions sur les utilisateurs de l''application', 'Y', 'users%', 'EMAIL', 2, 'user', 'superadmin', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (2, 'RET2', 'Courriers en retard de traitement', 'Y', 'alert2', 'EMAIL', 5, 'dest_user', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (3, 'RET1', 'Courriers arrivant à échéance', 'Y', 'alert1', 'EMAIL', 6, 'dest_user', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (4, 'BASKETS', 'Notification de bannettes', 'Y', 'baskets', 'EMAIL', 7, 'dest_user', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (5, 'ANC', 'Nouvelle annotation sur courrier en copie', 'Y', 'noteadd', 'EMAIL', 8, 'copy_list', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (6, 'AND', 'Nouvelle annotation sur courrier destinataire', 'Y', 'noteadd', 'EMAIL', 8, 'dest_user', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (7, 'RED', 'Redirection de courrier', 'Y', '1', 'EMAIL', 7, 'dest_user', '', '', '', false);
INSERT INTO notifications (notification_sid, notification_id, description, is_enabled, event_id, notification_mode, template_id, diffusion_type, diffusion_properties, attachfor_type, attachfor_properties, send_as_recap) VALUES (100, 'QUOTA', 'Alerte lorsque le quota est dépassé', 'Y', 'user_quota', 'EMAIL', 110, 'user', 'superadmin', NULL, NULL, false);


INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('work_batch_autoimport_id', NULL, NULL, 1, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('user_quota', NULL, '', 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('defaultDepartment', 'Département par défaut sélectionné dans les autocomplétions de la Base Adresse Nationale', '75', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('thumbnailsSize', 'Résolution des imagettes', '750x900', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('QrCodePrefix', 'Si activé (1), ajoute "Maarch_" dans le contenu des QrCode générés. (Utilisable avec MaarchCapture >= 1.4)', NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('workingDays', 'Si activé (1), les délais de traitement sont calculés en jours ouvrés (Lundi à Vendredi). Sinon, en jours calendaire', NULL, 1, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('last_deposit_id', NULL, NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('registeredMailNotDistributedStatus', NULL, 'PND', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('registeredMailDistributedStatus', NULL, 'DSTRIBUTED', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('registeredMailImportedStatus', NULL, 'NEW', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('keepDiffusionRoleInOutgoingIndexation', 'Si activé (1), prend en compte les roles du modèle de diffusion de l''entité.', NULL, 1, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('bindingDocumentFinalAction', NULL, 'copy', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('nonBindingDocumentFinalAction', NULL, 'delete', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('minimumVisaRole', NULL, NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('maximumSignRole', NULL, NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('workflowSignatoryRole', 'Rôle de signataire dans le circuit', 'mandatory', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('siret', 'Numéro SIRET de l''entreprise', '45239273100025', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('traffic_record_summary_sheet', '', '', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('chrono_outgoing_2021', '', NULL, 3, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('chrono_incoming_2021', '', NULL, 4, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('suggest_links_n_days_ago', 'Le nombre de jours sur lequel sont cherchés les courriers à lier', NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('noteVisibilityOffAction', 'Visibilité par défaut des annotations hors actions (0 = toutes les entités, 1 = restreint)', NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('noteVisibilityOnAction', 'Visibilité par défaut des annotations sur les actions (0 = toutes les entités, 1 = restreint)', NULL, 0, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('allowMultipleAvisAssignment', '', NULL, 1, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('homepage_message', '', '<p><span style="font-size: 16px;">D&eacute;couvrez <strong>Maarch Courrier 24</strong> avec <a style="color: #f1c40f;" href="https://docs.maarch.org/MaarchCourrier/guu/home.html" target="_blank" rel="noopener"><span style="color: #f99830;"><strong> notre guide de visite en ligne</strong></span></a></span>.</p>
<p><span style="font-size: 12px;"><strong>L&eacute;gende :</strong></span><br><span style="font-size: 12px;"><strong><span style="color: #c2e0f4;">Bleu</span></strong> =&gt; Bannette de Supervision</span><br><span style="font-size: 12px;"><strong><span style="color: #f8cac6;">Rouge </span></strong>=&gt; Bannette de Retard / Retour</span><br><span style="font-size: 12px;"><strong><span style="color: #eccafa;">Violet </span></strong>=&gt; Bannette de circuit d''Avis</span></p>', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('loginpage_message', '', '<p><span style="color: #24b0ed;"><strong>D&eacute;couvrez votre application via</strong></span>&nbsp;<a title="le guide de visite" href="https://docs.maarch.org/gitbook/html/MaarchCourrier/24/guu/home.html" target="_blank" rel="noopener"><span style="color: #f99830;"><strong>le guide de visite en ligne</strong></span></a><br><br></p>
<p><span style="font-size: 14pt;">&nbsp;</span></p>', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('database_version', '', '24.0.0', NULL, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('chrono_incoming_2024', '', NULL, 1, NULL);
INSERT INTO parameters (id, description, param_value_string, param_value_int, param_value_date) VALUES ('chrono_outgoing_2024', NULL, NULL, 1, NULL);


INSERT INTO password_rules (id, label, value, enabled) VALUES (1, 'minLength', 6, true);
INSERT INTO password_rules (id, label, value, enabled) VALUES (2, 'complexityUpper', 0, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (3, 'complexityNumber', 0, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (4, 'complexitySpecial', 0, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (5, 'lockAttempts', 3, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (6, 'lockTime', 5, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (7, 'historyLastUse', 2, false);
INSERT INTO password_rules (id, label, value, enabled) VALUES (8, 'renewal', 90, false);


INSERT INTO priorities (id, label, color, delays, "order") VALUES ('poiuytre1357nbvc', 'Normal', '#009dc5', 30, 1);
INSERT INTO priorities (id, label, color, delays, "order") VALUES ('poiuytre1379nbvc', 'Urgent', '#ffa500', 8, 2);
INSERT INTO priorities (id, label, color, delays, "order") VALUES ('poiuytre1391nbvc', 'Très urgent', '#ff0000', 4, 3);


INSERT INTO registered_mail_issuing_sites (id, label, post_office_label, account_number, address_number, address_street, address_additional1, address_additional2, address_postcode, address_town, address_country) VALUES (1, 'MAARCH - Nanterre', 'La poste Nanterre', 1234567, '10', 'AVENUE DE LA GRANDE ARMEE', '', '', '75017', 'PARIS', 'FRANCE');


INSERT INTO registered_mail_issuing_sites_entities (id, site_id, entity_id) VALUES (1, 1, 6);
INSERT INTO registered_mail_issuing_sites_entities (id, site_id, entity_id) VALUES (2, 1, 13);


INSERT INTO registered_mail_number_range (id, type, tracking_account_number, range_start, range_end, creator, creation_date, status, current_number) VALUES (1, '2C', 'SuiviNumber', 1, 10, 23, '2020-09-14 14:38:09.008644', 'OK', 1);
INSERT INTO registered_mail_number_range (id, type, tracking_account_number, range_start, range_end, creator, creation_date, status, current_number) VALUES (2, 'RW', 'SuiviNumberInternational', 1, 10, 23, '2020-09-14 14:39:32.972626', 'OK', 1);
INSERT INTO registered_mail_number_range (id, type, tracking_account_number, range_start, range_end, creator, creation_date, status, current_number) VALUES (3, '2D', 'suiviNumber', 1, 10, 23, '2020-09-14 14:39:16.779322', 'OK', 1);


INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (1, 23, 'Tous les courriers', '2021-03-25 11:54:30.273871', '[{"identifier":"category","values":""},{"identifier":"meta"}]');
INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (2, 18, 'Courriers arrivés', '2021-03-25 11:59:29.500487', '[{"identifier":"category","values":[{"id":"incoming","label":"Courrier Arrivée"}]},{"identifier":"meta"}]');
INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (3, 19, 'Mon modèle', '2024-07-15 13:50:22.768327', '[{"identifier":"senders","type":"autocomplete","values":[]},{"identifier":"arrivalDate","type":"date","values":[]},{"identifier":"destination","type":"select","values":""},{"identifier":"doctype","type":"select","values":""},{"identifier":"meta","values":""}]');
INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (4, 10, 'Courriers en cours', '2024-07-15 13:52:10.420241', '[{"identifier":"status","type":"select","values":[{"id":12,"label":"A e-envoyer"},{"id":13,"label":"A e-signer"},{"id":14,"label":"A e-viser"},{"id":4,"label":"Clos \/ fin du workflow"},{"id":37,"label":"Cl\u00f4tur\u00e9 avec suivi"},{"id":42,"label":"Courriels import\u00e9s \u00e0 qualifier"},{"id":25,"label":"Courrier envoy\u00e9 au syst\u00e8me d''archivage"},{"id":7,"label":"Courrier signal\u00e9"},{"id":46,"label":"Courrier \u00e0 imprimer"},{"id":43,"label":"Courriers r\u00e9serv\u00e9s cabinet \u00e0 valider"},{"id":44,"label":"Courriers r\u00e9serv\u00e9s maire \u00e0 valider"},{"id":2,"label":"En cours"},{"id":9,"label":"Nouveau courrier ou document en validation SG"},{"id":8,"label":"Nouveau courrier ou document non qualifi\u00e9"},{"id":5,"label":"Nouveau courrier pour le service"},{"id":39,"label":"Refus\u00e9e en Parapheur \u00e9lectronique"}]},{"identifier":"meta","values":""}]');
INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (5, 10, 'Recherche', '2024-07-15 13:53:16.333257', '[{"identifier":"destination","type":"select","values":""},{"identifier":"arrivalDate","type":"date","values":[]},{"identifier":"confidentiality","type":"radio","values":""},{"identifier":"senders","type":"autocomplete","values":[]},{"identifier":"meta","values":""}]');
INSERT INTO search_templates (id, user_id, label, creation_date, query) VALUES (6, 7, 'Ma recherche', '2024-07-16 16:47:54.707873', '[{"identifier":"destination","type":"select","values":""},{"identifier":"senders","type":"autocomplete","values":[]},{"identifier":"doctype","type":"select","values":""},{"identifier":"meta","values":""}]');


INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (600, 'COURRIER', 'letterbox_coll', 'destination in (@all_entities) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Tous les courriers non confidentiel');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (601, 'AGENT', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Les courriers de mes services et sous-services');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (602, 'RESP_COURRIER', 'letterbox_coll', '(destination in (@all_entities) AND confidentiality != ''Y'')  OR (confidentiality = ''Y'' and dest_user = @user_id)', 'Tous les courriers');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (603, 'RESPONSABLE', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Les courriers de mes services et sous-services');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (604, 'ADMINISTRATEUR_N1', 'letterbox_coll', 'destination in (@all_entities)', 'Tous les courriers');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (605, 'ADMINISTRATEUR_N2', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities])', 'Aucun courrier');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (606, 'DIRECTEUR', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Aucun courrier');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (607, 'ELU', 'letterbox_coll', 'dest_user = @user_id', 'Courriers où je suis attributaire');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (608, 'CABINET', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Les courriers de mes services et sous-services');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (609, 'ARCHIVISTE', 'letterbox_coll', 'status in (''END'')', 'Tous les courriers finalisés');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (610, 'MAARCHTOGEC', 'letterbox_coll', '1=0', 'Aucun courrier');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (611, 'SERVICE', 'letterbox_coll', '1=0', 'Aucun courrier');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (612, 'WEBSERVICE', 'letterbox_coll', '1=0', 'Tous les courriers');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (613, 'MAIRE', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Les courriers de mes services et sous-services');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (614, 'ENCADREMENT', 'letterbox_coll', 'destination in (@my_entities, @subentities[@my_entities]) AND (confidentiality != ''Y'' OR dest_user = @user_id)', 'Les courriers de mes services et sous-services');
INSERT INTO security (security_id, group_id, coll_id, where_clause, maarch_comment) VALUES (615, 'IA', 'letterbox_coll', '1=0', 'Découverte IA');


INSERT INTO shipping_templates (id, label, description, options, fee, entities, account, subscriptions, token_min_iat) VALUES (1, 'Modèle d''exemple d''envoi postal', 'Modèle d''exemple d''envoi postal', '{"shapingOptions":[],"sendMode":"fast"}', '{"firstPagePrice":0.4,"nextPagePrice":0.5,"postagePrice":0.9}', '["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "17", "18", "16", "19", "20"]', '{"id": "sandbox.562", "password": "cs0ezTbuEHSlluEyF6lYi2HfqoA7HA=="}', '[]', '2024-06-21 10:58:54.219238');


INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (1, 'ATT', 'En attente', 'Y', 'fm-letter-status-attr', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (2, 'COU', 'En cours', 'Y', 'fm-letter-status-inprogress', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (5, 'NEW', 'Nouveau courrier pour le service', 'Y', 'fm-letter-status-new', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (6, 'RET', 'Retour courrier ou document en qualification', 'N', 'fm-letter-status-rejected', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (7, 'VAL', 'Courrier signalé', 'Y', 'fm-letter-status-aval', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (8, 'INIT', 'Nouveau courrier ou document non qualifié', 'Y', 'fm-letter-status-attr', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (9, 'VALSG', 'Nouveau courrier ou document en validation SG', 'Y', 'fm-letter-status-attr', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (10, 'ATT_MP', 'En attente tablette (MP)', 'Y', 'fm-letter-status-wait', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (13, 'ESIG', 'A e-signer', 'N', 'fm-file-fingerprint', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (14, 'EVIS', 'A e-viser', 'N', 'fm-letter-status-aval', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (15, 'ESIGAR', 'AR à e-signer', 'N', 'fm-file-fingerprint', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (16, 'EENVAR', 'AR à e-envoyer', 'N', 'fm-letter-status-aenv', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (17, 'SVX', 'En attente  de traitement SVE', 'N', 'fm-letter-status-wait', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (18, 'SSUITE', 'Sans suite', 'Y', 'fm-letter-del', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (19, 'A_TRA', 'PJ à traiter', 'Y', 'fa-question', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (20, 'FRZ', 'PJ gelée', 'Y', 'fa-pause', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (21, 'TRA', 'PJ traitée', 'Y', 'fa-check', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (22, 'OBS', 'PJ obsolète', 'Y', 'fa-pause', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (23, 'TMP', 'PJ brouillon', 'Y', 'fm-letter-status-inprogress', 'apps', 'N', 'N');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (24, 'EXP_SEDA', 'A archiver', 'Y', 'fm-letter-status-acla', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (25, 'SEND_SEDA', 'Courrier envoyé au système d''archivage', 'Y', 'fm-letter-status-inprogress', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (26, 'ACK_SEDA', 'Accusé de réception reçu', 'Y', 'fm-letter-status-acla', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (27, 'REPLY_SEDA', 'Courrier archivé', 'Y', 'fm-letter-status-acla', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (28, 'GRC', 'Envoyé en GRC', 'N', 'fm-letter-status-inprogress', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (29, 'GRC_TRT', 'En traitement GRC', 'N', 'fm-letter-status-inprogress', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (30, 'GRC_ALERT', 'Retourné par la GRC', 'N', 'fm-letter-status-inprogress', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (31, 'RETRN', 'Retourné', 'Y', 'fm-letter-outgoing', 'apps', 'N', 'N');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (32, 'NO_RETRN', 'Pas de retour', 'Y', 'fm-letter-status-rejected', 'apps', 'N', 'N');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (33, 'PJQUAL', 'PJ à réconcilier', 'Y', 'fm-letter-status-attr', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (34, 'NUMQUAL', 'Plis à qualifier', 'Y', 'fm-letter-status-attr', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (35, 'SEND_MASS', 'Pour publipostage', 'Y', 'fa-mail-bulk', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (36, 'SIGN', 'PJ signée', 'Y', 'fa-check', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (37, 'STDBY', 'Clôturé avec suivi', 'Y', 'fm-letter-status-wait', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (38, 'ENVDONE', 'Courrier envoyé', 'Y', 'fm-letter-status-aenv', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (40, 'PND', 'AR Non distribué', 'Y', 'fm-letter-status-rejected', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (41, 'DSTRIBUTED', 'AR distribué', 'Y', 'fa-check', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (42, 'OUT', 'Courriels importés à qualifier', 'N', 'fm-letter-incoming', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (43, 'VAL_CAB', 'Courriers réservés cabinet à valider', 'N', 'fm-letter-status-aval', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (44, 'VAL_MAIRE', 'Courriers réservés maire à valider', 'N', 'fm-letter-status-aval', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (39, 'REJ_SIGN', 'Refusée en Parapheur électronique', 'N', 'fm-letter-status-rejected', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (46, 'IMP', 'Courrier à imprimer', 'N', 'fm-letter-status-aimp', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (47, 'EAVIS_SEQ', 'Avis séquentielle demandé', 'N', 'fa-lightbulb', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (3, 'DEL', 'Supprimé', 'N', 'fm-letter-del', 'apps', 'N', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (11, 'EAVIS', 'Avis demandé', 'N', 'fa-lightbulb', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (12, 'EENV', 'A envoyer', 'N', 'fm-letter-status-aenv', 'apps', 'Y', 'Y');
INSERT INTO status (identifier, id, label_status, is_system, img_filename, maarch_module, can_be_searched, can_be_modified) VALUES (4, 'END', 'Clos / fin du circuit', 'N', 'fm-letter-status-end', 'apps', 'Y', 'Y');


INSERT INTO status_images (id, image_name) VALUES (1, 'fm-letter-status-new');
INSERT INTO status_images (id, image_name) VALUES (2, 'fm-letter-status-inprogress');
INSERT INTO status_images (id, image_name) VALUES (3, 'fm-letter-status-info');
INSERT INTO status_images (id, image_name) VALUES (4, 'fm-letter-status-wait');
INSERT INTO status_images (id, image_name) VALUES (5, 'fm-letter-status-validated');
INSERT INTO status_images (id, image_name) VALUES (6, 'fm-letter-status-rejected');
INSERT INTO status_images (id, image_name) VALUES (7, 'fm-letter-status-end');
INSERT INTO status_images (id, image_name) VALUES (8, 'fm-letter-status-newmail');
INSERT INTO status_images (id, image_name) VALUES (9, 'fm-letter-status-attr');
INSERT INTO status_images (id, image_name) VALUES (10, 'fm-letter-status-arev');
INSERT INTO status_images (id, image_name) VALUES (11, 'fm-letter-status-aval');
INSERT INTO status_images (id, image_name) VALUES (12, 'fm-letter-status-aimp');
INSERT INTO status_images (id, image_name) VALUES (13, 'fm-letter-status-imp');
INSERT INTO status_images (id, image_name) VALUES (14, 'fm-letter-status-aenv');
INSERT INTO status_images (id, image_name) VALUES (15, 'fm-letter-status-acla');
INSERT INTO status_images (id, image_name) VALUES (16, 'fm-letter-status-aarch');
INSERT INTO status_images (id, image_name) VALUES (17, 'fm-letter');
INSERT INTO status_images (id, image_name) VALUES (18, 'fm-letter-add');
INSERT INTO status_images (id, image_name) VALUES (19, 'fm-letter-search');
INSERT INTO status_images (id, image_name) VALUES (20, 'fm-letter-del');
INSERT INTO status_images (id, image_name) VALUES (21, 'fm-letter-incoming');
INSERT INTO status_images (id, image_name) VALUES (22, 'fm-letter-outgoing');
INSERT INTO status_images (id, image_name) VALUES (23, 'fm-letter-internal');
INSERT INTO status_images (id, image_name) VALUES (24, 'fm-file-fingerprint');
INSERT INTO status_images (id, image_name) VALUES (25, 'fm-classification-plan-l1');
INSERT INTO status_images (id, image_name) VALUES (26, 'fa-question');
INSERT INTO status_images (id, image_name) VALUES (27, 'fa-check');
INSERT INTO status_images (id, image_name) VALUES (28, 'fa-pause');
INSERT INTO status_images (id, image_name) VALUES (29, 'fa-mail-bulk');
INSERT INTO status_images (id, image_name) VALUES (30, 'fa-lightbulb');


INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (2, '[notification] Notifications événement', 'Notifications des événements système', '<p><font face="verdana,geneva" size="1">Bonjour [recipient.firstname] [recipient.lastname],</font></p>
<p><font face="verdana,geneva" size="1"> </font></p>
<p><font face="verdana,geneva" size="1">Voici la liste des &eacute;v&eacute;nements de l''application qui vous sont notifi&eacute;s ([notification.description]) :</font></p>
<table style="width: 800px; height: 36px;" border="0" cellspacing="1" cellpadding="1">
<tbody>
<tr>
<td style="width: 150px; background-color: #0099ff;"><font face="verdana,geneva" size="1"><strong><font color="#FFFFFF">Date</font></strong></font></td>
<td style="width: 150px; background-color: #0099ff;"><font face="verdana,geneva" size="1"><strong><font color="#FFFFFF">Utilisateur </font></strong></font><font face="verdana,geneva" size="1"><strong></strong></font></td>
<td style="width: 500px; background-color: #0099ff;"><font face="verdana,geneva" size="1"><strong><font color="#FFFFFF">Description</font></strong></font></td>
</tr>
<tr>
<td><font face="verdana,geneva" size="1">[events.event_date;block=tr;frm=dd/mm/yyyy hh:nn:ss]</font></td>
<td><font face="verdana,geneva" size="1">[events.user_id]</font></td>
<td><font face="verdana,geneva" size="1">[events.event_info]</font></td>
</tr>
</tbody>
</table>', 'HTML', NULL, NULL, '', 'notif_events', 'notifications', NULL, NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (5, '[notification courrier] Alerte 2', '[notification] Alerte 2', '<p><font face="arial,helvetica,sans-serif" size="2">Bonjour [recipient.firstname] [recipient.lastname],</font></p>
<p> </p>
<p><font face="arial,helvetica,sans-serif" size="2">Voici la liste des courriers dont la date limite de traitement est dépassée :n</font></p>
<table style="border: 1pt solid #000000; width: 1582px; height: 77px;" border="1" cellspacing="1" cellpadding="5" frame="box">
<tbody>
<tr>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Référence</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Origine</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Emetteur</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Date</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Objet</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Type</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#FFFFFF"><strong>Liens</strong></font></td>
</tr>
<tr>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.res_id]</font></td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.typist_label]</font></td>
<td>
<p><font face="arial,helvetica,sans-serif" size="2">[sender.company;block=tr] [sender.firstname] [sender.lastname] [sender.function] [sender.address_number] [sender.address_street] [sender.address_postcode] [sender.address_town]</font></p>
</td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.doc_date;block=tr;frm=dd/mm/yyyy]</font></td>
<td><font face="arial,helvetica,sans-serif" color="#FF0000"><strong><font size="2">[res_letterbox.subject]</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.type_label]</font></td>
<td><font face="arial,helvetica,sans-serif"><a href="[res_letterbox.linktoprocess]" name="traiter">traiter</a> <a href="[res_letterbox.linktodoc]" name="doc">Afficher</a></font></td>
</tr>
</tbody>
</table>', 'HTML', NULL, NULL, 'ODP: open_office_presentation', 'letterbox_events', 'notifications', NULL, NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (6, '[notification courrier] Alerte 1', '[notification] Alerte 1', '<p><font face="arial,helvetica,sans-serif" size="2">Bonjour [recipient.firstname] [recipient.lastname],</font></p>
<p> </p>
<p><font face="arial,helvetica,sans-serif" size="2"> </font></p>
<p> </p>
<p><font face="arial,helvetica,sans-serif" size="2">Voici la liste des courriers toujours en attente de traitement :</font></p>
<p> </p>
<table style="border: 1pt solid #000000; width: 1582px; height: 77px;" border="1" cellspacing="1" cellpadding="5" frame="box">
<tbody>
<tr>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Référence</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Origine</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif"><strong><font size="2">Emetteur</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Date</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Objet</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#000000"><strong>Type</strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2" color="#FFFFFF"><strong>Liens</strong></font></td>
</tr>
<tr>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.res_id]</font></td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.typist_label]</font></td>
<td>
<p><font face="arial,helvetica,sans-serif" size="2">[sender.company;block=tr] [sender.firstname] [sender.lastname] [sender.function] [sender.address_number] [sender.address_street] [sender.address_postcode] [sender.address_town]</font></p>
</td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.doc_date;block=tr;frm=dd/mm/yyyy]</font></td>
<td><font face="arial,helvetica,sans-serif" color="#FF0000"><strong><font size="2">[res_letterbox.subject]</font></strong></font></td>
<td><font face="arial,helvetica,sans-serif" size="2">[res_letterbox.type_label]</font></td>
<td><font face="arial,helvetica,sans-serif"><a href="[res_letterbox.linktoprocess]" name="traiter">traiter</a> <a href="[res_letterbox.linktodoc]" name="doc">Afficher</a></font></td>
</tr>
</tbody>
</table>', 'HTML', NULL, NULL, 'ODP: open_office_presentation', 'letterbox_events', 'notifications', NULL, NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (8, '[notification courrier] Nouvelle annotation', '[notification] Nouvelle annotation', '<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif;">Bonjour <strong>[recipient.firstname] [recipient.lastname]</strong>,</p>
<p>&nbsp;</p>
<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif;">Voici les nouvelles annotations sur les courriers suivants :</p>
<table style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif; border-collapse: collapse; width: 100%;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">R&eacute;f&eacute;rence</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Num</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Date</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Objet</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Note</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Contact</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">&nbsp;</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.res_id]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.# ;frm=0000]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.doc_date;block=tr;frm=dd/mm/yyyy]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.subject]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[notes.content;block=tr]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[sender.company;block=tr] [sender.firstname] [sender.lastname]</td>
<td style="border: 1px solid #ddd; padding: 8px; text-align: right;"><a style="text-decoration: none; background: #135f7f; padding: 5px; color: white; -webkit-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); -moz-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75);" href="[res_letterbox.linktodetail]" name="detail">D&eacute;tail</a> <a style="text-decoration: none; background: #135f7f; padding: 5px; color: white; -webkit-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); -moz-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75);" href="[res_letterbox.linktodoc]" name="doc">Afficher</a></td>
</tr>
</tbody>
</table>
<p>&nbsp;</p>
<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif; width: 100%; text-align: center; font-size: 9px; font-style: italic; opacity: 0.5;">Message g&eacute;n&eacute;r&eacute; via l''application MaarchCourrier</p>', 'HTML', NULL, NULL, 'ODP: open_office_presentation', 'notes', 'notifications', NULL, NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (900, '[TRT] Passer me voir', 'Passer me voir', 'Passer me voir à mon bureau, merci.', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (901, '[TRT] Compléter', 'Compléter', 'Le projet de réponse doit être complété/révisé sur les points suivants :

- ', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (902, '[AVIS] Demande avis', 'Demande avis', 'Merci de me fournir les éléments de langage pour répondre à ce courrier.', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (904, '[AVIS] Avis favorable', 'Avis favorable', 'Merci de répondre favorablement à la demande inscrite dans ce courrier', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (905, '[CLOTURE] Clôture pour REJET', 'Clôture pour REJET', 'Clôture pour REJET', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (906, '[CLOTURE] Clôture pour ABANDON', 'Clôture pour ABANDON', 'Clôture pour ABANDON', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (907, '[CLOTURE] Clôture RAS', 'Clôture RAS', 'Clôture NORMALE', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (908, '[CLOTURE] Clôture AUTRE', 'Clôture AUTRE', 'Clôture pour ce motif : ', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (909, '[REJET] Erreur affectation', 'Erreur affectation', 'Ce courrier ne semble pas concerner mon service', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (910, '[REJET] Anomalie de numérisation', 'Anomalie de numérisation', 'Le courrier présente des anomalies de numérisation', 'TXT', NULL, NULL, 'XLSX: demo_spreadsheet_msoffice', '', 'notes', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1033, 'AR EN MASSE TYPE SIMPLE', 'Cas d’une demande n’impliquant pas de décision implicite de l’administration', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception</strong></span></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
<p>Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. Il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''&eacute;tude des pi&egrave;ces fournies.</p>
<p>Si l''instruction de votre demande n&eacute;cessite des informations ou des pi&egrave;ces compl&eacute;mentaires, nos services vous en ferons la demande</p>
<p>&nbsp;</p>
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p>[userPrimaryEntity.entity_label]</p>
<p>Ville de Maarch-les-Bains</p>
<p>&nbsp;</p>
</div>', 'OFFICE_HTML', '2021/03/0001/', '0011_1443263267.docx', '', 'letterbox_attachment', 'acknowledgementReceipt', 'simple', NULL, '{"acknowledgementReceiptFrom": "destination"}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1034, 'AR EN MASSE TYPE SVA', 'Cas d’une demande impliquant une décision implicite d''acceptation de l’administration', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception de votre demande intervenant<br />dans le cadre d''une d&eacute;cision implicite d''acceptation<br /></strong></span></p>
<p>Num&eacute;ro d''enregistrement :<strong> [res_letterbox.alt_identifier]</strong></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''''&eacute;tude des pi&egrave;ces fournies.<br /><br />Votre demande est susceptible de faire l''objet d''''une d&eacute;cision implicite d''''acceptation en l''absence de r&eacute;ponse dans les jours suivant sa r&eacute;ception, soit le <strong>[res_letterbox.process_limit_date]</strong>.<br /><br />Si l''instruction de votre demande n&eacute;cessite des informations ou pi&egrave;ces compl&eacute;mentaires, la Ville vous contactera afin de les fournir, dans un d&eacute;lai de production qui sera fix&eacute;.<br /><br />Le cas &eacute;ch&eacute;ant, le d&eacute;lai de d&eacute;cision implicite d''acceptation ne d&eacute;butera qu''''apr&egrave;s la production des pi&egrave;ces demand&eacute;es.<br /><br />En cas de d&eacute;cision implicite d''''acceptation vous avez la possibilit&eacute; de demander au service charg&eacute; du dossier une attestation conform&eacute;ment aux dispositions de l''article 22 de la loi n&deg; 2000-321 du 12 avril 2000 relative aux droits des citoyens dans leurs relations avec les administrations modifi&eacute;e.
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p><span style="color: #236fa1;">Ville de Maarch-les-Bains</span><br />[userPrimaryEntity.entity_label]</p>
<p>Courriel : [userPrimaryEntity.email]<br />T&eacute;l&eacute;phone : [user.phone]</p>
</div>', 'OFFICE_HTML', NULL, NULL, 'DOCX: AR_Masse_SVA', 'letterbox_attachment', 'acknowledgementReceipt', 'sva', NULL, '{"acknowledgementReceiptFrom": "destination"}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1045, 'AR TYPE SVR - Courriel Manuel', 'A utiliser avec l''action "Générer les AR"', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception de votre demande intervenant<br />dans le cadre d''une d&eacute;cision implicite de rejet<br /></strong></span></p>
<p>Num&eacute;ro d''enregistrement :<strong> [res_letterbox.alt_identifier]</strong></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''''&eacute;tude des pi&egrave;ces fournies.<br /><br />Votre demande est susceptible de faire l''objet d''une d&eacute;cision implicite de rejet en l''absence de r&eacute;ponse dans les jours suivant sa r&eacute;ception, soit le <strong>[res_letterbox.process_limit_date]</strong>.<br /><br />Si l''instruction de votre demande n&eacute;cessite des informations ou pi&egrave;ces compl&eacute;mentaires, la Ville vous contactera afin de les fournir, dans un d&eacute;lai de production qui sera fix&eacute;.<br /><br />Dans ce cas, le d&eacute;lai de d&eacute;cision implicite de rejet serait alors suspendu le temps de produire les pi&egrave;ces demand&eacute;es.<br /><br />Si vous estimez que la d&eacute;cision qui sera prise par l''administration est contestable, vous pourrez formuler :<br /><br />- Soit un recours gracieux devant l''auteur de la d&eacute;cision<br />- Soit un recours hi&eacute;rarchique devant le Maire<br />- Soit un recours contentieux devant le Tribunal Administratif territorialement comp&eacute;tent.<br /><br />Le recours gracieux ou le recours hi&eacute;rarchique peuvent &ecirc;tre faits sans condition de d&eacute;lais.<br /><br />Le recours contentieux doit intervenir dans un d&eacute;lai de deux mois &agrave; compter de la notification de la d&eacute;cision.<br /><br />Toutefois, si vous souhaitez en cas de rejet du recours gracieux ou du recours hi&eacute;rarchique former un recours contentieux, ce recours gracieux ou hi&eacute;rarchique devra avoir &eacute;t&eacute; introduit dans le d&eacute;lai sus-indiqu&eacute; du recours contentieux.<br /><br />Vous conserverez ainsi la possibilit&eacute; de former un recours contentieux, dans un d&eacute;lai de deux mois &agrave; compter de la d&eacute;cision intervenue sur ledit recours gracieux ou hi&eacute;rarchique.<br />
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p><span style="color: #236fa1;">Ville de Maarch-les-Bains</span><br />[userPrimaryEntity.entity_label]</p>
<p>Courriel : [userPrimaryEntity.email]<br />T&eacute;l&eacute;phone : [user.phone]</p>
</div>', 'HTML', NULL, NULL, NULL, 'letterbox_attachment', 'sendmail', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1035, 'AR EN MASSE TYPE SVR', 'Cas d’une demande impliquant une décision implicite de rejet de l’administration', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception de votre demande intervenant<br />dans le cadre d''une d&eacute;cision implicite de rejet<br /></strong></span></p>
<p>Num&eacute;ro d''enregistrement :<strong> [res_letterbox.alt_identifier]</strong></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''''&eacute;tude des pi&egrave;ces fournies.<br /><br />Votre demande est susceptible de faire l''objet d''une d&eacute;cision implicite de rejet en l''absence de r&eacute;ponse dans les jours suivant sa r&eacute;ception, soit le <strong>[res_letterbox.process_limit_date]</strong>.<br /><br />Si l''instruction de votre demande n&eacute;cessite des informations ou pi&egrave;ces compl&eacute;mentaires, la Ville vous contactera afin de les fournir, dans un d&eacute;lai de production qui sera fix&eacute;.<br /><br />Dans ce cas, le d&eacute;lai de d&eacute;cision implicite de rejet serait alors suspendu le temps de produire les pi&egrave;ces demand&eacute;es.<br /><br />Si vous estimez que la d&eacute;cision qui sera prise par l''administration est contestable, vous pourrez formuler :<br /><br />- Soit un recours gracieux devant l''auteur de la d&eacute;cision<br />- Soit un recours hi&eacute;rarchique devant le Maire<br />- Soit un recours contentieux devant le Tribunal Administratif territorialement comp&eacute;tent.<br /><br />Le recours gracieux ou le recours hi&eacute;rarchique peuvent &ecirc;tre faits sans condition de d&eacute;lais.<br /><br />Le recours contentieux doit intervenir dans un d&eacute;lai de deux mois &agrave; compter de la notification de la d&eacute;cision.<br /><br />Toutefois, si vous souhaitez en cas de rejet du recours gracieux ou du recours hi&eacute;rarchique former un recours contentieux, ce recours gracieux ou hi&eacute;rarchique devra avoir &eacute;t&eacute; introduit dans le d&eacute;lai sus-indiqu&eacute; du recours contentieux.<br /><br />Vous conserverez ainsi la possibilit&eacute; de former un recours contentieux, dans un d&eacute;lai de deux mois &agrave; compter de la d&eacute;cision intervenue sur ledit recours gracieux ou hi&eacute;rarchique.<br />
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p><span style="color: #236fa1;">Ville de Maarch-les-Bains</span><br />[userPrimaryEntity.entity_label]</p>
<p>Courriel : [userPrimaryEntity.email]<br />T&eacute;l&eacute;phone : [user.phone]</p>
</div>', 'OFFICE_HTML', NULL, NULL, 'DOCX: AR_Masse_SVR', 'letterbox_attachment', 'acknowledgementReceipt', 'svr', NULL, '{"acknowledgementReceiptFrom": "destination"}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1036, 'SVE - Courriel de réorientation', 'Modèle de courriel de réorientation d''une saisine SVE', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>[destination.entity_label]<br /><br />T&eacute;l&eacute;phone : &nbsp;&nbsp; &nbsp;[user.phone]<br />Courriel : &nbsp;&nbsp;&nbsp; [destination.email]</p>
<p>[destination.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
Le [res_letterbox.doc_date], vous avez transmis par voie &eacute;lectronique &agrave; la Ville une demande qui ne rel&egrave;ve pas de sa comp&eacute;tence.<br /><br />Votre demande cit&eacute;e en objet de ce courriel a &eacute;t&eacute; transmise &agrave;</div>
<div class="is-node">&nbsp;</div>
<div class="is-node">(veuillez renseigner le nom de l''AUTORITE COMPETENTE).<br />
<p><br /><br /></p>
<p>&nbsp;</p>
<p>&nbsp;</p>
</div>', 'HTML', NULL, NULL, 'DOCX: AR_Masse_SVA', 'letterbox_attachment', 'sendmail', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1043, 'AR TYPE SIMPLE- Courriel Manuel', 'A utiliser avec l''action "Générer les AR"', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception</strong></span></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
<p>Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. Il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''&eacute;tude des pi&egrave;ces fournies.</p>
<p>Si l''instruction de votre demande n&eacute;cessite des informations ou des pi&egrave;ces compl&eacute;mentaires, nos services vous en ferons la demande</p>
<p>&nbsp;</p>
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p>[userPrimaryEntity.entity_label]</p>
<p>Ville de Maarch-les-Bains</p>
<p>&nbsp;</p>
</div>', 'HTML', NULL, NULL, NULL, 'letterbox_attachment', 'sendmail', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1044, 'AR TYPE SVA - Courriel Manuel', 'A utiliser avec l''action "Générer les AR"', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>&nbsp;</p>
<p><span style="color: #236fa1;"><strong>Accus&eacute; de r&eacute;ception de votre demande intervenant<br />dans le cadre d''une d&eacute;cision implicite d''acceptation<br /></strong></span></p>
<p>Num&eacute;ro d''enregistrement :<strong> [res_letterbox.alt_identifier]</strong></p>
<p>Service instructeur : <strong>[userPrimaryEntity.entity_label]</strong> <br />Courriel : [userPrimaryEntity.email]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Votre demande concernant :</p>
<p><strong>[res_letterbox.subject]</strong></p>
<p>&agrave; bien &eacute;t&eacute; r&eacute;ceptionn&eacute;e par nos services le [res_letterbox.admission_date].</p>
<p><br />La r&eacute;f&eacute;rence de votre dossier est : <strong>[res_letterbox.alt_identifier]</strong></p>
Le pr&eacute;sent accus&eacute; de r&eacute;ception atteste de la r&eacute;ception de votre demande. il ne pr&eacute;juge pas de la conformit&eacute; de son contenu qui d&eacute;pend entre autres de l''''&eacute;tude des pi&egrave;ces fournies.<br /><br />Votre demande est susceptible de faire l''objet d''''une d&eacute;cision implicite d''''acceptation en l''absence de r&eacute;ponse dans les jours suivant sa r&eacute;ception, soit le <strong>[res_letterbox.process_limit_date]</strong>.<br /><br />Si l''instruction de votre demande n&eacute;cessite des informations ou pi&egrave;ces compl&eacute;mentaires, la Ville vous contactera afin de les fournir, dans un d&eacute;lai de production qui sera fix&eacute;.<br /><br />Le cas &eacute;ch&eacute;ant, le d&eacute;lai de d&eacute;cision implicite d''acceptation ne d&eacute;butera qu''''apr&egrave;s la production des pi&egrave;ces demand&eacute;es.<br /><br />En cas de d&eacute;cision implicite d''''acceptation vous avez la possibilit&eacute; de demander au service charg&eacute; du dossier une attestation conform&eacute;ment aux dispositions de l''article 22 de la loi n&deg; 2000-321 du 12 avril 2000 relative aux droits des citoyens dans leurs relations avec les administrations modifi&eacute;e.
<p>Nous vous conseillons de conserver ce message jusqu''&agrave; la fin du traitement de votre dossier.</p>
<p>&nbsp;</p>
<p><span style="color: #236fa1;">Ville de Maarch-les-Bains</span><br />[userPrimaryEntity.entity_label]</p>
<p>Courriel : [userPrimaryEntity.email]<br />T&eacute;l&eacute;phone : [user.phone]</p>
</div>', 'HTML', NULL, NULL, NULL, 'letterbox_attachment', 'sendmail', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1041, 'PR - Invitation (Visa interne)', 'Projet de réponse invitation pour visa interne', NULL, 'OFFICE', '2021/03/0001/', '0001_742130848.docx', 'DOCX: PR02_INVITATION', 'letterbox_attachment', 'attachments', 'response_project', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1047, 'EC - Générique (Visa externe)', 'Enregistrement de courrier générique', NULL, 'OFFICE', '2021/03/0001/', '0005_1707546937.docx', 'DOCX: EC01_GENERIC', 'letterbox_attachment', 'indexingFile', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1048, 'PR - Générique (Visa externe)', 'Projet de réponse générique', NULL, 'OFFICE', '2021/03/0001/', '0008_1397704541.docx', 'DOCX: PR01_GENERIC', 'letterbox_attachment', 'attachments', 'response_project', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1038, 'EC - Générique (Visa interne)', 'Enregistrement de courrier générique', NULL, 'OFFICE', '2021/03/0001/', '0003_320653448.docx', 'DOCX: EC01_GENERIC', 'letterbox_attachment', 'indexingFile', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1040, 'PR - Générique (Visa interne)', 'Projet de réponse générique', NULL, 'OFFICE', '2021/03/0001/', '0006_1786637551.docx', 'DOCX: PR01_GENERIC', 'letterbox_attachment', 'attachments', 'response_project', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (1046, 'PR - Invitation (Visa externe)', 'Modèle invitation pour visa externe', NULL, 'OFFICE', '2021/03/0001/', '0002_705367294.docx', NULL, 'letterbox_attachment', 'attachments', 'response_project', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (20, 'Courriel d''accompagnement', 'Modèle de courriel d''accompagnement', '<div id="write" class="is-node"><br /><hr /><span style="color: #236fa1;">H&ocirc;tel de ville</span><br /><span style="color: #236fa1;">Place de la Libert&eacute;</span><br /><span style="color: #236fa1;">99000 Maarch-les-bains</span>
<p>[user.firstname] [user.lastname]<br />[userPrimaryEntity.role]<br />[userPrimaryEntity.entity_label]<br /><br />T&eacute;l&eacute;phone : &nbsp;&nbsp; &nbsp;[user.phone]<br />Courriel : &nbsp;&nbsp; &nbsp;[user.mail]</p>
<p>[userPrimaryEntity.address_town], le [datetime.date;frm=dddd dd mmmm yyyy (locale)]</p>
<hr />
<p>Bonjour,</p>
<p>Veuillez trouver en pi&egrave;ce jointe &agrave; ce courriel notre r&eacute;ponse &agrave; votre demande du [res_letterbox.admission_date].</p>
<p>Bien cordialement.</p>
<p>[user.firstname] [user.lastname]<br />[userPrimaryEntity.role]<br />[userPrimaryEntity.entity_label]<br /><br /></p>
<p>&nbsp;</p>
<p>&nbsp;</p>
</div>', 'HTML', NULL, NULL, 'DOCX: standard_nosign', 'letterbox_attachment', 'sendmail', 'all', NULL, '{}', 'TEMPLATES');
INSERT INTO templates (template_id, template_label, template_comment, template_content, template_type, template_path, template_file_name, template_style, template_datasource, template_target, template_attachment_type, subject, options, docserver_id) VALUES (7, '[notification courrier] Diffusion de courrier', 'Alerte de courriers présents dans les bannettes', '<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif;">Bonjour <strong>[recipient.firstname] [recipient.lastname]</strong>,</p>
<p>&nbsp;</p>
<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif;">Voici la liste des nouveaux courriers pr&eacute;sents dans MaarchCourrier :</p>
<table style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif; border-collapse: collapse; width: 100%;">
<tbody>
<tr>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">R&eacute;f&eacute;rence</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Emetteur</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Date</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Objet</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">Type</th>
<th style="border: 1px solid #ddd; padding: 8px; padding-top: 12px; padding-bottom: 12px; text-align: left; background-color: #135f7f; color: white;">&nbsp;</th>
</tr>
<tr>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.res_id]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[sender.company;block=tr] [sender.firstname] [sender.lastname][sender.function][sender.address_number][sender.address_street][sender.address_postcode][sender.address_town]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.doc_date;block=tr;frm=dd/mm/yyyy]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.subject]</td>
<td style="border: 1px solid #ddd; padding: 8px;">[res_letterbox.type_label]</td>
<td style="border: 1px solid #ddd; padding: 8px; text-align: right;"><a style="text-decoration: none; background: #135f7f; padding: 5px; color: white; -webkit-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); -moz-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75);" href="[res_letterbox.linktodetail]" name="detail">D&eacute;tail</a> <a style="text-decoration: none; background: #135f7f; padding: 5px; color: white; -webkit-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); -moz-box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75); box-shadow: 6px 4px 5px 0px rgba(0,0,0,0.75);" href="[res_letterbox.linktodoc]" name="doc">Afficher</a></td>
</tr>
</tbody>
</table>
<p>&nbsp;</p>
<p style="font-family: Trebuchet MS, Arial, Helvetica, sans-serif; width: 100%; text-align: center; font-size: 9px; font-style: italic; opacity: 0.5;">Message g&eacute;n&eacute;r&eacute; via l''application MaarchCourrier</p>', 'HTML', NULL, NULL, 'ODP: open_office_presentation', 'letterbox_events', 'notifications', NULL, NULL, '{}', 'TEMPLATES');


INSERT INTO templates_association (id, template_id, value_field) VALUES (1, 900, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (2, 901, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (3, 902, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (4, 904, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (5, 905, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (6, 906, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (7, 907, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (8, 908, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (9, 909, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (10, 910, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (11, 1033, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (12, 1034, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (572, 1046, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (573, 1046, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (15, 1035, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (574, 1046, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (575, 1046, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (576, 1046, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (577, 1046, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (20, 900, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (21, 901, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (22, 902, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (23, 904, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (24, 905, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (25, 906, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (26, 907, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (27, 908, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (28, 909, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (29, 910, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (30, 1033, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (31, 1034, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (578, 1046, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (579, 1046, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (34, 1035, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (580, 1046, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (581, 1046, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (582, 1046, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (583, 1046, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (39, 900, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (40, 901, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (41, 902, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (42, 904, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (43, 905, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (44, 906, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (45, 907, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (46, 908, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (47, 909, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (48, 910, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (49, 1033, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (50, 1034, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (584, 1046, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (585, 1046, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (53, 1035, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (586, 1046, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (587, 1046, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (588, 1046, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (589, 1046, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (58, 900, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (59, 901, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (60, 902, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (61, 904, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (62, 905, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (63, 906, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (64, 907, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (65, 908, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (66, 909, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (67, 910, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (68, 1033, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (69, 1034, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (72, 1035, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (77, 900, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (78, 901, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (79, 902, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (80, 904, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (81, 905, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (82, 906, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (83, 907, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (84, 908, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (85, 909, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (86, 910, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (87, 1033, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (88, 1034, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (91, 1035, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (96, 900, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (97, 901, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (98, 902, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (99, 904, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (100, 905, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (101, 906, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (102, 907, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (103, 908, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (104, 909, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (105, 910, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (106, 1033, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (107, 1034, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (110, 1035, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (115, 900, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (116, 901, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (117, 902, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (118, 904, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (119, 905, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (120, 906, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (121, 907, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (122, 908, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (123, 909, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (124, 910, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (125, 1033, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (126, 1034, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (129, 1035, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (134, 900, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (135, 901, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (136, 902, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (137, 904, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (138, 905, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (139, 906, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (140, 907, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (141, 908, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (142, 909, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (143, 910, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (144, 1033, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (145, 1034, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (148, 1035, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (153, 900, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (154, 901, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (155, 902, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (156, 904, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (157, 905, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (158, 906, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (159, 907, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (160, 908, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (161, 909, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (162, 910, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (163, 1033, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (164, 1034, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (590, 1041, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (591, 1041, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (167, 1035, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (592, 1041, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (593, 1041, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (594, 1041, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (595, 1041, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (172, 900, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (173, 901, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (174, 902, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (175, 904, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (176, 905, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (177, 906, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (178, 907, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (179, 908, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (180, 909, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (181, 910, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (182, 1033, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (183, 1034, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (596, 1041, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (597, 1041, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (186, 1035, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (598, 1041, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (599, 1041, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (600, 1041, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (601, 1041, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (191, 900, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (192, 901, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (193, 902, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (194, 904, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (195, 905, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (196, 906, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (197, 907, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (198, 908, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (199, 909, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (200, 910, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (201, 1033, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (202, 1034, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (602, 1041, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (603, 1041, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (205, 1035, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (604, 1041, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (605, 1041, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (606, 1041, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (607, 1041, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (210, 900, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (211, 901, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (212, 902, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (213, 904, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (214, 905, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (215, 906, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (216, 907, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (217, 908, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (218, 909, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (219, 910, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (220, 1033, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (221, 1034, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (224, 1035, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (229, 900, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (230, 901, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (231, 902, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (232, 904, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (233, 905, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (234, 906, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (235, 907, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (236, 908, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (237, 909, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (238, 910, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (239, 1033, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (240, 1034, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (243, 1035, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (248, 900, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (249, 901, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (250, 902, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (251, 904, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (252, 905, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (253, 906, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (254, 907, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (255, 908, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (256, 909, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (257, 910, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (258, 1033, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (259, 1034, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (262, 1035, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (267, 900, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (268, 901, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (269, 902, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (270, 904, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (271, 905, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (272, 906, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (273, 907, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (274, 908, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (275, 909, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (276, 910, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (277, 1033, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (278, 1034, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (281, 1035, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (286, 900, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (287, 901, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (288, 902, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (289, 904, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (290, 905, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (291, 906, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (292, 907, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (293, 908, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (294, 909, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (295, 910, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (296, 1033, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (297, 1034, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (300, 1035, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (305, 900, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (306, 901, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (307, 902, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (308, 904, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (309, 905, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (310, 906, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (311, 907, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (312, 908, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (313, 909, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (314, 910, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (315, 1033, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (316, 1034, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (319, 1035, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (324, 900, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (325, 901, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (326, 902, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (327, 904, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (328, 905, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (329, 906, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (330, 907, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (331, 908, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (332, 909, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (333, 910, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (334, 1033, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (335, 1034, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (338, 1035, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (343, 900, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (344, 901, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (345, 902, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (346, 904, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (347, 905, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (348, 906, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (349, 907, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (350, 908, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (351, 909, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (352, 910, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (353, 1033, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (354, 1034, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (357, 1035, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (362, 900, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (363, 901, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (364, 902, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (365, 904, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (366, 905, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (367, 906, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (368, 907, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (369, 908, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (370, 909, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (371, 910, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (372, 1033, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (373, 1034, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (376, 1035, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (499, 1048, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (500, 1048, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (501, 1048, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (502, 1048, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (503, 1048, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (504, 1048, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (505, 1048, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (506, 1048, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (507, 1048, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (508, 1048, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (509, 1048, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (510, 1048, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (511, 1048, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (512, 1048, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (513, 1048, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (514, 1048, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (515, 1048, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (516, 1048, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (517, 1048, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (518, 1038, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (519, 1038, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (520, 1038, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (521, 1038, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (522, 1038, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (523, 1038, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (524, 1038, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (525, 1038, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (526, 1038, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (527, 1038, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (528, 1038, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (529, 1038, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (530, 1038, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (531, 1038, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (532, 1038, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (533, 1038, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (534, 1038, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (535, 1038, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (536, 1047, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (537, 1047, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (538, 1047, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (539, 1047, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (540, 1047, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (541, 1047, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (542, 1047, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (543, 1047, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (544, 1047, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (545, 1047, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (546, 1047, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (547, 1047, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (548, 1047, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (549, 1047, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (550, 1047, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (551, 1047, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (552, 1047, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (553, 1047, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (554, 1040, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (555, 1040, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (556, 1040, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (557, 1040, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (558, 1040, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (559, 1040, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (560, 1040, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (561, 1040, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (562, 1040, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (563, 1040, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (564, 1040, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (565, 1040, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (566, 1040, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (567, 1040, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (568, 1040, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (569, 1040, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (570, 1040, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (571, 1040, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (627, 20, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (628, 20, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (629, 20, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (630, 20, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (631, 20, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (632, 20, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (633, 20, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (634, 20, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (635, 20, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (636, 20, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (637, 20, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (638, 20, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (639, 20, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (640, 20, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (641, 20, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (642, 20, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (643, 20, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (644, 20, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (645, 20, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (646, 20, 'VILLE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (667, 7, 'CAB');
INSERT INTO templates_association (id, template_id, value_field) VALUES (668, 7, 'CCAS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (669, 7, 'COR');
INSERT INTO templates_association (id, template_id, value_field) VALUES (670, 7, 'FIN');
INSERT INTO templates_association (id, template_id, value_field) VALUES (671, 7, 'DRH');
INSERT INTO templates_association (id, template_id, value_field) VALUES (672, 7, 'DSI');
INSERT INTO templates_association (id, template_id, value_field) VALUES (673, 7, 'DGA');
INSERT INTO templates_association (id, template_id, value_field) VALUES (674, 7, 'DGS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (675, 7, 'ELUS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (676, 7, 'PE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (677, 7, 'PCU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (678, 7, 'PSF');
INSERT INTO templates_association (id, template_id, value_field) VALUES (679, 7, 'PJS');
INSERT INTO templates_association (id, template_id, value_field) VALUES (680, 7, 'PJU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (681, 7, 'PSO');
INSERT INTO templates_association (id, template_id, value_field) VALUES (682, 7, 'PTE');
INSERT INTO templates_association (id, template_id, value_field) VALUES (683, 7, 'DSG');
INSERT INTO templates_association (id, template_id, value_field) VALUES (684, 7, 'COU');
INSERT INTO templates_association (id, template_id, value_field) VALUES (685, 7, 'SP');
INSERT INTO templates_association (id, template_id, value_field) VALUES (686, 7, 'VILLE');


INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (5, 16, 'myLastResources', 'list', 0, '#90caf9', '{"groupId": 2, "basketId": 3}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (9, 18, 'searchTemplate', 'chart', 1, '#ce93d8', '{"chartMode": "destination", "chartType": "pie", "searchTemplateId": 2}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (13, 4, 'myLastResources', 'list', 0, '#90caf9', '{"groupId": 2, "basketId": 3}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (2, 21, 'myLastResources', 'list', 0, '#80cbc4', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (43, 14, 'basket', 'chart', 2, '#90caf9', '{"groupId": 15, "basketId": 53, "chartMode": "destination", "chartType": "vertical-bar"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (22, 10, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (44, 7, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (24, 10, 'searchTemplate', 'chart', 2, '#90caf9', '{"chartMode": "destination", "chartType": "pie", "searchTemplateId": 4}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (26, 17, 'myLastResources', 'list', 0, '#a5d6a7', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (29, 19, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (31, 13, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (32, 23, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (33, 18, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (34, 21, 'basket', 'list', 1, '#ffab91', '{"groupId": 1, "basketId": 68}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (35, 10, 'basket', 'list', 1, '#ffab91', '{"groupId": 14, "basketId": 50}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (36, 17, 'basket', 'list', 1, '#ffcc80', '{"groupId": 15, "basketId": 50}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (37, 17, 'basket', 'chart', 2, '#90caf9', '{"groupId": 15, "basketId": 53, "chartMode": "destination", "chartType": "pie"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (38, 1, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (39, 1, 'basket', 'chart', 1, '#ce93d8', '{"groupId": 15, "basketId": 53, "chartMode": "destination", "chartType": "pie"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (47, 6, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (40, 14, 'myLastResources', 'list', 0, '#a5d6a7', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (41, 14, 'shortcut', 'summary', 1, '#90caf9', '{"privilegeId": "adv_search_mlb"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (46, 6, 'basket', 'list', 1, '#90caf9', '{"groupId": 4, "basketId": 62}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (45, 6, 'basket', 'list', 2, '#ffab91', '{"groupId": 4, "basketId": 50}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (48, 6, 'basket', 'chart', 3, '#ce93d8', '{"groupId": 4, "basketId": 53, "chartMode": "doctype", "chartType": "pie"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (49, 8, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (50, 8, 'basket', 'list', 1, '#a5d6a7', '{"groupId": 2, "basketId": 52}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (51, 12, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (52, 12, 'basket', 'chart', 1, '#90caf9', '{"groupId": 4, "basketId": 53, "chartMode": "doctype", "chartType": "pie"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (53, 3, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (54, 2, 'basket', 'list', 0, '#90caf9', '{"groupId": 2, "basketId": 49}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (55, 11, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (56, 9, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (57, 9, 'basket', 'chart', 1, '#90caf9', '{"groupId": 4, "basketId": 53, "chartMode": "doctype", "chartType": "pie"}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (58, 15, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (59, 19, 'basket', 'list', 1, '#ffab91', '{"groupId": 4, "basketId": 50}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (61, 25, 'myLastResources', 'list', 0, '#90caf9', '{}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (60, 25, 'basket', 'list', 1, '#ffab91', '{"groupId": 15, "basketId": 50}');
INSERT INTO tiles (id, user_id, type, view, "position", color, parameters) VALUES (62, 25, 'basket', 'chart', 2, '#90caf9', '{"groupId": 15, "basketId": 53, "chartMode": "doctype", "chartType": "pie"}');


INSERT INTO usergroup_content (user_id, group_id, role) VALUES (2, 2, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (5, 8, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (6, 4, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (8, 2, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (11, 2, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (18, 1, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (20, 2, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (21, 1, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (22, 10, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (24, 11, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (24, 13, '');
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (10, 14, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (13, 2, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 9, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 15, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 14, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 1, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 2, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (1, 15, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (17, 15, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (14, 15, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (9, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (16, 2, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (7, 9, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (23, 5, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (25, 15, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (19, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (15, 2, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (12, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (3, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (18, 4, NULL);
INSERT INTO usergroup_content (user_id, group_id, role) VALUES (4, 4, NULL);


INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (1, 'COURRIER', 'Opérateur de numérisation', true, '{"actions": ["538", "540", "22"], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 4}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (2, 'AGENT', 'Rédacteur', true, '{"actions": ["545"], "entities": [], "keywords": ["MY_ENTITIES"]}', '{"internalParapheur": 3}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (3, 'RESP_COURRIER', 'Superviseur Courrier', true, '{"actions": [], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 7}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (4, 'RESPONSABLE', 'Responsable', true, '{"actions": ["545"], "entities": [], "keywords": ["MY_ENTITIES", "ENTITIES_BELOW"]}', '{"internalParapheur": 8}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (5, 'ADMINISTRATEUR_N1', 'Admin. Fonctionnel N1', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 5}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (6, 'ADMINISTRATEUR_N2', 'Admin. Fonctionnel N2', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 14}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (7, 'DIRECTEUR', 'Directeur', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 12}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (8, 'ELU', 'Elu', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 10}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (9, 'CABINET', 'Cabinet', false, '{"actions": ["22", "540"], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 9}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (10, 'ARCHIVISTE', 'Archiviste', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 15}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (11, 'MAARCHTOGEC', 'Envoi dématérialisé', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 16}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (12, 'SERVICE', 'Service', false, '{"actions": [], "entities": [], "keywords": []}', '{"internalParapheur": 13}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (13, 'WEBSERVICE', 'Utilisateurs de WebService', true, '{"actions": ["20"], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 2}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (14, 'MAIRE', 'Maire', true, '{"actions": ["22"], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 11}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (15, 'ENCADREMENT', 'Encadrement', true, '{"actions": ["543"], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{"internalParapheur": 6}');
INSERT INTO usergroups (id, group_id, group_desc, can_index, indexation_parameters, external_id) VALUES (16, 'IA', 'Maarchie', false, '{"actions": [], "entities": [], "keywords": ["ALL_ENTITIES"]}', '{}');


INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'view_technical_infos', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'view_full_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'add_links', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_diffusion_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'entities_print_sep_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'use_mail_services', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_delete_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'add_new_version', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'view_version_letterbox', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'manage_tags_application', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'private_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', '_print_sep', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'physical_archive_print_sep_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'add_links', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'use_mail_services', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'add_new_version', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'view_version_letterbox', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'config_visa_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'config_visa_workflow_in_detail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'config_avis_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'config_avis_workflow_in_detail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'private_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'view_full_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'add_links', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'update_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'update_diffusion_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'update_diffusion_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'use_mail_services', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'view_documents_with_notes', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'add_new_version', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'view_version_letterbox', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'private_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'manage_numeric_package', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'add_links', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'use_mail_services', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'add_new_version', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'view_version_letterbox', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'config_visa_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'modify_visa_in_signatureBook', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'config_avis_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'config_avis_workflow_in_detail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'avis_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'private_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_groups', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_architecture', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_history_batch', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_status', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_actions', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_indexing_models', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_custom_fields', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_status_mail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_technical_infos', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_full_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'add_links', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_parameters', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_priorities', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_email_server', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_shippings', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_baskets', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'manage_entities', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_difflist_types', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_listmodels', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_diffusion_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_diffusion_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'entities_print_sep_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'use_mail_services', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_search', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'update_delete_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_documents_with_notes', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'add_new_version', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'view_version_letterbox', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'config_visa_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'config_visa_workflow_in_detail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'config_avis_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_templates', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'manage_tags_application', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'private_tag', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_notif', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', '_print_sep', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'physical_archive_print_sep_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'physical_archive_batch_manage', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_life_cycle', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'add_correspondent_in_shared_groups_on_profile', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'admin', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'view_full_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'update_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'admin_templates', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'sendmail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'export_seda_view', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAARCHTOGEC', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAARCHTOGEC', 'manage_numeric_package', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('WEBSERVICE', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_users', '{"groups": [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13]}');
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'manage_personal_data', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_mercure', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'add_correspondent_in_shared_groups_on_profile', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'create_public_indexing_models', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'update_diffusion_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'update_diffusion_except_recipient_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'update_diffusion_except_recipient_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'modify_visa_in_signatureBook', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'update_diffusion_except_recipient_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'update_diffusion_except_recipient_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'create_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'update_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'print_folder_doc', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'modify_visa_in_signatureBook', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'update_diffusion_indexing', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'update_diffusion_except_recipient_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'update_diffusion_except_recipient_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'avis_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_diffusion_except_recipient_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_diffusion_except_recipient_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('AGENT', 'update_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'update_diffusion_except_recipient_process', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'update_diffusion_except_recipient_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'update_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'config_visa_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'config_visa_workflow', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('DIRECTEUR', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'view_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'view_doc_history', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'view_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'freeze_retention_rule', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'set_binding_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'view_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ARCHIVISTE', 'view_resources', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'admin_users', '{"groups": [5, 6, 11, 12, 13, 1, 7, 15, 14, 4, 2, 8, 10, 9, 3]}');
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'admin_contacts', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'admin_architecture', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'update_status_mail', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'update_diffusion_details', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_attachments', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N1', 'admin_organization_email_signatures', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'adv_search_mlb', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'manage_entities', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ADMINISTRATEUR_N2', 'include_folders_and_followed_resources_perimeter', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('DIRECTEUR', 'sign_document', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('DIRECTEUR', 'visa_documents', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('COURRIER', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESP_COURRIER', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('RESPONSABLE', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('MAIRE', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ELU', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('ENCADREMENT', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('DIRECTEUR', 'download_proof_file', NULL);
INSERT INTO usergroups_services (group_id, service_id, parameters) VALUES ('CABINET', 'download_proof_file', NULL);


INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (5, 'ddur', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Dominique', 'DUR', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2MTcyOTMxNjMsInVzZXIiOnsiaWQiOjV9fQ.-xHs1HNXaF04o5inFZeCOSOuodW8vrsPcVqsaiPnNww", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2MTcyOTMzMzgsInVzZXIiOnsiaWQiOjV9fQ.jY7jDCHyojZScH2FEDst825Rk3-M1ZspQXg0P5ZwQfQ"]', NULL, 0, NULL, '[]', '{"internalParapheur": 5}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (20, 'jjonasz', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Jean', 'JONASZ', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM1NjEsInVzZXIiOnsiaWQiOjIwfX0.IVGLSgiDgKYiiyYtjVRDPeCD9xU5aoFl7OuFEEtzOZI"]', NULL, 0, NULL, '[]', '{"internalParapheur": 17}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (24, 'cchaplin', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Charlie', 'CHAPLIN', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'rest', '[]', NULL, 0, NULL, '[]', '{"internalParapheur": 19}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (9, 'bboule', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Bruno', 'BOULE', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM2MzEsInVzZXIiOnsiaWQiOjl9fQ.6a4ItKnrkNDRuJkkzJTmikC2OBmaDYz2LwAQHD3dSAw"]', NULL, 0, NULL, '[]', '{"internalParapheur": 6}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (15, 'ssaporta', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Sabrina', 'SAPORTA', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM2NjIsInVzZXIiOnsiaWQiOjE1fX0.RZzwuRQc46vxBZGae2RxPesgd1QeDgzEYCs4U4t4W6M"]', NULL, 0, NULL, '[]', '{"internalParapheur": 16}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (6, 'jjane', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Jenny', 'JANE', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTMzMDEsInVzZXIiOnsiaWQiOjZ9fQ.0VUOdu0eubr1BPER5L9wQ-MMMbURKBkwJN9YdTU4Mmc"]', NULL, 0, NULL, '[]', '{"maarchParapheur": 13, "internalParapheur": 13}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (7, 'eerina', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Edith', 'ERINA', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjEzMDcxMzEsInVzZXIiOnsiaWQiOjd9fQ.fit-dUVTItnQP-eT_PD4K_F1Ghm9MrAt4vcVpmeg_aM", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTMyMzAsInVzZXIiOnsiaWQiOjd9fQ.hns1yK75IyyY2yCIW6wPb9WgE6JGjPL1B7BWB9dXClw"]', NULL, 0, NULL, '[]', '{"internalParapheur": 7}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (14, 'sstar', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Suzanne', 'STAR', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTMxMDMsInVzZXIiOnsiaWQiOjE0fX0.mFDDs0JDPvPmyGWqUCwhFzIn03Cd-UEhuiC9QQ1ph20"]', NULL, 0, NULL, '[]', '{"internalParapheur": 15}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (8, 'kkaar', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Katy', 'KAAR', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM0MDUsInVzZXIiOnsiaWQiOjh9fQ.8FwyJa2XWLWO2mGd53Wb0syycjYUmoIqPPnK8eUKTws"]', NULL, 0, NULL, '[]', '{"internalParapheur": 4}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (4, 'nnataly', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Nancy', 'NATALY', '01 47 24 51 59', 'yourEmail@domain.com', 'NNA', '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM3MjIsInVzZXIiOnsiaWQiOjR9fQ.sT5NyBJpdmWX7DtSV5zupFC9Ggl8I3NzGEEG7RA0RpU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM3NzksInVzZXIiOnsiaWQiOjR9fQ.H9bC2C6Pd1zFIA28kA_lyJzXvMoSvCfrF4pPuIhG16E"]', NULL, 0, NULL, '[]', '{"internalParapheur": 20}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (12, 'ppruvost', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Pierre', 'PRUVOST', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM0NTksInVzZXIiOnsiaWQiOjEyfX0.TWTMGeUmRYCxJHMI1Ic0ZIJB4X9Wf8yMVADqIPiIpnQ"]', NULL, 0, NULL, '[]', '{"internalParapheur": 11}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (22, 'ggrand', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Georges', 'GRAND', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM1ODcsInVzZXIiOnsiaWQiOjIyfX0._qLj2SIGhEgofX0JdU91aYuN98fu1YpAXEw_jkN5_e0"]', NULL, 0, NULL, '[]', '{"internalParapheur": 18}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (11, 'aackermann', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Amanda', 'ACKERMANN', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM1OTgsInVzZXIiOnsiaWQiOjExfX0.LFmOiE64s27UDPSf4hzu_J2Lht4fx9LCnhtiACjJ_nY"]', NULL, 0, NULL, '[]', '{"internalParapheur": 8}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (2, 'ccordy', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Chloé', 'CORDY', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM1MjIsInVzZXIiOnsiaWQiOjJ9fQ.uu1QskDpIo86l9XIeSlOYknahgailahlkNye33sqFdE"]', NULL, 0, NULL, '[]', '{"internalParapheur": 25}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (3, 'ssissoko', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Sylvain', 'SISSOKO', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM0OTgsInVzZXIiOnsiaWQiOjN9fQ.UmTm79LortYDvU0aOh4SZb_G6Nh1m_It5SzLPZT1qRA"]', NULL, 0, NULL, '[]', '{"internalParapheur": 3}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (16, 'ccharles', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Charlotte', 'CHARLES', '01 47 24 51 59', 'yourEmail@domain.com', 'CCH', '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTY1NTYsInVzZXIiOnsiaWQiOjE2fX0.Z_kQgqpCamNA65uY12o8F8HF5w0TJazwzn7wJtvr3IY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM3ODcsInVzZXIiOnsiaWQiOjE2fX0.nZdnEx2mUuhIgpL7H6UrmSIv6u_GHGmWlKMxn0gZb-c"]', NULL, 0, NULL, '[]', '{"internalParapheur": 23}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (18, 'ddaull', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Denis', 'DAULL', NULL, 'yourEmail@domain.com', 'DDE', '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTExMDYsInVzZXIiOnsiaWQiOjE4fX0.TwG6QG9ex0QdXmZrfOsmbxNvtoWiBGPKiccjGs6Bw_8"]', NULL, 0, NULL, '[]', '{"internalParapheur": 21}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (10, 'ppetit', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Patricia', 'PETIT', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjEzMDcwNjksInVzZXIiOnsiaWQiOjEwfX0.O3G981RATvdXT38C8j34wq6pfmzNDwXKB5adrrlNPO4", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTYyNjQsInVzZXIiOnsiaWQiOjEwfX0.wNWCJmQkC9LHuLOxvvn594TiZBPDRbid-4qjf7416MY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTI5NjEsInVzZXIiOnsiaWQiOjEwfX0.Y0tmneYvcZWHFMmkWRKYcfsOo-mTTzRC9Lgn1ZeUOyc", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQyODUsInVzZXIiOnsiaWQiOjEwfX0.OgCaRwYswrEfB62wqhnFNEem7Bssblhdj2eJ9w675qQ", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ0NjQsInVzZXIiOnsiaWQiOjEwfX0.fBTpS3U3H3SoZeKNLUgWUsFp1gPboSOVPJ3BGwIK1bU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ1MDgsInVzZXIiOnsiaWQiOjEwfX0.9_9WWhm6cLpwBHDkvr6GETcXHzbXR8io1qqNwfxNUq8", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ2MTcsInVzZXIiOnsiaWQiOjEwfX0.McCCIy0NuCP5p2XGxmrriU4c8inlIwbo0LUnZ16FoNQ"]', NULL, 0, NULL, '[]', '{"maarchParapheur": 10, "internalParapheur": 10}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (17, 'mmanfred', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Martin', 'MANFRED', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTY0NjksInVzZXIiOnsiaWQiOjE3fX0.9GtO87eLMIgGcAjFO_b5tFh0L6Pf_mL5eQaKPlZV6sQ", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTMwMTEsInVzZXIiOnsiaWQiOjE3fX0.eNScgV5-GUmqCMtL-sFF_q7405IgvO0prNMegjmiRMU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM0NDYsInVzZXIiOnsiaWQiOjE3fX0.874EPByLholCTDZ2_mzQEZGzXVcuLSdSEYd-mt03v9Y"]', NULL, 0, NULL, '[]', '{"maarchParapheur": 12, "internalParapheur": 12}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (13, 'ttong', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Tony', 'TONG', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjEzMDU3MTMsInVzZXIiOnsiaWQiOjEzfX0.WQFyzcHeoZHAxCasuK40SohFPszpMaGlCqmIJ7e9pOA", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTcyODMsInVzZXIiOnsiaWQiOjEzfX0.U1e-8DmROIGANnBcnS1MmsAd5gZYSGB8cBbsg4g4wGQ", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM2NzQsInVzZXIiOnsiaWQiOjEzfX0._YPp6vY-xeWwDXlaM2eeIMFOZE_tdywB_4cCfIHs2_0", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQxMzksInVzZXIiOnsiaWQiOjEzfX0.wUuYp4j7bwiLQkZA28RXqYjvF8iD9DjBD74XTW9IVbo", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ0MTIsInVzZXIiOnsiaWQiOjEzfX0.d-nqM6hhVCHRPUN3gLkfb3IXFqCEeJ7IGAZ6C5PrMlE", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ1NDEsInVzZXIiOnsiaWQiOjEzfX0.suPAZGrpYrc4zrIbeff4jdOURLWgk2UczG5dV0_7qRc", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ2NDUsInVzZXIiOnsiaWQiOjEzfX0.moYf7T-OCZip453cWxqU2PYI5FC1fbUPe5em3KMFsgQ", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ2OTcsInVzZXIiOnsiaWQiOjEzfX0.1tia0CmaKlrK5l3itjeNP7O0Oszk9MvekupMCo8Cp5M", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ4MTYsInVzZXIiOnsiaWQiOjEzfX0.9vNq1avwBVmDXJy7Xbkc6gwHwQes9ReRb-2CLYtKnkE", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ5NDMsInVzZXIiOnsiaWQiOjEzfX0.cYTJo4Z125ufFmFQKJzCn7IZG5pvXKvKdeT51e_ZkOI", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ5NTksInVzZXIiOnsiaWQiOjEzfX0.RnFL2OdDQzbftaxRArcl0XybFWQ4G1CECDSQ-NQ_vdQ"]', NULL, 0, NULL, '[]', '{"internalParapheur": 14}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (1, 'rrenaud', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Robert', 'RENAUD', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTMwNjcsInVzZXIiOnsiaWQiOjF9fQ.FiHCAfHvX4AYhvv6_HfaINoK7qp7YsRVXpdyUgbsuU4", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM5MTUsInVzZXIiOnsiaWQiOjF9fQ.IANb9Vy4Ww1Tde4LbquyfEZV9UglfAXJJM3YUaK8CRU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ5MjQsInVzZXIiOnsiaWQiOjF9fQ.xOkH-tDV131U28QteFj_-XVcRPrty39Fg4qAD5Ub1cM"]', NULL, 0, NULL, '[]', '{"internalParapheur": 24}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (21, 'bblier', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Bernard', 'BLIER', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjEzMDU0MjUsInVzZXIiOnsiaWQiOjIxfX0.ZfIbtsrS5XZhKWuNj_kvRZ5hOycZZ6LHu9buT87EPzk", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTExNDAsInVzZXIiOnsiaWQiOjIxfX0.Myv_g7lboljM3VelJEOCqULr4d2gy-hWZwvqFHUZhD8", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTEyNjgsInVzZXIiOnsiaWQiOjIxfX0.KWndFpp3S5Zy4Yo-0Yhgv305Thvhr8zRHFo1ZGeJtgU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM1NzcsInVzZXIiOnsiaWQiOjIxfX0.o26PAKOxiazoN-uBd-RGYRRdj10TPhLPUdhTkc66-WA", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE4MTY4NzQsInVzZXIiOnsiaWQiOjIxfX0.A68Wjrrn8s18A_OgJAz-fNnzEZ3CUKSZMKMQ8BW5m6g"]', NULL, 0, NULL, '[]', '{"internalParapheur": 22}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (25, 'cclavier', '$2y$10$PdnOzvgNLR3HD6PE.BAH9O0MOrP0dH1CbnoC56NrFck1UGwG8lWvG', 'Christian', 'CLAVIER', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2024-07-15 13:58:55.127041', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTY3NDAsInVzZXIiOnsiaWQiOjI1fX0.EGtAmfxfIqu3I7yOvWqtabvPDOTspXBWz7A3KjdHuE8", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTcyNjksInVzZXIiOnsiaWQiOjI1fX0.gcF2BIh8HiYlr1fGN6Jc7MJrwkRdsZ5Su4RJOZkSArY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM2ODYsInVzZXIiOnsiaWQiOjI1fX0.y8IFRKy-jyV9w-rsQ3Y5jSLp_e8XQb_17jUb-ht2-zs", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQwMzgsInVzZXIiOnsiaWQiOjI1fX0.7IZb6dYkKD19nNPWR4k5uhdPqNQUrz81yyC5XYylysA", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQwOTYsInVzZXIiOnsiaWQiOjI1fX0.fnDG1rOUjZphmmxcb_mJfjmk_nI9ZgTtr4202oVCiRY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQyMzQsInVzZXIiOnsiaWQiOjI1fX0.-D1KBw4HL3kfMtlCV52PwvHL79a2oYdm9K5rFcDnPT8", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ1MjUsInVzZXIiOnsiaWQiOjI1fX0.RyOIDPsWIA5yQVoA34C-7x_6Wrs3_nTZ1_AYaro4zsU"]', NULL, 0, NULL, '[]', '{"internalParapheur": 26}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (19, 'bbain', '$2y$10$C.QSslBKD3yNMfRPuZfcaubFwPKiCkqqOUyAdOr5FSGKPaePwuEjG', 'Barbara', 'BAIN', NULL, 'yourEmail@domain.com', NULL, '{"documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'standard', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjEzMDcxNjAsInVzZXIiOnsiaWQiOjE5fX0.TYIR3Tll_XOKLYMw7-I_zC4GdNzl3OAyI4tL1-YSD5E", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTUxNTcsInVzZXIiOnsiaWQiOjE5fX0.hFDwjr6uJb_w2Z9fT9m64ACfaNEKRIcujJHO_gsGtiI", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTUyMzMsInVzZXIiOnsiaWQiOjE5fX0.gGwDEfoKtrPtaAzwAQTWhxDMv9CQ_QMNozBsuczMI_g", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTUzMDEsInVzZXIiOnsiaWQiOjE5fX0.19yUxwWzrgqpjlxK9DprOGifspGl0P3KN15pTKm_-i0", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE2NTYwMzMsInVzZXIiOnsiaWQiOjE5fX0.v9DSu0UZuBdNFfv2zZH6DCr7dOS3jidtdGKfJAckmV4", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM5MDMsInVzZXIiOnsiaWQiOjE5fX0.ySqTj3ToAaMNNUs_wPKGKldvYw4mR4LrMCJgTFVLRa0", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM5NzAsInVzZXIiOnsiaWQiOjE5fX0.E88-9uJrpE2w_UZrag-bqMHwYlXqyE1gPLnC-TP4gA4", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQyNjMsInVzZXIiOnsiaWQiOjE5fX0.dHAQSVYandOliqS8SEVJjEU5XuPzIfi8WUVhyPjWVxc", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQzOTMsInVzZXIiOnsiaWQiOjE5fX0.ei7xN-I9JZHFgdVfWUWj8VdA6JChwxzVTqk7qcFw3iY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ2MzEsInVzZXIiOnsiaWQiOjE5fX0.EXkwx-j5_aJUCa9y6ImEARE0yzKs32TApwjmaGw35Yc", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE4MTY4OTEsInVzZXIiOnsiaWQiOjE5fX0.688WK2W7y5R8uCP3w-2QnuK56GSdsdr9a-q94Z7PbvY"]', NULL, 0, NULL, '[]', '{"internalParapheur": 9}', '[]', NULL, '[]');
INSERT INTO users (id, user_id, password, firstname, lastname, phone, mail, initials, preferences, status, password_modification_date, mode, refresh_token, reset_token, failed_authentication, locked_until, authorized_api, external_id, feature_tour, absence, signature_substitutes) VALUES (23, 'superadmin', '$2y$10$WuC8UDqepwyeaWcAYvfC4e4HqxHg7UQuMY7fIvCoKxWUIEXDqcsHS', 'Admin', 'SUPER', '0147245159', 'yourEmail@domain.com', NULL, '{"homeGroups": [1, 14, 9, 15, 4, 2], "documentEdition": "onlyoffice"}', 'OK', '2021-03-24 10:17:02.66594', 'root_visible', '["eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTM5NDYsInVzZXIiOnsiaWQiOjIzfX0.58jmO-i97ivyLSBdA3nGxBMofuXMtf-u0wUVrpoKAzw", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQwNzIsInVzZXIiOnsiaWQiOjIzfX0.V31ST9_hVc3gteg8pJ64WxFwnEPUL61ntctoKWnLclU", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQxMTMsInVzZXIiOnsiaWQiOjIzfX0.nUJRha9LF5KKe1f4zQ2OUIEpS-3JupFP4cIHb_j0qQA", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ0MzQsInVzZXIiOnsiaWQiOjIzfX0.E4SHxC7Cfc8ZhcvL3PthU7LxTQTwGBvQF8BKXYWDu8Q", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ0NzcsInVzZXIiOnsiaWQiOjIzfX0.mUguY6j3yrIfX1afvj9wzHDwvbh2GwpHn7z1m-Q-wNA", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ2NjcsInVzZXIiOnsiaWQiOjIzfX0.6390W0Jv9ltQrqHVzR-iXK4cR74e2HYeQ58AuvXIHlQ", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTQ3NDEsInVzZXIiOnsiaWQiOjIzfX0.oMIblkaLo1d_9xqU7GXzzaAy02BbmkuiGq60Z6T9xUw", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE3NTUwMTgsInVzZXIiOnsiaWQiOjIzfX0.kasn6RU6BbRuN50AlABeZaG73b2_Ef2slTGbVh_w0a0", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE4MTY4NjQsInVzZXIiOnsiaWQiOjIzfX0.VqhpDaEBswYDE8_Uwawf5iS35N3AVdmGrzrAdrGaBpY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE4MjE2NDYsInVzZXIiOnsiaWQiOjIzfX0.UI43bAZi-ldyi5RR4StsBDwPqc5ujffldZ_3j5Em9dY", "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3MjE4MzA2NjYsInVzZXIiOnsiaWQiOjIzfX0.mTsDpd5u1hzwWPGeW6iLwz84_UBcA7FDgYL4OdqKRbU"]', NULL, 0, NULL, '[]', '{"internalParapheur": 1}', '["welcome", "email", "notification"]', NULL, '[]');


INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (922, 4, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (649, 5, 8, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (923, 4, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (924, 4, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (651, 6, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (834, 6, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (652, 9, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (925, 4, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (654, 23, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (655, 19, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (656, 2, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (657, 8, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (658, 11, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (835, 9, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (762, 23, 15, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (926, 4, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (927, 4, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (763, 1, 15, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (660, 20, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (837, 23, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (764, 17, 15, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (928, 4, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (929, 4, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (663, 23, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (664, 16, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (665, 13, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (666, 5, 8, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (930, 4, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (931, 4, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (668, 23, 15, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (932, 4, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (669, 1, 15, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (838, 19, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (767, 14, 15, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (933, 4, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (670, 17, 15, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (934, 4, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (673, 14, 15, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (674, 10, 14, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (675, 23, 14, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (677, 6, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (678, 9, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (680, 23, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (681, 19, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (682, 2, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (683, 8, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (684, 11, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (856, 25, 15, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (686, 20, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (857, 25, 15, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (858, 25, 15, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (859, 25, 15, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (860, 15, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (861, 15, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (862, 15, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (863, 15, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (864, 15, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (865, 15, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (866, 15, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (867, 15, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (868, 15, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (869, 15, 2, 'Basket_CouMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (883, 12, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (884, 12, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (885, 12, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (886, 12, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (887, 12, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (888, 12, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (889, 12, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (890, 12, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (891, 12, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (892, 12, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (893, 12, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (894, 12, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (895, 12, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (896, 3, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (897, 3, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (898, 3, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (899, 3, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (900, 3, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (901, 3, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (902, 3, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (903, 3, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (904, 3, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (905, 3, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (906, 3, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (907, 3, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (908, 3, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (909, 18, 4, 'Basket_Paraf', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (910, 18, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (911, 18, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (912, 18, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (913, 18, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (914, 18, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (915, 18, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (916, 18, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (917, 18, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (918, 18, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (919, 18, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (920, 18, 4, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (921, 18, 4, 'Basket_ParaphVisaSign', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (689, 23, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (769, 6, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (690, 16, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (772, 23, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (773, 19, 4, 'Basket_NewMyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (691, 13, 2, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (774, 18, 1, 'Basket_OutlookMails', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (775, 21, 1, 'Basket_OutlookMails', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (776, 23, 1, 'Basket_OutlookMails', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (777, 18, 1, 'Basket_Qualif', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (778, 21, 1, 'Basket_Qualif', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (779, 23, 1, 'Basket_Qualif', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (780, 2, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (781, 8, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (782, 11, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (784, 20, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (787, 23, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (788, 16, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (789, 13, 2, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (791, 6, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (792, 9, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (794, 23, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (795, 19, 4, 'Basket_AvisP_ATT', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (796, 18, 1, 'Basket_Ret', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (797, 21, 1, 'Basket_Ret', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (798, 23, 1, 'Basket_Ret', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (799, 2, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (800, 8, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (801, 11, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (803, 20, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (806, 23, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (807, 16, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (808, 13, 2, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (810, 6, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (811, 9, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (813, 23, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (814, 19, 4, 'Basket_ParaphRet', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (815, 2, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (816, 8, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (817, 11, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (819, 20, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (610, 2, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (611, 8, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (612, 11, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (614, 20, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (617, 23, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (618, 16, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (619, 13, 2, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (822, 23, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (823, 16, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (824, 13, 2, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (621, 23, 9, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (622, 7, 9, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (826, 6, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (623, 10, 14, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (827, 9, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (624, 23, 14, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (829, 23, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (830, 19, 4, 'Basket_ParaphSuivi', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (831, 23, 9, 'Basket_ValCab', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (832, 7, 9, 'Basket_ValCab', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (476, 22, 10, 'Basket_Archive', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (626, 6, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (627, 9, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (629, 23, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (630, 19, 4, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (632, 23, 15, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (633, 1, 15, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (634, 17, 15, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (637, 14, 15, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (638, 5, 8, 'Basket_CopieRecherche', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (639, 2, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (640, 8, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (641, 11, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (643, 20, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (646, 23, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (647, 16, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (648, 13, 2, 'Basket_Copie', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (693, 6, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (694, 9, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (696, 23, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (697, 19, 4, 'Basket_AvisP_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (698, 2, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (699, 8, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (700, 11, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (702, 20, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (705, 23, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (706, 16, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (707, 13, 2, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (709, 6, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (710, 9, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (712, 23, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (713, 19, 4, 'Basket_COU', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (715, 23, 15, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (716, 1, 15, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (717, 17, 15, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (720, 14, 15, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (722, 6, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (723, 9, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (725, 23, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (726, 19, 4, 'Basket_MyEntities', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (727, 2, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (728, 8, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (729, 11, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (731, 20, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (734, 23, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (735, 16, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (736, 13, 2, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (738, 6, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (739, 9, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (741, 23, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (742, 19, 4, 'Basket_Env', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (743, 2, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (744, 8, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (745, 11, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (747, 20, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (750, 23, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (751, 16, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (752, 13, 2, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (754, 6, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (755, 9, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (757, 23, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (758, 19, 4, 'Basket_Imp', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (759, 10, 14, 'Basket_ValMaire', true, NULL);
INSERT INTO users_baskets_preferences (id, user_serial_id, group_serial_id, basket_id, display, color) VALUES (760, 23, 14, 'Basket_ValMaire', true, NULL);


INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (2, 'DSI', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (3, 'DSI', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (5, 'ELUS', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (6, 'CCAS', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (7, 'CAB', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (8, 'DGA', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (9, 'PCU', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (10, 'VILLE', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (11, 'PSF', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (12, 'DRH', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (14, 'FIN', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (17, 'DGA', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (20, 'PJU', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (22, 'COR', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (24, 'VILLE', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (23, 'VILLE', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (23, 'CCAS', '', 'N');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (21, 'COU', 'Agent service courrier', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (18, 'DSG', 'Superviseur courrier', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (4, 'PSO', 'Responsable Pole Social', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (19, 'PJS', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (1, 'DGS', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (25, 'PJS', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (16, 'PTE', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (15, 'PE', '', 'Y');
INSERT INTO users_entities (user_id, entity_id, user_role, primary_entity) VALUES (13, 'SP', '', 'Y');


------------
-- INDEXING_MODELS_ENTITIES
------------
-- Set 'ALL_ENTITIES' keyword for every indexing model in indexing_models_entities
-- INSERT INTO indexing_models_entities (model_id, keyword) (SELECT models.id as model_id, 'ALL_ENTITIES' as keyword FROM indexing_models as models WHERE models.private = 'false');
------------
-- ENTITIES_FOLDERS
------------
TRUNCATE TABLE entities_folders;
INSERT INTO entities_folders (folder_id, entity_id, edition)
SELECT folders.id, entities.id, false
FROM folders, entities
WHERE 1=1;


SELECT setval('acknowledgement_receipts_id_seq', (SELECT max(id)+1 FROM acknowledgement_receipts), false);
SELECT setval('actions_id_seq', (SELECT max(id)+1 FROM actions), false);
SELECT setval('address_sectors_id_seq', (SELECT max(id)+1 FROM address_sectors), false);
SELECT setval('adr_attachments_id_seq', (SELECT max(id)+1 FROM adr_attachments), false);
SELECT setval('adr_letterbox_id_seq', (SELECT max(id)+1 FROM adr_letterbox), false);
SELECT setval('attachment_types_id_seq', (SELECT max(id)+1 FROM attachment_types), false);
SELECT setval('baskets_id_seq', (SELECT max(id)+1 FROM baskets), false);
SELECT setval('blacklist_id_seq', (SELECT max(id)+1 FROM blacklist), false);
SELECT setval('configurations_id_seq', (SELECT max(id)+1 FROM configurations), false);
SELECT setval('contacts_civilities_id_seq', (SELECT max(id)+1 FROM contacts_civilities), false);
SELECT setval('contacts_custom_fields_list_id_seq', (SELECT max(id)+1 FROM contacts_custom_fields_list), false);
SELECT setval('contacts_filling_id_seq', (SELECT max(id)+1 FROM contacts_filling), false);
SELECT setval('contacts_groups_id_seq', (SELECT max(id)+1 FROM contacts_groups), false);
SELECT setval('contacts_groups_lists_id_seq', (SELECT max(id)+1 FROM contacts_groups_lists), false);
SELECT setval('contacts_id_seq', (SELECT max(id)+1 FROM contacts), false);
SELECT setval('contacts_parameters_id_seq', (SELECT max(id)+1 FROM contacts_parameters), false);
SELECT setval('custom_fields_id_seq', (SELECT max(id)+1 FROM custom_fields), false);
SELECT setval('docservers_id_seq', (SELECT max(id)+1 FROM docservers), false);
SELECT setval('doctypes_first_level_id_seq', (SELECT max(doctypes_first_level_id)+1 FROM doctypes_first_level), false);
SELECT setval('doctypes_second_level_id_seq', (SELECT max(doctypes_second_level_id)+1 FROM doctypes_second_level), false);
SELECT setval('doctypes_type_id_seq', (SELECT max(type_id)+1 FROM doctypes), false);
SELECT setval('emails_id_seq', (SELECT max(id)+1 FROM emails), false);
SELECT setval('entities_folders_id_seq', (SELECT max(id)+1 FROM entities_folders), false);
SELECT setval('entities_id_seq', (SELECT max(id)+1 FROM entities), false);
SELECT setval('exports_templates_id_seq', (SELECT max(id)+1 FROM exports_templates), false);
SELECT setval('folders_id_seq', (SELECT max(id)+1 FROM folders), false);
SELECT setval('groupbasket_id_seq', (SELECT max(id)+1 FROM groupbasket), false);
SELECT setval('groupbasket_redirect_system_id_seq', (SELECT max(system_id)+1 FROM groupbasket_redirect), false);
SELECT setval('history_batch_id_seq', (SELECT max(batch_id)+1 FROM history_batch), false);
SELECT setval('history_id_seq', (SELECT max(id)+1 FROM history), false);
SELECT setval('indexing_models_fields_id_seq', (SELECT max(id)+1 FROM indexing_models_fields), false);
SELECT setval('indexing_models_id_seq', (SELECT max(id)+1 FROM indexing_models), false);
SELECT setval('indexing_models_entities_id_seq', (SELECT max(id)+1 FROM indexing_models_entities), false);
SELECT setval('list_templates_id_seq', (SELECT max(id)+1 FROM list_templates), false);
SELECT setval('list_templates_items_id_seq', (SELECT max(id)+1 FROM list_templates_items), false);
SELECT setval('listinstance_history_details_id_seq', (SELECT max(listinstance_history_details_id)+1 FROM listinstance_history_details), false);
SELECT setval('listinstance_history_id_seq', (SELECT max(listinstance_history_id)+1 FROM listinstance_history), false);
SELECT setval('listinstance_id_seq', (SELECT max(listinstance_id)+1 FROM listinstance), false);
SELECT setval('notes_entities_id_seq', (SELECT max(id)+1 FROM note_entities), false);
SELECT setval('notes_id_seq', (SELECT max(id)+1 FROM notes), false);
SELECT setval('notif_email_stack_seq', (SELECT max(email_stack_sid)+1 FROM notif_email_stack), false);
SELECT setval('notif_event_stack_seq', (SELECT max(event_stack_sid)+1 FROM notif_event_stack), false);
SELECT setval('notifications_seq', (SELECT max(notification_sid)+1 FROM notifications), false);
SELECT setval('password_history_id_seq', (SELECT max(id)+1 FROM password_history), false);
SELECT setval('password_rules_id_seq', (SELECT max(id)+1 FROM password_rules), false);
SELECT setval('redirected_baskets_id_seq', (SELECT max(id)+1 FROM redirected_baskets), false);
SELECT setval('registered_mail_issuing_sites_entities_id_seq', (SELECT max(id)+1 FROM registered_mail_issuing_sites_entities), false);
SELECT setval('registered_mail_issuing_sites_id_seq', (SELECT max(id)+1 FROM registered_mail_issuing_sites), false);
SELECT setval('registered_mail_number_range_id_seq', (SELECT max(id)+1 FROM registered_mail_number_range), false);
SELECT setval('registered_mail_resources_id_seq', (SELECT max(id)+1 FROM registered_mail_resources), false);
SELECT setval('res_attachment_res_id_seq', (SELECT max(res_id)+1 FROM res_attachments), false);
SELECT setval('res_id_mlb_seq', (SELECT max(res_id)+1 FROM res_letterbox), false);
SELECT setval('resource_contacts_id_seq', (SELECT max(id)+1 FROM resource_contacts), false);
SELECT setval('resources_folders_id_seq', (SELECT max(id)+1 FROM resources_folders), false);
SELECT setval('resources_tags_id_seq', (SELECT max(id)+1 FROM resources_tags), false);
SELECT setval('search_templates_id_seq', (SELECT max(id)+1 FROM search_templates), false);
SELECT setval('security_security_id_seq', (SELECT max(security_id)+1 FROM security), false);
SELECT setval('shipping_templates_id_seq', (SELECT max(id)+1 FROM shipping_templates), false);
SELECT setval('shippings_id_seq', (SELECT max(id)+1 FROM shippings), false);
SELECT setval('status_identifier_seq', (SELECT max(identifier)+1 FROM status), false);
SELECT setval('status_images_id_seq', (SELECT max(id)+1 FROM status_images), false);
SELECT setval('tags_id_seq', (SELECT max(id)+1 FROM tags), false);
SELECT setval('templates_association_id_seq', (SELECT max(id)+1 FROM templates_association), false);
SELECT setval('templates_seq', (SELECT max(template_id)+1 FROM templates), false);
SELECT setval('tiles_id_seq', (SELECT max(id)+1 FROM tiles), false);
SELECT setval('user_signatures_id_seq', (SELECT max(id)+1 FROM user_signatures), false);
SELECT setval('usergroups_id_seq', (SELECT max(id)+1 FROM usergroups), false);
SELECT setval('users_baskets_preferences_id_seq', (SELECT max(id)+1 FROM users_baskets_preferences), false);
SELECT setval('users_email_signatures_id_seq', (SELECT max(id)+1 FROM users_email_signatures), false);
SELECT setval('users_followed_resources_id_seq', (SELECT max(id)+1 FROM users_followed_resources), false);
SELECT setval('users_id_seq', (SELECT max(id)+1 FROM users), false);
SELECT setval('users_pinned_folders_id_seq', (SELECT max(id)+1 FROM users_pinned_folders), false);
