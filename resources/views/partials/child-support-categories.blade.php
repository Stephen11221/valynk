<ul class="home-category-list">
    @foreach ([
        ['academic', 'graduation-cap'],
        ['career', 'compass'],
        ['talent', 'trophy'],
        ['leadership', 'people-group'],
        ['digital', 'laptop'],
        ['specialised', 'heart-pulse'],
    ] as [$category, $icon])
        <li class="home-category home-category-{{ $category }}">
            <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
            <h3>{{ $categories[$category.'_title'] }}</h3>
            <p>{{ $categories[$category.'_description'] }}</p>
        </li>
    @endforeach
</ul>
