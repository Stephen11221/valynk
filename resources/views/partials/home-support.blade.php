<section class="home-support-panel" id="{{ $panelId }}" aria-labelledby="{{ $panelId }}-title">
    <header class="home-support-heading">
        <p class="home-support-label">{{ $panel['label'] }}</p>
        <h2 id="{{ $panelId }}-title">
            {{ $panel['heading'] }}
            @isset($panel['heading_accent'])
                <span>{{ $panel['heading_accent'] }}</span>
            @endisset
        </h2>
        <p>{{ $panel['description'] }}</p>
    </header>

    <div class="home-support-photo">
        <img src="{{ asset($panel['image_path']) }}" alt="{{ $panel['image_description'] }}" decoding="async">
    </div>

    @isset($comparisonCopy)
        @include('partials.child-support-comparison', ['panel' => $panel, 'comparisonCopy' => $comparisonCopy])
    @else
        <div class="home-support-details">
            @foreach (['question' => [$panel['questions_heading'], $questionIcon], 'intervention' => [$panel['interventions_heading'], 'circle-check']] as $type => [$heading, $icon])
                <div class="home-support-{{ $type }}">
                    <h3>{{ $heading }}</h3>
                    <ul>
                        @foreach ($panel as $key => $description)
                            @if (str_starts_with($key, $type.'_'))
                                <li><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><span>{{ $description }}</span></li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @endisset

    <aside class="home-support-callout">
        <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
        <p><strong>{{ $panel['callout'] }}</strong> <span>{{ $panel['callout_description'] }}</span></p>
    </aside>

    <div class="home-support-footer">
        <p><i class="fa-solid fa-{{ $summaryIcon }}" aria-hidden="true"></i>{{ $panel['summary'] }}</p>
        <a class="home-support-action" href="{{ $actionUrl }}">
            {{ $panel['action'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>
