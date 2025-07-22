@props([
    'action' => '',
    'searchPlaceholder' => 'Rechercher...',
    'searchValue' => '',
    'filters' => [],
    'showDateFilter' => true,
    'dateFromValue' => '',
    'dateToValue' => '',
    'title' => 'Recherche et Filtres'
])

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="mdi mdi-magnify me-2"></i>{{ $title }}
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ $action }}">
            <div class="row g-3">
                <!-- Search Input -->
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="search" name="search" class="form-control"
                            placeholder="{{ $searchPlaceholder }}" value="{{ $searchValue }}">
                        <label for="search">{{ $searchPlaceholder }}</label>
                    </div>
                </div>

                <!-- Dynamic Filters -->
                @foreach($filters as $filter)
                    <div class="col-md-{{ $filter['width'] ?? '2' }}">
                        <div class="form-floating form-floating-outline">
                            <select id="{{ $filter['name'] }}" name="{{ $filter['name'] }}" class="form-select">
                                <option value="">{{ $filter['placeholder'] ?? 'Tous' }}</option>
                                @foreach($filter['options'] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="{{ $filter['name'] }}">{{ $filter['label'] }}</label>
                        </div>
                    </div>
                @endforeach

                <!-- Date Filters -->
                @if($showDateFilter)
                    <div class="col-md-2">
                        <div class="form-floating form-floating-outline">
                            <input type="date" id="date_from" name="date_from" class="form-control"
                                value="{{ $dateFromValue }}">
                            <label for="date_from">Date début</label>
                        </div>
                    </div>
                    @if($dateToValue !== null)
                        <div class="col-md-2">
                            <div class="form-floating form-floating-outline">
                                <input type="date" id="date_to" name="date_to" class="form-control"
                                    value="{{ $dateToValue }}">
                                <label for="date_to">Date fin</label>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Action Buttons -->
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-magnify"></i>
                        </button>
                        @php
                            $hasFilters = request()->hasAny(array_merge(
                                ['search'],
                                array_column($filters, 'name'),
                                $showDateFilter ? ['date_from', 'date_to'] : []
                            ));
                        @endphp
                        @if($hasFilters)
                            <a href="{{ $action }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-refresh"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <!-- Additional Content Slot -->
        {{ $slot }}
    </div>
</div>
