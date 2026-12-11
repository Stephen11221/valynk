<section class="solutions-trust" aria-label="Our promise">
    @foreach ([['shield-halved', $trust['trusted_providers_title'], $trust['trusted_providers_description'], 'navy'], ['people-group', $trust['personalised_matching_title'], $trust['personalised_matching_description'], 'blue'], ['seedling', $trust['relevant_at_every_stage_title'], $trust['relevant_at_every_stage_description'], 'green'], ['star', $trust['a_brighter_future_title'], $trust['a_brighter_future_description'], 'gold']] as [$icon, $title, $description, $tone])
        <div class="trust-item tone-{{ $tone }}"><span class="solution-icon"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><h2>{{ $title }}</h2><p>{{ $description }}</p></div></div>
    @endforeach
</section>
