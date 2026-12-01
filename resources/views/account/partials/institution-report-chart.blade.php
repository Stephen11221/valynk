<section class="institution-panel institution-impact-chart">
    <header>
        <h2>{{ $chartTitle }}</h2>
        <form method="GET" action="{{ $indexUrl }}">
            @foreach (\Illuminate\Support\Arr::except($filters, $grainField) as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
            <label class="institution-report-select">
                <span class="sr-only">{{ $chartTitle }} granularity</span>
                <select name="{{ $grainField }}" onchange="this.form.requestSubmit()">
                    @foreach (['daily', 'weekly', 'monthly'] as $choice)
                        <option value="{{ $choice }}" @selected($grain === $choice)>{{ ucfirst($choice) }}</option>
                    @endforeach
                </select>
            </label>
        </form>
    </header>
    @if ($hasData)
        @if ($kind === 'trend')
            <ul class="institution-chart-legend" aria-label="Chart legend"><li>This Period</li><li>Prior Period</li></ul>
        @endif
        <canvas data-impact-kind="{{ $kind }}" data-points="{{ json_encode($series, JSON_THROW_ON_ERROR) }}" aria-hidden="true"></canvas>
        <details>
            <summary>View chart data</summary>
            <div class="institution-table-scroll"><table class="institution-record-table">
                <thead><tr><th scope="col">Period starting</th><th scope="col">{{ $kind === 'trend' ? 'This period' : 'Impact score' }}</th>@if ($kind === 'trend')<th scope="col">Prior period</th>@endif</tr></thead>
                <tbody>
                    @foreach ($series as $point)
                        <tr><th scope="row">{{ $point['label'] }}</th><td>{{ $kind === 'trend' ? $point['count'] : ($point['score'] === null ? '—' : $point['score'].'%') }}</td>
                            @if ($kind === 'trend')<td>{{ $point['previous'] ?? '—' }}</td>@endif</tr>
                    @endforeach
                </tbody>
            </table></div>
        </details>
    @else
        <p class="institution-impact-empty">{{ $kind === 'trend' ? 'No engagements recorded for either period.' : 'No engagement scores recorded for this period.' }}</p>
    @endif
</section>
