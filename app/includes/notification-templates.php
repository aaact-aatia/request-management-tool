<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath(__FILE__) === realpath((string) $_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(404);
    exit();
}

/**
 * Per-team GC Notify message templates (subject + body) for client and employee audiences.
 *
 * Resolution order at send time: team override -> global default (team_id = 0) -> built-in
 * fallback text in rmt_notification_subject_single_language()/rmt_notification_message_single_language().
 */

const RMT_NOTIFICATION_GLOBAL_TEAM_ID = 0;

/**
 * Events each audience is allowed to customize. Enforced server-side on save.
 */
function rmt_notification_events_for_audience(string $audience): array {
    if ($audience === 'client') {
        return ['request_created', 'resolved'];
    }

    if ($audience === 'employee') {
        return ['request_created', 'details_updated', 'ownership_changed', 'status_changed', 'reassigned', 'resolved', 'survey_completed'];
    }

    return [];
}

function rmt_notification_audiences(): array {
    return ['client', 'employee'];
}

function rmt_notification_is_valid_audience_event(string $audience, string $event): bool {
    return in_array($event, rmt_notification_events_for_audience($audience), true);
}

function rmt_notification_setting_fetch(mysqli $link, int $teamId, string $audience, string $event): ?array {
    if ($teamId <= RMT_NOTIFICATION_GLOBAL_TEAM_ID || !rmt_notification_is_valid_audience_event($audience, $event)) {
        return null;
    }

    return rmt_db_fetch_one(
        $link,
        'SELECT * FROM tblnotificationsettings WHERE team_id = ? AND audience = ? AND event = ? LIMIT 1',
        'iss',
        [$teamId, $audience, $event]
    );
}

function rmt_notification_enabled(mysqli $link, int $teamId, string $audience, string $event): bool {
    $setting = rmt_notification_setting_fetch($link, $teamId, $audience, $event);
    return $setting === null || (int) ($setting['enabled'] ?? 1) === 1;
}

function rmt_notification_setting_save(mysqli $link, int $teamId, string $audience, string $event, bool $enabled, int $updatedBy = 0): void {
    if ($teamId <= RMT_NOTIFICATION_GLOBAL_TEAM_ID || !rmt_notification_is_valid_audience_event($audience, $event)) {
        return;
    }

    rmt_db_execute(
        $link,
        'INSERT INTO tblnotificationsettings (team_id, audience, event, enabled, updatedby)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE enabled = VALUES(enabled), updatedby = VALUES(updatedby)',
        'issii',
        [$teamId, $audience, $event, $enabled ? 1 : 0, $updatedBy]
    );
}

function rmt_notification_log_skip(mysqli $link, int $triageId, int $teamId, string $audience, string $event, string $recipient): void {
    if (!rmt_notification_is_valid_audience_event($audience, $event)) {
        return;
    }

    rmt_db_execute(
        $link,
        'INSERT INTO tblnotificationlog (triageid, team_id, audience, event, recipient, result, createdby)
         VALUES (?, ?, ?, ?, ?, ?, ?)',
        'iissssi',
        [$triageId > 0 ? $triageId : null, $teamId > 0 ? $teamId : null, $audience, $event, $recipient, 'skipped_disabled', (int) ($_SESSION['pid'] ?? 0)]
    );

    if (function_exists('rmt_gcnotify_log_delivery')) {
        rmt_gcnotify_log_delivery([
            'triage_id' => $triageId,
            'team_id' => $teamId,
            'audience' => $audience,
            'event' => $event,
            'intended_recipient' => $recipient,
            'mode' => function_exists('rmt_notify_mode') ? rmt_notify_mode() : '',
            'result' => 'disabled',
        ]);
    }
}

function rmt_notification_should_send(mysqli $link, int $triageId, int $teamId, string $audience, string $event, string $recipient): bool {
    if (rmt_notification_enabled($link, $teamId, $audience, $event)) {
        return true;
    }

    rmt_notification_log_skip($link, $triageId, $teamId, $audience, $event, $recipient);
    error_log(sprintf('Notification disabled: skipped %s %s notification to %s.', $audience, $event, $recipient));
    return false;
}

/**
 * Reference list of placeholder tokens available to template editors, with labels for the UI.
 * Tokens map to keys already populated in the notification context arrays built by the send flows.
 */
function rmt_notification_placeholder_catalog(): array {
    return [
        ['token' => 'requestid', 'en' => 'Request ID', 'fr' => 'Numero de demande'],
        ['token' => 'requesttitle', 'en' => 'Request title', 'fr' => 'Titre de la demande'],
        ['token' => 'assignee', 'en' => 'Assigned employee name', 'fr' => 'Nom de la personne assignee'],
        ['token' => 'assigned_by', 'en' => 'Assigned by (person who made assignment)', 'fr' => 'Assignee par (personne ayant fait l\'assignation)'],
        ['token' => 'changed_by', 'en' => 'Status changed by', 'fr' => 'Statut modifie par'],
        ['token' => 'teamname', 'en' => 'Team name', 'fr' => 'Nom de l\'equipe'],
        ['token' => 'teamemail', 'en' => 'Team email address', 'fr' => 'Adresse courriel de l\'equipe'],
        ['token' => 'catalogue_name', 'en' => 'Catalogue/topic name', 'fr' => 'Nom du catalogue'],
        ['token' => 'service_name', 'en' => 'Service name', 'fr' => 'Nom du service'],
        ['token' => 'status_label', 'en' => 'Status label', 'fr' => 'Libelle du statut'],
        ['token' => 'status_from', 'en' => 'Previous status', 'fr' => 'Statut precedent'],
        ['token' => 'status_to', 'en' => 'New status', 'fr' => 'Nouveau statut'],
        ['token' => 'survey_overall', 'en' => 'Survey overall satisfaction rating', 'fr' => 'Note de satisfaction globale du sondage'],
        ['token' => 'survey_response', 'en' => 'Survey response time rating', 'fr' => 'Note du delai de reponse du sondage'],
        ['token' => 'client_fname', 'en' => 'Client first name', 'fr' => 'Prenom du client'],
        ['token' => 'client_lname', 'en' => 'Client last name', 'fr' => 'Nom de famille du client'],
        ['token' => 'url', 'en' => 'Link to the request', 'fr' => 'Lien vers la demande'],
        ['token' => 'survey_link_en', 'en' => 'Client survey link (English)', 'fr' => 'Lien du sondage client (anglais)'],
        ['token' => 'survey_link_fr', 'en' => 'Client survey link (French)', 'fr' => 'Lien du sondage client (francais)'],
    ];
}

/**
 * Replace {{token}} placeholders in editor-authored subject/body text with values from $context.
 */
function rmt_notification_render_template(string $template, array $context, string $language, string $recipientType = 'general'): string {
    $language = app_normalize_language($language);

    $paragraphs = preg_split('/\n\s*\n/', $template);
    if (is_array($paragraphs)) {
        $availableSurveyTokens = [];
        foreach (['en', 'fr'] as $surveyLanguage) {
            $surveyToken = 'survey_link_' . $surveyLanguage;
            if (!empty($context[$surveyToken])) {
                $availableSurveyTokens[] = $surveyToken;
            }
        }

        $template = implode("\n\n", array_values(array_filter($paragraphs, static function (string $paragraph) use ($availableSurveyTokens): bool {
            if (!preg_match('/\{\{\s*(survey_link_en|survey_link_fr)\s*\}\}/i', $paragraph, $matches)) {
                return true;
            }

            return in_array(strtolower($matches[1]), $availableSurveyTokens, true);
        })));
    }

    return preg_replace_callback('/\{\{\s*([a-z_]+)\s*\}\}/i', static function (array $matches) use ($context, $language): string {
        $token = strtolower($matches[1]);
        $localizedToken = $token . '_' . $language;
        $value = array_key_exists($localizedToken, $context)
            ? $context[$localizedToken]
            : ($context[$token] ?? '');

        return rmt_notification_escape((string) $value);
    }, $template);
}

/**
 * Look up an active template row for an exact scope (team/service/subservice all specified
 * explicitly, unused levels passed as 0). No fallback - use rmt_notification_template_resolve()
 * for send-time lookups.
 */
function rmt_notification_template_fetch(mysqli $link, int $teamId, string $audience, string $event, string $language, int $serviceId = 0, int $subserviceId = 0): ?array {
    return rmt_db_fetch_one(
        $link,
        'SELECT * FROM tblnotificationtemplates WHERE team_id = ? AND service_id = ? AND subservice_id = ? AND audience = ? AND event = ? AND language = ? AND status = 1 LIMIT 1',
        'iiisss',
        [$teamId, $serviceId, $subserviceId, $audience, $event, $language]
    );
}

/**
 * Resolve the template to use, most specific first: subservice override -> service override ->
 * team override -> global default (team_id = 0). Returns null when no admin-authored override
 * exists at any level (callers fall back to built-in text).
 */
function rmt_notification_template_resolve(mysqli $link, ?int $teamId, string $audience, string $event, string $language, int $serviceId = 0, int $subserviceId = 0): ?array {
    if ($subserviceId > 0) {
        $row = rmt_notification_template_fetch($link, RMT_NOTIFICATION_GLOBAL_TEAM_ID, $audience, $event, $language, 0, $subserviceId);
        if ($row !== null) {
            return $row;
        }
    }

    if ($serviceId > 0) {
        $row = rmt_notification_template_fetch($link, RMT_NOTIFICATION_GLOBAL_TEAM_ID, $audience, $event, $language, $serviceId, 0);
        if ($row !== null) {
            return $row;
        }
    }

    if ($teamId !== null && $teamId > RMT_NOTIFICATION_GLOBAL_TEAM_ID) {
        $row = rmt_notification_template_fetch($link, $teamId, $audience, $event, $language);
        if ($row !== null) {
            return $row;
        }
    }

    return rmt_notification_template_fetch($link, RMT_NOTIFICATION_GLOBAL_TEAM_ID, $audience, $event, $language);
}

/**
 * Effective owning team for a service/subservice, mirroring rmt_resolve_responsible_team_id()'s
 * contactid fallback chain (subservice -> service -> catalogue).
 */
function rmt_notification_owning_team_for_service(mysqli $link, int $serviceId): int {
    $row = rmt_db_fetch_one(
        $link,
        'SELECT COALESCE(NULLIF(s.contactid, 0), NULLIF(c.contactid, 0), 0) AS team_id
         FROM tblservices s JOIN tblcatalogue c ON c.id = s.catalogueid
         WHERE s.id = ?',
        'i',
        [$serviceId]
    );

    return (int) ($row['team_id'] ?? 0);
}

function rmt_notification_owning_team_for_subservice(mysqli $link, int $subserviceId): int {
    $row = rmt_db_fetch_one(
        $link,
        'SELECT COALESCE(NULLIF(ss.contactid, 0), NULLIF(s.contactid, 0), NULLIF(c.contactid, 0), 0) AS team_id
         FROM tblsubservices ss
         JOIN tblservices s ON s.id = ss.serviceid
         JOIN tblcatalogue c ON c.id = s.catalogueid
         WHERE ss.id = ?',
        'i',
        [$subserviceId]
    );

    return (int) ($row['team_id'] ?? 0);
}

/**
 * Services and subservices whose current effective owning team is $teamId, for the scope picker.
 * Each entry: ['type' => 'service'|'subservice', 'id' => int, 'label' => string].
 */
function rmt_notification_scopes_for_team(mysqli $link, int $teamId, string $lang): array {
    $nameField = ($lang === 'fr') ? 'namefr' : 'nameen';
    $scopes = [];

    $statement = rmt_db_execute(
        $link,
        "SELECT s.id, s.{$nameField} AS name, c.{$nameField} AS catalogue_name
         FROM tblservices s JOIN tblcatalogue c ON c.id = s.catalogueid
         WHERE s.status = 1 AND COALESCE(NULLIF(s.contactid, 0), NULLIF(c.contactid, 0), 0) = ?
         ORDER BY c.{$nameField} ASC, s.{$nameField} ASC",
        'i',
        [$teamId]
    );
    $result = mysqli_stmt_get_result($statement);
    while ($row = mysqli_fetch_assoc($result)) {
        $scopes[] = [
            'type' => 'service',
            'id' => (int) $row['id'],
            'label' => $row['catalogue_name'] . ' → ' . $row['name'],
        ];
    }
    mysqli_stmt_close($statement);

    $statement = rmt_db_execute(
        $link,
        "SELECT ss.id, ss.{$nameField} AS name, s.{$nameField} AS service_name, c.{$nameField} AS catalogue_name
         FROM tblsubservices ss
         JOIN tblservices s ON s.id = ss.serviceid
         JOIN tblcatalogue c ON c.id = s.catalogueid
         WHERE ss.status = 1 AND COALESCE(NULLIF(ss.contactid, 0), NULLIF(s.contactid, 0), NULLIF(c.contactid, 0), 0) = ?
         ORDER BY c.{$nameField} ASC, s.{$nameField} ASC, ss.{$nameField} ASC",
        'i',
        [$teamId]
    );
    $result = mysqli_stmt_get_result($statement);
    while ($row = mysqli_fetch_assoc($result)) {
        $scopes[] = [
            'type' => 'subservice',
            'id' => (int) $row['id'],
            'label' => $row['catalogue_name'] . ' → ' . $row['service_name'] . ' → ' . $row['name'],
        ];
    }
    mysqli_stmt_close($statement);

    return $scopes;
}

/**
 * True if the current session may manage templates for the given team (or the app-wide default).
 * The app-wide default (team_id = 0) is superadmin-only. Regular admins and
 * managers/team leads are scoped to real teams only.
 */
function rmt_notification_user_can_manage_team(mysqli $link, int $teamId): bool {
    if ($teamId === RMT_NOTIFICATION_GLOBAL_TEAM_ID) {
        return isSuperAdmin();
    }

    $atype = (int) ($_SESSION['atype'] ?? 0);

    if ($atype === 3) {
        if (isRoleTestMode() && !empty($_SESSION['test_team_ids'])) {
            $testTeamIds = array_values(array_filter(array_map('intval', explode(',', (string) $_SESSION['test_team_ids']))));
            return in_array($teamId, $testTeamIds, true);
        }

        $managedTeams = $_SESSION['team'] ?? [];
        if (is_array($managedTeams) && in_array((string) $teamId, $managedTeams, true)) {
            return true;
        }

        $row = rmt_db_fetch_one(
            $link,
            'SELECT id FROM tblteams WHERE id = ? AND team_lead_user_id = ? AND status = 1 LIMIT 1',
            'ii',
            [$teamId, (int) ($_SESSION['pid'] ?? 0)]
        );
        return $row !== null;
    }

    if ($atype === 4) {
        if (isRoleTestMode() && !empty($_SESSION['test_team_ids'])) {
            $testTeamIds = array_values(array_filter(array_map('intval', explode(',', (string) $_SESSION['test_team_ids']))));
            return in_array($teamId, $testTeamIds, true);
        }

        $row = rmt_db_fetch_one(
            $link,
            'SELECT id FROM tblteams WHERE id = ? AND team_lead_user_id = ? AND status = 1 LIMIT 1',
            'ii',
            [$teamId, (int) ($_SESSION['pid'] ?? 0)]
        );
        return $row !== null;
    }

    if (rmt_has_admin_access()) {
        return true;
    }

    return false;
}

/**
 * Same permission check as rmt_notification_user_can_manage_team(), but for a service or
 * subservice scoped template: the check is against that service/subservice's current owning
 * team, not the team the editor started from (ownership can differ or drift over time).
 */
function rmt_notification_user_can_manage_scope(mysqli $link, int $teamId, int $serviceId = 0, int $subserviceId = 0): bool {
    if ($subserviceId > 0) {
        return rmt_notification_user_can_manage_team($link, rmt_notification_owning_team_for_subservice($link, $subserviceId));
    }

    if ($serviceId > 0) {
        return rmt_notification_user_can_manage_team($link, rmt_notification_owning_team_for_service($link, $serviceId));
    }

    return rmt_notification_user_can_manage_team($link, $teamId);
}

/**
 * Teams the current session may manage templates for. Superadmins additionally see the
 * app-wide default (team_id = 0); regular admins and managers/team leads only see real teams.
 * Each entry: ['id' => int, 'nameen' => string, 'namefr' => string].
 */
function rmt_notification_manageable_teams(mysqli $link): array {
    $atype = (int) ($_SESSION['atype'] ?? 0);
    $isTeamScopedRole = in_array($atype, [3, 4], true);
    $isAdminUser = !$isTeamScopedRole && rmt_has_admin_access();

    if ($isAdminUser) {
        $teams = [];

        if (isSuperAdmin()) {
            $teams[] = [
                'id' => RMT_NOTIFICATION_GLOBAL_TEAM_ID,
                'nameen' => 'App-wide default',
                'namefr' => 'Modele par defaut de l\'application',
            ];
        }

        $statement = rmt_db_execute($link, 'SELECT id, nameen, namefr FROM tblteams WHERE status = 1 ORDER BY nameen ASC');
        $result = mysqli_stmt_get_result($statement);
        while ($row = mysqli_fetch_assoc($result)) {
            $teams[] = ['id' => (int) $row['id'], 'nameen' => $row['nameen'], 'namefr' => $row['namefr']];
        }
        mysqli_stmt_close($statement);

        return $teams;
    }

    $teams = [];

    if ($atype === 3) {
        $managedTeamIds = isRoleTestMode() && !empty($_SESSION['test_team_ids'])
            ? array_values(array_filter(array_map('intval', explode(',', (string) $_SESSION['test_team_ids']))))
            : array_values(array_filter(array_map('intval', (array) ($_SESSION['team'] ?? []))));
        foreach ($managedTeamIds as $teamId) {
            $row = rmt_db_fetch_one($link, 'SELECT id, nameen, namefr FROM tblteams WHERE id = ? AND status = 1 LIMIT 1', 'i', [$teamId]);
            if ($row !== null) {
                $teams[] = ['id' => (int) $row['id'], 'nameen' => $row['nameen'], 'namefr' => $row['namefr']];
            }
        }

        if (isRoleTestMode() && !empty($_SESSION['test_team_ids'])) {
            return $teams;
        }

        $statement = rmt_db_execute(
            $link,
            'SELECT id, nameen, namefr FROM tblteams WHERE team_lead_user_id = ? AND status = 1 ORDER BY nameen ASC',
            'i',
            [(int) ($_SESSION['pid'] ?? 0)]
        );
        $result = mysqli_stmt_get_result($statement);
        while ($row = mysqli_fetch_assoc($result)) {
            $team = ['id' => (int) $row['id'], 'nameen' => $row['nameen'], 'namefr' => $row['namefr']];
            if (!in_array($team, $teams, true)) {
                $teams[] = $team;
            }
        }
        mysqli_stmt_close($statement);
    } elseif ($atype === 4 && isRoleTestMode() && !empty($_SESSION['test_team_ids'])) {
        $testTeamIds = array_values(array_filter(array_map('intval', explode(',', (string) $_SESSION['test_team_ids']))));
        foreach ($testTeamIds as $teamId) {
            $row = rmt_db_fetch_one($link, 'SELECT id, nameen, namefr FROM tblteams WHERE id = ? AND status = 1 LIMIT 1', 'i', [$teamId]);
            if ($row !== null) {
                $teams[] = ['id' => (int) $row['id'], 'nameen' => $row['nameen'], 'namefr' => $row['namefr']];
            }
        }
    } elseif ($atype === 4) {
        $statement = rmt_db_execute(
            $link,
            'SELECT id, nameen, namefr FROM tblteams WHERE team_lead_user_id = ? AND status = 1 ORDER BY nameen ASC',
            'i',
            [(int) ($_SESSION['pid'] ?? 0)]
        );
        $result = mysqli_stmt_get_result($statement);
        while ($row = mysqli_fetch_assoc($result)) {
            $teams[] = ['id' => (int) $row['id'], 'nameen' => $row['nameen'], 'namefr' => $row['namefr']];
        }
        mysqli_stmt_close($statement);
    }

    return $teams;
}
