<section class="institution-panel institution-settings-card" id="profile">
    <h2>Profile Information</h2>
    <div class="institution-settings-profile">
        <span class="institution-settings-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div>
            <h3>{{ $user->name }} @if($user->email_verified_at)<span class="institution-record-badge" data-value="active">Email Verified</span>@endif</h3>
            <p>Institution Administrator</p>
            <ul>
                <li><i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ $user->email }}</li>
                @if ($user->phone)<li><i class="fa-solid fa-phone" aria-hidden="true"></i>{{ $user->phone }}</li>@endif
            </ul>
            <a class="institution-outline-button" href="{{ route('account.profile.edit') }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit Profile</a>
        </div>
    </div>
</section>
