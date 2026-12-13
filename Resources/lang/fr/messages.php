<?php

return [
    'workspace_intro' => 'Trouvez des conversations par mot-clé, numéro de ticket, client ou filtres.',
    'search_filters' => 'Recherche et filtres',
    'reset_filters' => 'Tout réinitialiser',
    'more_filters' => 'Plus de filtres',
    'apply_filters' => 'Appliquer les filtres',
    'active_filter_count' => '{0} Aucun filtre appliqué|{1} :count filtre appliqué|[2,*] :count filtres appliqués',
    'applied_filters' => 'Filtres appliqués',
    'remove_filter' => 'Retirer :filter',
    'clear_filters' => 'Effacer les filtres',
    'page_number' => 'Page :page',
    'empty_hint' => 'Essayez un autre terme de recherche ou retirez un filtre.',
    'first_page' => 'Première page',
    // Page
    'page_title' => 'Recherche intelligente',
    'schema_missing' => 'La table des conversations FreeScout est indisponible.',
    'heading' => 'Recherche intelligente',

    // Form
    'query' => 'Requête',
    'query_placeholder' => 'Rechercher des conversations, clients, champs personnalisés…',
    'query_tip' => 'Astuce : #1234 privilégie le numéro de conversation FreeScout; 1234 privilégie l’ID interne. La recherche rapide vérifie d’abord les champs de conversation.',
    'search_message_content' => 'Rechercher dans les messages et les notes internes',
    'content_search_help' => 'La recherche approfondie du contenu s’exécute séparément et exige au moins :min caractères. Elle peut être plus lente sur les très grandes installations.',
    'content_search_custom_field_disabled' => 'La recherche approfondie du contenu est indisponible lorsqu’un champ personnalisé précis est sélectionné.',
    'content_search_unavailable' => 'La recherche dans le contenu des messages est indisponible sur cette installation.',

    'mailbox' => 'Boîte',
    'all_accessible_mailboxes' => 'Toutes les boîtes accessibles',

    'field' => 'Champ',
    'any_custom_field' => 'N’importe quel champ personnalisé',
    'loading_recent' => 'Chargement…',
    'loading_fields' => 'Chargement des champs…',

    'sort' => 'Trier',
    'updated_newest' => 'Mis à jour : plus récent',
    'updated_oldest' => 'Mis à jour : plus ancien',
    'ticket_highest' => 'Ticket # : plus élevé',
    'ticket_lowest' => 'Ticket # : plus bas',

    'status' => 'Statut',
    'deleted' => 'Supprimé',
    'any_status' => 'Tous les statuts',

    'folder' => 'Dossier',
    'any_folder' => 'Tous les dossiers',

    'assignee' => 'Attribué à',
    'any_assignee' => 'Tous les assignés',
    'unassigned' => 'Non attribué',

    'search' => 'Rechercher',

    // Meta / Results
    'query_too_short' => 'La requête est trop courte.',
    'content_query_too_short' => 'Les recherches dans le contenu des messages exigent au moins :min caractères.',
    'total_count' => ':count au total',
    'recent_conversations' => 'Conversations récentes',
    'results_count_text' => '{1} résultat|[2,*] résultats',
    'content_results' => 'Résultats du contenu des messages',
    'content_total_not_counted' => '(total exact non calculé)',
    'content_fallback_used' => 'Recherche approfondie automatique',

    'showing_on_page' => '(affichage de :count sur cette page)',
    'no_matches' => 'Aucune conversation correspondante trouvée.',

    // Table
    'conversation' => 'Conversation',
    'subject' => 'Objet',
    'no_subject' => '(sans objet)',
    'updated' => 'Mis à jour',

    // Pager
    'pagination' => 'Pages de résultats de recherche',
    'prev' => 'Préc.',
    'next' => 'Suiv.',

    // Inline topbar + suggest (JS)
    'inline_placeholder' => 'Rechercher…',
    'focus_search' => 'Mettre le focus sur la recherche',
    'advanced_search' => 'Recherche avancée',
    'advanced_hint' => 'Rechercher avec des filtres et plus d’options',
    'open_smart_search' => 'Ouvrir la recherche intelligente',
    'suggestions' => 'Suggestions',
    'search_smart_for' => 'Rechercher “:q”',
    'enter' => 'Entrée',

    'bulk_action' => 'Action groupée',
    'bulk_choose_action' => 'Choisir une action…',
    'bulk_assign' => 'Attribuer la sélection',
    'bulk_update_status' => 'Mettre à jour le statut',
    'bulk_add_note' => 'Ajouter une note interne',
    'bulk_choose_assignee' => 'Choisir un assigné…',
    'bulk_choose_status' => 'Choisir un statut…',
    'bulk_note' => 'Note interne',
    'bulk_note_placeholder' => 'Note interne pour les conversations sélectionnées…',
    'bulk_apply' => 'Appliquer',
    'bulk_processing' => 'Application…',
    'bulk_selected_count' => ':count sélectionné(s)',
    'bulk_select_visible' => 'Sélectionner les conversations visibles',
    'bulk_select_visible_short' => 'Tout sélectionner',
    'bulk_select_conversation' => 'Sélectionner la conversation #:id',
    'bulk_select_required' => 'Sélectionnez au moins une conversation.',
    'bulk_action_required' => 'Choisissez une action groupée.',
    'bulk_assignee_required' => 'Choisissez un assigné.',
    'bulk_status_required' => 'Choisissez un statut.',
    'bulk_note_too_long' => 'La note interne ne doit pas dépasser :max caractères.',
    'bulk_note_required' => 'Saisissez une note interne.',
    'bulk_success' => 'Action groupée terminée : :updated mis à jour, :skipped ignoré(s).',
    'bulk_success_with_warnings' => 'Action groupée terminée : :updated mis à jour, :skipped ignoré(s); :warnings mise(s) à jour ont eu un avertissement après enregistrement.',
    'bulk_no_updates' => 'Aucune conversation n’a été mise à jour.',
    'bulk_failed' => 'Échec de l’action groupée.',
    'recent_searches' => 'Recherches récentes',
];
