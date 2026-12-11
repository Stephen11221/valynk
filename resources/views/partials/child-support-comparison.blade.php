<div class="home-support-details child-support-comparison">
    <header class="child-support-comparison-head">
        <div class="child-support-challenge">
            <h3>{{ $panel['questions_heading'] }}</h3>
            <p>{{ $comparisonCopy['questions_intro'] }}</p>
        </div>
        <div class="child-support-response">
            <h3>{{ $panel['interventions_heading'] }}</h3>
            <p>{{ $comparisonCopy['interventions_intro'] }}</p>
        </div>
    </header>

    <ul class="child-support-pairs">
        @foreach (['school', 'mindset', 'focus', 'confidence', 'emotions', 'habits', 'screens'] as $topic)
            <li>
                <div class="child-support-challenge">
                    <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
                    <span>{{ $panel['question_'.$topic] }}</span>
                </div>
                <i class="fa-solid fa-chevron-right child-support-arrow" aria-hidden="true"></i>
                <div class="child-support-response">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span>{{ $panel['intervention_'.$topic] }}</span>
                </div>
            </li>
        @endforeach
    </ul>
</div>
