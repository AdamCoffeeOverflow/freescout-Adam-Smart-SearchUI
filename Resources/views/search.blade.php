@extends('layouts.app')

@section('title', __('adamsmartsearchui::messages.page_title'))

@section('content')
<div class="container adamsmartsearchui-page">
    <header class="smart-workspace-header">
        <h2 class="page-heading"><i class="glyphicon glyphicon-search" aria-hidden="true"></i> {{ __('adamsmartsearchui::messages.advanced_search') }}</h2>
        <p>{{ __('adamsmartsearchui::messages.workspace_intro') }}</p>
    </header>

    @if ($error)
        <div class="alert alert-danger" role="alert">{{ $error }}</div>
    @endif

    @php
        $filterCount = (int)($mailboxId !== 0) + (int)($status !== -1) + (int)($assigneeId !== 0) + (int)($folderId !== 0) + (int)($fieldId !== 0) + (int)!empty($searchContent) + (int)(($sort ?? 'updated_desc') !== 'updated_desc');
        $extraCount = (int)($folderId !== 0) + (int)($fieldId !== 0) + (int)!empty($searchContent);
        $mailboxNames = [];
        foreach (($mailboxes ?? collect()) as $mb) {
            $mailboxNames[(int)$mb->id] = $mb->name;
        }
        $folderNames = [];
        foreach (($folders ?? []) as $f) {
            $folderNames[(int)$f['id']] = $f['name'];
        }
        $assigneeNames = [];
        foreach (($assignees ?? []) as $assignee) {
            $assigneeNames[(int)$assignee['id']] = $assignee['name'];
        }
        $sortKeys = ['updated_desc' => 'updated_newest', 'updated_asc' => 'updated_oldest', 'id_desc' => 'ticket_highest', 'id_asc' => 'ticket_lowest'];
        $currentParams = ['advanced' => 1, 'q' => $q, 'mailbox_id' => $mailboxId, 'status' => $status, 'assignee_id' => $assigneeId, 'folder_id' => $folderId, 'field_id' => $fieldId, 'sort' => $sort, 'search_content' => !empty($searchContent) ? 1 : 0];
        $activeFilters = [];
        if ($mailboxId) $activeFilters['mailbox_id'] = [__('adamsmartsearchui::messages.mailbox'), $mailboxNames[$mailboxId] ?? '', 0];
        if ($status !== -1) $activeFilters['status'] = [__('adamsmartsearchui::messages.status'), $statusOptions[$status] ?? '', -1];
        if ($assigneeId) $activeFilters['assignee_id'] = [__('adamsmartsearchui::messages.assignee'), $assigneeId === -1 ? __('adamsmartsearchui::messages.unassigned') : ($assigneeNames[$assigneeId] ?? ''), 0];
        if ($folderId) $activeFilters['folder_id'] = [__('adamsmartsearchui::messages.folder'), $folderNames[$folderId] ?? '', 0];
        if ($fieldId) $activeFilters['field_id'] = [__('adamsmartsearchui::messages.field'), $selectedField['name'] ?? '', 0];
        if (!empty($searchContent)) $activeFilters['search_content'] = [__('adamsmartsearchui::messages.search_message_content'), '', 0];
        if (($sort ?? 'updated_desc') !== 'updated_desc') $activeFilters['sort'] = [__('adamsmartsearchui::messages.sort'), __('adamsmartsearchui::messages.'.($sortKeys[$sort] ?? 'updated_newest')), 'updated_desc'];
    @endphp

    <section class="panel panel-default smart-search-panel" aria-label="{{ __('adamsmartsearchui::messages.search_filters') }}">
        <div class="panel-body">
            <form method="GET" action="{{ route('adamsmartsearchui.search') }}" class="adamsmartsearch-form">
                <input type="hidden" name="advanced" value="1">
                <label for="smart-query">{{ __('adamsmartsearchui::messages.query') }}</label>
                <div class="smart-query-row">
                    <input type="search" id="smart-query" class="form-control" name="q" value="{{ $q }}"
                        placeholder="{{ __('adamsmartsearchui::messages.query_placeholder') }}" autocomplete="off"
                        aria-describedby="smart-query-tip" @if(!$q && !$filterCount) autofocus @endif>
                    <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-search" aria-hidden="true"></i> {{ __('adamsmartsearchui::messages.search') }}</button>
                    <a class="btn btn-default" href="{{ route('adamsmartsearchui.search', ['advanced' => 1]) }}">{{ __('adamsmartsearchui::messages.reset_filters') }}</a>
                </div>
                <p class="help-block" id="smart-query-tip">{{ __('adamsmartsearchui::messages.query_tip') }}</p>

                <div class="smart-filter-grid">
                    <div class="smart-filter">
                        <label for="smart-mailbox_id">{{ __('adamsmartsearchui::messages.mailbox') }}</label>
                        <select class="form-control" id="smart-mailbox_id" name="mailbox_id">
                            <option value="0">{{ __('adamsmartsearchui::messages.all_accessible_mailboxes') }}</option>
                            @foreach (($mailboxes ?? collect()) as $mb)
                                <option value="{{ $mb->id }}" @if((int)$mailboxId === (int)$mb->id) selected @endif>{{ $mb->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="smart-filter">
                        <label for="smart-status">{{ __('adamsmartsearchui::messages.status') }}</label>
                        <select class="form-control" id="smart-status" name="status">
                            <option value="-1" @if((int)($status ?? -1) === -1) selected @endif>{{ __('adamsmartsearchui::messages.any_status') }}</option>
                            @foreach (($statusOptions ?? []) as $code => $label)
                                <option value="{{ $code }}" @if((int)($status ?? -1) === (int)$code) selected @endif>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="smart-filter">
                        <label for="smart-assignee_id">{{ __('adamsmartsearchui::messages.assignee') }}</label>
                        <select class="form-control" id="smart-assignee_id" name="assignee_id">
                            <option value="0" @if((int)($assigneeId ?? 0) === 0) selected @endif>{{ __('adamsmartsearchui::messages.any_assignee') }}</option>
                            <option value="-1" @if((int)($assigneeId ?? 0) === -1) selected @endif>{{ __('adamsmartsearchui::messages.unassigned') }}</option>
                            @foreach (($assignees ?? []) as $assignee)
                                <option value="{{ $assignee['id'] }}" @if((int)($assigneeId ?? 0) === (int)$assignee['id']) selected @endif>{{ $assignee['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="smart-filter">
                        <label for="smart-sort">{{ __('adamsmartsearchui::messages.sort') }}</label>
                        <select class="form-control" id="smart-sort" name="sort">
                            <option value="updated_desc" @if(($sort ?? 'updated_desc') === 'updated_desc') selected @endif>{{ __('adamsmartsearchui::messages.updated_newest') }}</option>
                            <option value="updated_asc" @if(($sort ?? 'updated_desc') === 'updated_asc') selected @endif>{{ __('adamsmartsearchui::messages.updated_oldest') }}</option>
                            <option value="id_desc" @if(($sort ?? 'updated_desc') === 'id_desc') selected @endif>{{ __('adamsmartsearchui::messages.ticket_highest') }}</option>
                            <option value="id_asc" @if(($sort ?? 'updated_desc') === 'id_asc') selected @endif>{{ __('adamsmartsearchui::messages.ticket_lowest') }}</option>
                        </select>
                    </div>
                </div>

                <details class="smart-more-filters" @if($extraCount) open @endif>
                    <summary>{{ __('adamsmartsearchui::messages.more_filters') }} @if($extraCount)<span class="smart-filter-count">{{ $extraCount }}</span>@endif</summary>
                    <div class="smart-filter-grid smart-extra-grid">
                    <div class="smart-filter">
                        <label for="smart-folder_id">{{ __('adamsmartsearchui::messages.folder') }}</label>
                        <select class="form-control" id="smart-folder_id" name="folder_id" @if(empty($foldersOk)) disabled @endif>
                            <option value="0" @if((int)($folderId ?? 0) === 0) selected @endif>{{ __('adamsmartsearchui::messages.any_folder') }}</option>
                            @if (!empty($foldersOk) && !empty($folders) && is_array($folders))
                                @foreach ($folders as $f)
                                    <option value="{{ $f['id'] }}" @if((int)($folderId ?? 0) === (int)$f['id']) selected @endif>{{ $f['name'] }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="smart-filter">
                        <label for="smart-field_id">{{ __('adamsmartsearchui::messages.field') }}</label>
                        <select class="form-control" id="smart-field_id" name="field_id">
                            <option value="0">{{ __('adamsmartsearchui::messages.any_custom_field') }}</option>
                            @foreach ($fields as $f)
                                <option value="{{ $f['id'] }}" @if((int)$fieldId === (int)$f['id']) selected @endif>{{ $f['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    </div>
                    <div class="smart-content-option">
                        <label class="checkbox-inline adamsmartsearchui-content-search-option">
                            <input type="checkbox" name="search_content" value="1"
                                @if(!empty($searchContent)) checked @endif
                                @if(empty($contentSearchAvailable) || !empty($fieldId)) disabled @endif
                                data-content-available="{{ !empty($contentSearchAvailable) ? '1' : '0' }}"
                                data-help-field="{{ __('adamsmartsearchui::messages.content_search_custom_field_disabled') }}"
                                data-help-unavailable="{{ __('adamsmartsearchui::messages.content_search_unavailable') }}"
                                data-help-available="{{ __('adamsmartsearchui::messages.content_search_help', ['min' => $contentMinQueryLength]) }}"
                                aria-describedby="smart-content-help">
                            {{ __('adamsmartsearchui::messages.search_message_content') }}
                        </label>
                        <p class="help-block adamsmartsearchui-content-search-help" id="smart-content-help">
                            @if (!empty($fieldId))
                                {{ __('adamsmartsearchui::messages.content_search_custom_field_disabled') }}
                            @elseif (empty($contentSearchAvailable))
                                {{ __('adamsmartsearchui::messages.content_search_unavailable') }}
                            @else
                                {{ __('adamsmartsearchui::messages.content_search_help', ['min' => $contentMinQueryLength]) }}
                            @endif
                        </p>
                    </div>
                </details>
                <div class="smart-filter-footer">
                    <span class="text-muted">{{ trans_choice('adamsmartsearchui::messages.active_filter_count', $filterCount, ['count' => $filterCount]) }}</span>
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('adamsmartsearchui::messages.apply_filters') }}</button>
                </div>
            </form>
        </div>
    </section>

    @if(count($activeFilters))
        <div class="smart-active-filters" aria-label="{{ __('adamsmartsearchui::messages.applied_filters') }}">
            <strong>{{ __('adamsmartsearchui::messages.applied_filters') }}</strong>
            @foreach($activeFilters as $key => $filter)
                @php
                    $removeParams = array_merge($currentParams, [$key => $filter[2]]);
                    if ($key === 'mailbox_id') {
                        $removeParams['folder_id'] = 0;
                        $removeParams['field_id'] = 0;
                        $removeParams['assignee_id'] = 0;
                    }
                    $filterLabel = $filter[0].($filter[1] !== '' ? ': '.$filter[1] : '');
                @endphp
                <a class="smart-filter-chip" href="{{ route('adamsmartsearchui.search', $removeParams) }}"
                    aria-label="{{ __('adamsmartsearchui::messages.remove_filter', ['filter' => $filterLabel]) }}">
                    {{ $filterLabel }} <span aria-hidden="true">×</span>
                </a>
            @endforeach
            <a class="smart-clear-filters" href="{{ route('adamsmartsearchui.search', ['advanced' => 1, 'q' => $q]) }}">{{ __('adamsmartsearchui::messages.clear_filters') }}</a>
        </div>
    @endif

    @if ($q && mb_strlen($q) < (int)config('adamsmartsearchui.min_query_len', 2))
        <div class="alert alert-warning">{{ __('adamsmartsearchui::messages.query_too_short') }}</div>
    @endif

    @if (!empty($contentSearchTooShort))
        <div class="alert alert-warning">
            {{ __('adamsmartsearchui::messages.content_query_too_short', ['min' => $contentMinQueryLength]) }}
        </div>
    @endif

    @if (!empty($contentSearchUnavailable))
        <div class="alert alert-warning">{{ __('adamsmartsearchui::messages.content_search_unavailable') }}</div>
    @endif

    @if (!$error && ($q || ($mode ?? '') === 'recent'))
        <div class="adamsmartsearch-results-meta smart-results-heading" role="status">
            @if (($mode ?? '') === 'recent')
                <strong>{{ __('adamsmartsearchui::messages.recent_conversations') }}</strong>
                <span class="text-muted">&mdash; {{ __('adamsmartsearchui::messages.total_count', ['count' => $total]) }}</span>
            @elseif (($mode ?? '') === 'content')
                <strong>{{ __('adamsmartsearchui::messages.content_results') }}</strong>
                <span class="text-muted">
                    &mdash; {{ __('adamsmartsearchui::messages.showing_on_page', ['count' => count($results)]) }}
                    {{ __('adamsmartsearchui::messages.content_total_not_counted') }}
                </span>
                @if (!empty($contentFallbackUsed))
                    <span class="label label-info adamsmartsearchui-content-fallback-label">
                        {{ __('adamsmartsearchui::messages.content_fallback_used') }}
                    </span>
                @endif
            @else
                <strong>{{ $total }}</strong> {{ trans_choice('adamsmartsearchui::messages.results_count_text', (int)$total) }}
                @if ($total > 0)
                    <span class="text-muted">{{ __('adamsmartsearchui::messages.showing_on_page', ['count' => count($results)]) }}</span>
                @endif
            @endif
            <span class="smart-page-number">{{ __('adamsmartsearchui::messages.page_number', ['page' => $page]) }}</span>
        </div>

        @if (!count($results) && (($mode ?? '') === 'recent' || mb_strlen($q) >= (int)config('adamsmartsearchui.min_query_len', 2)) && empty($contentSearchTooShort) && empty($contentSearchUnavailable))
            <div class="smart-empty-state">
                <i class="glyphicon glyphicon-search" aria-hidden="true"></i>
                <strong>{{ __('adamsmartsearchui::messages.no_matches') }}</strong>
                <p>{{ __('adamsmartsearchui::messages.empty_hint') }}</p>
                @if($filterCount)<a class="btn btn-default" href="{{ route('adamsmartsearchui.search', ['advanced' => 1, 'q' => $q]) }}">{{ __('adamsmartsearchui::messages.clear_filters') }}</a>@endif
                @if($page > 1)<a class="btn btn-default" href="{{ route('adamsmartsearchui.search', $currentParams) }}">{{ __('adamsmartsearchui::messages.first_page') }}</a>@endif
            </div>
        @endif

        @if (count($results))
            @php
                $baseSort = $currentParams;
                $sortVal = $sort ?? 'updated_desc';
                $nextSortId = ($sortVal === 'id_desc') ? 'id_asc' : 'id_desc';
                $nextSortUpdated = ($sortVal === 'updated_desc') ? 'updated_asc' : 'updated_desc';
                $idArrow = ($sortVal === 'id_desc') ? ' ↓' : (($sortVal === 'id_asc') ? ' ↑' : '');
                $updatedArrow = ($sortVal === 'updated_desc') ? ' ↓' : (($sortVal === 'updated_asc') ? ' ↑' : '');
                $bulkNoteMaxLength = max(100, min(100000, (int)config('adamsmartsearchui.bulk_note_max_length', 50000)));
            @endphp

            <form
                method="POST"
                action="{{ route('adamsmartsearchui.bulk') }}"
                id="adamsmartsearchui-bulk-form"
                class="adamsmartsearchui-bulk-form"
                data-count-template="{{ __('adamsmartsearchui::messages.bulk_selected_count', ['count' => '__COUNT__']) }}"
                data-select-one-message="{{ __('adamsmartsearchui::messages.bulk_select_required') }}"
                data-action-message="{{ __('adamsmartsearchui::messages.bulk_action_required') }}"
                data-assignee-message="{{ __('adamsmartsearchui::messages.bulk_assignee_required') }}"
                data-status-message="{{ __('adamsmartsearchui::messages.bulk_status_required') }}"
                data-note-message="{{ __('adamsmartsearchui::messages.bulk_note_required') }}"
                data-processing-label="{{ __('adamsmartsearchui::messages.bulk_processing') }}"
            >
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="adamsmartsearchui-bulk-toolbar">
                    <label class="checkbox-inline adamsmartsearchui-bulk-select-visible">
                        <input
                            type="checkbox"
                            class="adamsmartsearchui-check-all"
                            aria-label="{{ __('adamsmartsearchui::messages.bulk_select_visible') }}"
                        >
                        {{ __('adamsmartsearchui::messages.bulk_select_visible_short') }}
                    </label>

                    <select
                        class="form-control input-sm adamsmartsearchui-bulk-action"
                        name="bulk_action"
                        aria-label="{{ __('adamsmartsearchui::messages.bulk_action') }}"
                    >
                        <option value="">{{ __('adamsmartsearchui::messages.bulk_choose_action') }}</option>
                        <option value="assign">{{ __('adamsmartsearchui::messages.bulk_assign') }}</option>
                        <option value="status">{{ __('adamsmartsearchui::messages.bulk_update_status') }}</option>
                        <option value="note">{{ __('adamsmartsearchui::messages.bulk_add_note') }}</option>
                    </select>

                    <select
                        class="form-control input-sm adamsmartsearchui-bulk-target adamsmartsearchui-bulk-target-assign"
                        name="bulk_assignee_id"
                        aria-label="{{ __('adamsmartsearchui::messages.assignee') }}"
                        disabled
                    >
                        <option value="0">{{ __('adamsmartsearchui::messages.bulk_choose_assignee') }}</option>
                        <option value="-1">{{ __('adamsmartsearchui::messages.unassigned') }}</option>
                        @foreach (($bulkAssignableUsers ?? []) as $bulkUser)
                            <option value="{{ $bulkUser['id'] }}">{{ $bulkUser['name'] }}</option>
                        @endforeach
                    </select>

                    <select
                        class="form-control input-sm adamsmartsearchui-bulk-target adamsmartsearchui-bulk-target-status"
                        name="bulk_status"
                        aria-label="{{ __('adamsmartsearchui::messages.status') }}"
                        disabled
                    >
                        <option value="0">{{ __('adamsmartsearchui::messages.bulk_choose_status') }}</option>
                        @foreach (($bulkStatusOptions ?? []) as $bulkStatusCode => $bulkStatusLabel)
                            <option value="{{ $bulkStatusCode }}">{{ $bulkStatusLabel }}</option>
                        @endforeach
                    </select>

                    <input
                        type="text"
                        class="form-control input-sm adamsmartsearchui-bulk-target adamsmartsearchui-bulk-target-note"
                        name="bulk_note"
                        value=""
                        maxlength="{{ $bulkNoteMaxLength }}"
                        placeholder="{{ __('adamsmartsearchui::messages.bulk_note_placeholder') }}"
                        aria-label="{{ __('adamsmartsearchui::messages.bulk_note') }}"
                        autocomplete="off"
                        disabled
                    >

                    <button type="submit" class="btn btn-primary btn-sm adamsmartsearchui-bulk-submit" disabled>
                        {{ __('adamsmartsearchui::messages.bulk_apply') }}
                    </button>
                    <span class="text-muted adamsmartsearchui-bulk-count" aria-live="polite">
                        {{ __('adamsmartsearchui::messages.bulk_selected_count', ['count' => 0]) }}
                    </span>
                </div>

                <div class="table-responsive adamsmartsearchui-results-wrap">
                    <table class="table table-striped table-hover adamsmartsearchui-results-table">
                        <thead>
                            <tr>
                                <th class="adamsmartsearchui-col-check" scope="col"></th>
                                <th class="adamsmartsearchui-col-conversation" scope="col" aria-sort="{{ $sortVal === 'id_desc' ? 'descending' : ($sortVal === 'id_asc' ? 'ascending' : 'none') }}">
                                    <a href="{{ route('adamsmartsearchui.search', array_merge($baseSort, ['sort' => $nextSortId])) }}">
                                        {{ __('adamsmartsearchui::messages.conversation') }}{{ $idArrow }}
                                    </a>
                                </th>
                                <th scope="col">{{ __('adamsmartsearchui::messages.subject') }}</th>
                                <th scope="col" class="smart-mailbox-col">{{ __('adamsmartsearchui::messages.mailbox') }}</th>
                                @if ($fieldId && !empty($selectedField))
                                    <th class="adamsmartsearchui-col-field" scope="col">{{ $selectedField['name'] }}</th>
                                @endif
                                <th class="adamsmartsearchui-col-status" scope="col">{{ __('adamsmartsearchui::messages.status') }}</th>
                                <th scope="col" aria-sort="{{ $sortVal === 'updated_desc' ? 'descending' : ($sortVal === 'updated_asc' ? 'ascending' : 'none') }}">
                                    <a href="{{ route('adamsmartsearchui.search', array_merge($baseSort, ['sort' => $nextSortUpdated])) }}">
                                        {{ __('adamsmartsearchui::messages.updated') }}{{ $updatedArrow }}
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $qTrim = trim((string)$q);
                                $qRegex = $qTrim ? '/(' . preg_quote($qTrim, '/') . ')/i' : null;
                            @endphp
                            @foreach ($results as $result)
                                @php
                                    $stateId = (int)($result['state'] ?? 0);
                                    $deletedState = defined('App\Conversation::STATE_DELETED')
                                        ? (int)constant('App\Conversation::STATE_DELETED')
                                        : 3;
                                    $isDeleted = ($stateId > 0 && $stateId === $deletedState);

                                    $subjectRaw = trim((string)($result['subject'] ?? ''));
                                    if ($subjectRaw === '') {
                                        $subjectRaw = __('adamsmartsearchui::messages.no_subject');
                                    }
                                    $subjectParts = [$subjectRaw];
                                    if ($qRegex && mb_strlen($qTrim) >= 2) {
                                        $subjectParts = preg_split(
                                            $qRegex,
                                            $subjectRaw,
                                            -1,
                                            PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
                                        ) ?: [$subjectRaw];
                                    }

                                    $statusName = (string)($result['status_name'] ?? '');
                                    $statusClass = (string)($result['status_class'] ?? 'default');
                                @endphp
                                <tr>
                                    <td class="adamsmartsearchui-col-check">
                                        <input
                                            type="checkbox"
                                            class="adamsmartsearchui-row-check"
                                            name="conversation_ids[]"
                                            value="{{ $result['id'] }}"
                                            aria-label="{{ __('adamsmartsearchui::messages.bulk_select_conversation', ['id' => $result['id']]) }}"
                                            @if($isDeleted) disabled @endif
                                        >
                                    </td>
                                    <td class="adamsmartsearchui-col-conversation">
                                        <a href="{{ route('conversations.view', ['id' => $result['id']]) }}">#{{ $result['id'] }}</a>
                                    </td>
                                    <td>
                                        <a href="{{ route('conversations.view', ['id' => $result['id']]) }}">
                                            @foreach ($subjectParts as $subjectPart)
                                                @if ($qRegex && preg_match($qRegex, $subjectPart))
                                                    <span class="adamsmartsearchui-hl">{{ $subjectPart }}</span>
                                                @else
                                                    {{ $subjectPart }}
                                                @endif
                                            @endforeach
                                        </a>
                                    </td>
                                    <td class="smart-mailbox-col">{{ $mailboxNames[(int)($result['mailbox_id'] ?? 0)] ?? '—' }}</td>
                                    @if ($fieldId && !empty($selectedField))
                                        <td>{{ $result['field_value'] ?? '' }}</td>
                                    @endif
                                    <td>
                                        @if ($statusName)
                                            <span class="label label-{{ $statusClass }}">{{ $statusName }}</span>
                                        @endif
                                    </td>
                                    <td>{{ \App\User::dateFormat($result['updated_at'], 'Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @php
                    $hasPrev = $page > 1;
                    $hasNext = !empty($totalExact)
                        ? (($page * $perPage) < $total)
                        : !empty($hasMore);
                    $base = $currentParams;
                @endphp
                <nav class="adamsmartsearch-pager" aria-label="{{ __('adamsmartsearchui::messages.pagination') }}">
                    <ul class="pager">
                        <li class="previous @if(!$hasPrev) disabled @endif">
                            @if($hasPrev)
                                <a href="{{ route('adamsmartsearchui.search', array_merge($base, ['page' => $page - 1])) }}">&larr; {{ __('adamsmartsearchui::messages.prev') }}</a>
                            @else
                                <span class="text-muted">&larr; {{ __('adamsmartsearchui::messages.prev') }}</span>
                            @endif
                        </li>
                        <li class="next @if(!$hasNext) disabled @endif">
                            @if($hasNext)
                                <a href="{{ route('adamsmartsearchui.search', array_merge($base, ['page' => $page + 1])) }}">{{ __('adamsmartsearchui::messages.next') }} &rarr;</a>
                            @else
                                <span class="text-muted">{{ __('adamsmartsearchui::messages.next') }} &rarr;</span>
                            @endif
                        </li>
                    </ul>
                </nav>
            </form>
        @endif
    @endif
</div>
@endsection
