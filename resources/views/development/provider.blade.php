@extends('development.layout')
@section('title', $provider->business['name'] ?? $provider->user->name)

@section('content')
    <a class="back" href="{{ route('development.providers') }}">← Back to Providers</a>
    <div class="grid main-aside">
        @include('account.partials.provider-public-card', ['profile' => $provider, 'providerUser' => $provider->user, 'cardClass' => 'card'])
        <form class="card" method="post" action="{{ route('development.connect', $provider) }}">
            @csrf
            @if ($assessment)<input type="hidden" name="assessment" value="{{ $assessment->id }}">@endif
            <h2>Request a Connection</h2>
            @if ($children->isEmpty())
                <p>Add a child first to make a connection request.</p>
                <a class="button" href="{{ route('development.child') }}">Add a Child →</a>
            @else
                <label>Child<select name="child_id" required>
                    <option value="">Select your child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}" @selected((string)old('child_id', $assessment?->development_child_id) === (string)$child->id)>{{ $child->name }}</option>
                    @endforeach
                </select></label>
                <label class="check-row"><input type="checkbox" name="consent" value="1" required>I agree to a connection request for this child.</label>
                <button class="button wide">Request Connection →</button>
                <p class="muted">The provider receives your request and any recorded service relevance. Your child’s assessment answers stay private. A request does not confirm a session or payment.</p>
            @endif
        </form>
    </div>
@endsection
