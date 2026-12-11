@if ($errors->any())
    <div class="mc-feedback mc-error" role="alert">
        <p>Check the highlighted details and try again.</p>
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
@if (session('status'))
    <p class="mc-feedback" role="status">{{ session('status') }}</p>
@endif
