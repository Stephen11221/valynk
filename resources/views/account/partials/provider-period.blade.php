<form class="provider-form provider-period-form" method="GET" action="{{ request()->url() }}">
    <label>Reporting period
        <select name="period">
            @foreach (\App\Services\ProviderPortalMetrics::PERIODS as $days => $label)
                <option value="{{ $days }}" @selected($period['period'] === $days)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="provider-action secondary" type="submit">Apply</button>
</form>
