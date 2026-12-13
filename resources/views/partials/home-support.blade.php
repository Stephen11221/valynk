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
        <img src="{{ asset($panel['image_path']) }}" alt="{{ $panel['image_description'] }}" decoding="async" @unless(isset($comparisonCopy)) loading="lazy" @endunless>
    </div>

    @isset($comparisonCopy)
        @include('partials.child-support-comparison', ['panel' => $panel, 'comparisonCopy' => $comparisonCopy])
    @else
        <div class="home-support-pairs">
            <div class="home-support-pair-headings">
                <h3>{{ $panel['questions_heading'] }}</h3>
                <h3>{{ $panel['interventions_heading'] }}</h3>
            </div>
            <dl>
                @foreach ($panel as $key => $challenge)
                    @if (str_starts_with($key, 'question_'))
                        @php
                            $topic = substr($key, strlen('question_'));
                        @endphp
                        <div>
                            <dt><i class="fa-regular fa-circle-question" aria-hidden="true"></i><span>{{ $challenge }}</span></dt>
                            <dd><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ $panel['intervention_'.$topic] }}</span></dd>
                        </div>
                    @endif
                @endforeach
            </dl>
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
