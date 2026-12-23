<?php

use App\Http\Controllers\Account\DashboardController as AccountDashboardController;
use App\Http\Controllers\Account\FamilyDocumentController;
use App\Http\Controllers\Account\InstitutionAppointmentController;
use App\Http\Controllers\Account\InstitutionDocumentController;
use App\Http\Controllers\Account\InstitutionEngagementController;
use App\Http\Controllers\Account\InstitutionInboxController;
use App\Http\Controllers\Account\InstitutionNotificationController;
use App\Http\Controllers\Account\InstitutionProgramController;
use App\Http\Controllers\Account\InstitutionReferralController;
use App\Http\Controllers\Account\InstitutionReportController;
use App\Http\Controllers\Account\InstitutionSettingsController;
use App\Http\Controllers\Account\InstitutionStudentController;
use App\Http\Controllers\Account\OrganisationWorkspaceController;
use App\Http\Controllers\Account\ProviderPortalController;
use App\Http\Controllers\Account\ProviderWorkflowController;
use App\Http\Controllers\Account\SchoolWorkspaceController;
use App\Http\Controllers\Account\SupportChatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrganisationRequestController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Admin\ProviderWorkflowController as AdminProviderWorkflowController;
use App\Http\Controllers\Admin\SchoolProgrammeRequestController;
use App\Http\Controllers\Admin\SitePageAdminController;
use App\Http\Controllers\Admin\SolutionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitePageController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $html = file_get_contents(public_path('valynk-integrated.html'));
    $footer = view('partials.footer')->render();

    $payloadStart = '<script id="cd10-payload" type="application/json">';
    $payloadStartIndex = strpos($html, $payloadStart);
    if ($payloadStartIndex !== false) {
        $jsonStart = $payloadStartIndex + strlen($payloadStart);
        $depth = 0;
        $inString = false;
        $escaped = false;
        $payloadEndIndex = false;

        for ($index = $jsonStart; $index < strlen($html); $index++) {
            $character = $html[$index];
            if ($inString) {
                if ($escaped) {
                    $escaped = false;
                } elseif ($character === '\\') {
                    $escaped = true;
                } elseif ($character === '"') {
                    $inString = false;
                }

                continue;
            }
            if ($character === '"') {
                $inString = true;
            } elseif ($character === '{') {
                $depth++;
            } elseif ($character === '}') {
                $depth--;
                if ($depth === 0) {
                    $payloadEndIndex = $index + 1;
                    break;
                }
            }
        }

        if ($payloadEndIndex === false) {
            abort(500, 'Unable to parse the integrated homepage payload.');
        }

        $payload = json_decode(substr($html, $jsonStart, $payloadEndIndex - $jsonStart), true, 512, JSON_THROW_ON_ERROR);
        $payload['footerHtml'] = $footer;
        $json = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
        );
        $html = substr($html, 0, $jsonStart).$json.substr($html, $payloadEndIndex);
    }
    $html = str_replace(
        'let s=hydrate(pages.get(path));',
        "let s=hydrate(pages.get(path));if(payload.footerHtml)s=s.replace('</body>',payload.footerHtml+'</body>');",
        $html,
    );

    return response($html, 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
})->name('home');

Route::get('/about', [SitePageController::class, 'show'])->defaults('slug', 'about')->name('about');
Route::view('/complimentary-child-development', 'complimentary-child-development')->name('complimentary-child-development');
Route::view('/referrals-linkages', 'referrals-linkages')->name('referrals-linkages');
Route::view('/our-theory-of-change', 'theory-of-change')->name('theory-of-change');
Route::permanentRedirect('/how-it-works', '/our-theory-of-change')->name('how-it-works');
Route::view('/knowledge-base', 'knowledge-base')->name('knowledge-base');
Route::permanentRedirect('/pricing', '/knowledge-base#kb-topic-payments')->name('pricing');

Route::permanentRedirect('/families', '/solutions/performance-confidence')->name('families');

Route::get('/providers', [SitePageController::class, 'show'])->defaults('slug', 'providers')->name('providers');

Route::permanentRedirect('/institutions', '/schools')->name('institutions');
Route::get('/schools', [SchoolWorkspaceController::class, 'landing'])->name('schools');
Route::get('/organisations', [OrganisationWorkspaceController::class, 'landing'])->name('organisations');

Route::prefix('dashboard/organisation')->name('organisations.')->middleware(['auth', 'can:manage-organisation'])
    ->controller(OrganisationWorkspaceController::class)->whereUuid('record')->group(function (): void {
        Route::get('/', 'overview')->name('workspace');
        Route::get('profile', 'editProfile')->name('profile.edit');
        Route::put('profile', 'updateProfile')->name('profile.update');
        Route::get('modules/{module}', 'module')->name('modules.index');
        Route::get('modules/{module}/create', 'create')->name('modules.create');
        Route::post('modules/{module}', 'store')->middleware('throttle:30,1')->name('modules.store');
        Route::get('requests/{record}', 'show')->name('requests.show');
        Route::get('requests/{record}/edit', 'edit')->name('requests.edit');
        Route::put('requests/{record}', 'update')->name('requests.update');
        Route::delete('requests/{record}', 'destroy')->name('requests.destroy');
        Route::post('requests/{record}/submit', 'submit')->name('requests.submit');
        Route::patch('requests/{record}/read', 'readResponse')->name('requests.read');
        Route::get('{page}', 'page')->whereIn('page', ['impact', 'rewards', 'finance', 'notifications'])->name('pages.show');
    });

Route::get('/contact', [SitePageController::class, 'show'])->defaults('slug', 'contact')->name('contact');
Route::post('/contact', ContactController::class)->middleware('throttle:5,1')->name('contact.send');

Route::redirect('/solutions', '/solutions/performance-confidence')->name('solutions');

Route::get('/login', [SitePageController::class, 'show'])->defaults('slug', 'login')->name('login');

Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AccountDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/support-chat', [SupportChatController::class, 'index'])->name('account.chat.index');
    Route::post('/dashboard/support-chat', [SupportChatController::class, 'store'])->middleware('throttle:30,1')->name('account.chat.store');
    Route::prefix('dashboard/provider')->name('account.provider.')->middleware('can:manage-provider')->group(function (): void {
        Route::get('/overview', [ProviderPortalController::class, 'overview'])->name('overview');
        Route::get('/opportunities', [ProviderPortalController::class, 'section'])->defaults('section', 'opportunities')->name('opportunities');
        Route::get('/opportunities/{opportunity}', [ProviderWorkflowController::class, 'opportunity'])->whereNumber('opportunity')->name('opportunities.show');
        Route::post('/opportunities/{opportunity}', [ProviderWorkflowController::class, 'apply'])->whereNumber('opportunity')->middleware('throttle:15,1')->name('opportunities.apply');
        Route::get('/solutions', [ProviderPortalController::class, 'solutions'])->name('solutions.index');
        Route::get('/solutions/create', [ProviderPortalController::class, 'createSolution'])->name('solutions.create');
        Route::post('/solutions', [ProviderPortalController::class, 'storeSolution'])->middleware('throttle:10,1')->name('solutions.store');
        Route::get('/{section}', [ProviderPortalController::class, 'section'])
            ->where('section', 'verification|profile|matches|engagements|appointments|messages|earnings|documents|notifications|settings|reports')->name('section');
        Route::get('/matches/{connection}/evidence', [ProviderPortalController::class, 'evidence'])->whereNumber('connection')->name('evidence');
        Route::get('/matches/{connection}/evidence/download', [ProviderPortalController::class, 'downloadEvidence'])->whereNumber('connection')->name('evidence.download');
        Route::patch('/matches/{connection}', [ProviderWorkflowController::class, 'matchAction'])->whereNumber('connection')->name('matches.update');
        Route::get('/engagements/{connection}', [ProviderWorkflowController::class, 'engagement'])->whereNumber('connection')->name('engagements.show');
        Route::post('/engagements/{connection}/conversation', [ProviderWorkflowController::class, 'conversation'])->whereNumber('connection')->name('engagements.conversation');
        Route::get('/appointments/create', [ProviderWorkflowController::class, 'appointment'])->name('appointments.create');
        Route::get('/appointments/{appointment}/edit', [ProviderWorkflowController::class, 'appointment'])->whereNumber('appointment')->name('appointments.edit');
        Route::post('/appointments', [ProviderWorkflowController::class, 'saveAppointment'])->name('appointments.store');
        Route::put('/appointments/{appointment}', [ProviderWorkflowController::class, 'saveAppointment'])->whereNumber('appointment')->name('appointments.update');
        Route::patch('/appointments/{appointment}/status', [ProviderWorkflowController::class, 'appointmentStatus'])->whereNumber('appointment')->name('appointments.status');
        Route::put('/profile', [ProviderWorkflowController::class, 'saveProfile'])->middleware('throttle:20,1')->name('profile.update');
        Route::get('/profile/preview', [ProviderWorkflowController::class, 'preview'])->name('profile.preview');
        Route::post('/verification', [ProviderWorkflowController::class, 'submitVerification'])->middleware('throttle:10,1')->name('verification.submit');
        Route::post('/documents', [ProviderPortalController::class, 'storeDocument'])->middleware('throttle:10,1')->name('documents.store');
        Route::post('/documents/{document}/replace', [ProviderPortalController::class, 'storeDocument'])->whereNumber('document')->middleware('throttle:10,1')->name('documents.replace');
        Route::get('/documents/{document}/download', [ProviderPortalController::class, 'downloadDocument'])->whereNumber('document')->name('documents.download');
        Route::get('/earnings/invoices/{invoice}', [ProviderWorkflowController::class, 'invoice'])->whereNumber('invoice')->name('invoices.show');
        Route::get('/earnings/invoices/{invoice}/pdf', [ProviderWorkflowController::class, 'invoicePdf'])->whereNumber('invoice')->name('invoices.pdf');
        Route::post('/messages/support', [InstitutionInboxController::class, 'support'])->middleware('throttle:30,1')->name('messages.support');
        Route::post('/messages/{conversation}', [InstitutionInboxController::class, 'send'])->whereNumber('conversation')->middleware('throttle:30,1')->name('messages.send');
        Route::patch('/messages/{conversation}/archive', [InstitutionInboxController::class, 'archiveForRecipient'])->whereNumber('conversation')->name('messages.archive');
        Route::patch('/notifications/read-all', [ProviderWorkflowController::class, 'markRead'])->name('notifications.read-all');
        Route::patch('/notifications/{notification}/read', [ProviderWorkflowController::class, 'markRead'])->whereUuid('notification')->name('notifications.read');
        Route::get('/reports/export', [ProviderWorkflowController::class, 'reportCsv'])->name('reports.export');
        Route::put('/settings', [ProviderWorkflowController::class, 'settings'])->name('settings.update');
        Route::put('/settings/password', [ProviderWorkflowController::class, 'password'])->middleware('throttle:6,1')->name('settings.password');
        Route::delete('/settings/sessions', [ProviderWorkflowController::class, 'revoke'])->middleware('throttle:6,1')->name('settings.sessions.others');
        Route::delete('/settings/sessions/{handle}', [ProviderWorkflowController::class, 'revoke'])->where('handle', '[a-f0-9]{64}')->middleware('throttle:6,1')->name('settings.sessions.revoke');
    });
    Route::get('/dashboard/profile', [AccountDashboardController::class, 'edit'])->name('account.profile.edit');
    Route::prefix('dashboard/institution/schools')->name('account.institution.school.')
        ->middleware('can:manage-school-workspace')->controller(SchoolWorkspaceController::class)->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('profile', 'editProfile')->name('profile.edit');
            Route::put('profile', 'updateProfile')->name('profile.update');
            Route::get('request/{pathway}', 'createRequest')->name('requests.create');
            Route::post('request/{pathway}', 'storeRequest')->middleware('throttle:15,1')->name('requests.store');
            Route::get('requests/{programmeRequest}', 'showRequest')->whereNumber('programmeRequest')->name('requests.show');
            Route::patch('requests/{programmeRequest}/withdraw', 'withdrawRequest')->whereNumber('programmeRequest')->name('requests.withdraw');
        });
    Route::prefix('dashboard/institution')->name('account.institution.')->middleware('can:manage-institution')->where(['student' => '[0-9]+', 'referral' => '[0-9]+', 'program' => '[0-9]+', 'engagement' => '[0-9]+', 'appointment' => '[0-9]+', 'document' => '[0-9]+'])->group(function (): void {
        Route::get('engagements/report', [InstitutionEngagementController::class, 'report'])->name('engagements.report');
        Route::resource('engagements', InstitutionEngagementController::class)->except(['show', 'destroy']);
        Route::get('reports', [InstitutionReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [InstitutionReportController::class, 'export'])->name('reports.export');
        Route::resource('appointments', InstitutionAppointmentController::class)->except(['show', 'destroy']);
        Route::get('messages', [InstitutionInboxController::class, 'index'])->name('messages.index');
        Route::get('messages/create', [InstitutionInboxController::class, 'create'])->name('messages.create');
        Route::post('messages', [InstitutionInboxController::class, 'start'])->middleware('throttle:15,1')->name('messages.start');
        Route::post('messages/support', [InstitutionInboxController::class, 'support'])->middleware('throttle:30,1')->name('messages.support');
        Route::patch('messages/{conversation}', [InstitutionInboxController::class, 'preferences'])->whereNumber('conversation')->name('messages.preferences');
        Route::get('documents/folders', [InstitutionDocumentController::class, 'folders'])->name('documents.folders');
        Route::post('documents/folders', [InstitutionDocumentController::class, 'storeFolder'])->name('documents.folders.store');
        Route::get('documents/{document}/download', [InstitutionDocumentController::class, 'download'])->name('documents.download');
        Route::post('documents/{document}/share', [InstitutionDocumentController::class, 'share'])->middleware('throttle:10,1')->name('documents.share');
        Route::resource('documents', InstitutionDocumentController::class)->except('show');
        Route::get('notifications', [InstitutionNotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/settings', [InstitutionNotificationController::class, 'settings'])->name('notifications.settings');
        Route::put('notifications/settings', [InstitutionNotificationController::class, 'updateSettings'])->name('notifications.settings.update');
        Route::post('notifications/read-all', [InstitutionNotificationController::class, 'markAll'])->name('notifications.read-all');
        Route::post('notifications/{notification}/open', [InstitutionNotificationController::class, 'open'])->whereUuid('notification')->name('notifications.open');
        Route::patch('notifications/{notification}', [InstitutionNotificationController::class, 'update'])->whereUuid('notification')->name('notifications.update');
        Route::get('settings', [InstitutionSettingsController::class, 'index'])->name('settings.index');
        Route::put('settings/organization', [InstitutionSettingsController::class, 'organization'])->name('settings.organization');
        Route::put('settings/appearance', [InstitutionSettingsController::class, 'appearance'])->name('settings.appearance');
        Route::put('settings/password', [InstitutionSettingsController::class, 'password'])->middleware('throttle:6,1')->name('settings.password');
        Route::delete('settings/sessions', [InstitutionSettingsController::class, 'revokeOtherSessions'])->middleware('throttle:6,1')->name('settings.sessions.others');
        Route::delete('settings/sessions/{handle}', [InstitutionSettingsController::class, 'revokeSession'])->where('handle', '[a-f0-9]{64}')->middleware('throttle:6,1')->name('settings.sessions.revoke');
        Route::resource('programs', InstitutionProgramController::class)->except(['show', 'destroy']);
        Route::resource('students', InstitutionStudentController::class)->except(['show', 'destroy']);
        Route::resource('referrals', InstitutionReferralController::class)->except(['show', 'destroy']);
    });
    Route::prefix('dashboard/inbox')->name('account.inbox.')->middleware('can:use-institution-inbox')->group(function (): void {
        Route::get('/', [InstitutionInboxController::class, 'index'])->name('index');
        Route::post('/{conversation}/messages', [InstitutionInboxController::class, 'send'])->whereNumber('conversation')->middleware('throttle:30,1')->name('send');
        Route::get('/{conversation}/files/{message}', [InstitutionInboxController::class, 'download'])->whereNumber(['conversation', 'message'])->name('download');
    });
    Route::get('/dashboard/{page}', [AccountDashboardController::class, 'section'])->where('page', 'assessments|reports|progress|settings|help')->name('account.section');
    Route::put('/dashboard/profile', [AccountDashboardController::class, 'update'])->name('account.profile.update');
    Route::get('/dashboard/family/documents', [FamilyDocumentController::class, 'index'])->name('account.family.documents');
    Route::post('/dashboard/family/documents', [FamilyDocumentController::class, 'store'])->name('account.family.documents.store');
    Route::post('/dashboard/family/folders', [FamilyDocumentController::class, 'storeFolder'])->name('account.family.folders.store');
    Route::get('/dashboard/family/documents/{document}/download', [FamilyDocumentController::class, 'download'])->whereNumber('document')->name('account.family.documents.download');
    Route::delete('/dashboard/family/documents/{document}', [FamilyDocumentController::class, 'destroy'])->whereNumber('document')->name('account.family.documents.destroy');
});
Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');

Route::get('/register', [SitePageController::class, 'show'])->defaults('slug', 'register')->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'phone' => ['required', 'string', 'max:30'],
        'account_type' => ['required', 'in:Individual,Family,Provider,School,Institution,Organisation,Partner / Other'],
        'password' => ['required', 'string', 'min:12', 'confirmed'],
        'location' => ['nullable', 'string', 'max:100'],
        'terms' => ['accepted'],
        'school_signup' => ['sometimes', 'boolean'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'account_type' => $validated['account_type'] === 'School' ? 'Institution' : $validated['account_type'],
        'location' => $validated['location'] ?? null,
        'password' => Hash::make($validated['password']),
    ]);

    if ($request->user()?->is_admin) {
        return redirect()->route('admin.users')->with('status', "{$user->name}'s account was created.");
    }

    if ($validated['account_type'] === 'School' || ($user->account_type === 'Institution' && ($validated['school_signup'] ?? false))) {
        $workspace = route('account.institution.school.index', absolute: false);
        $intended = parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH) ?? '';
        if ($intended !== $workspace && ! str_starts_with($intended, $workspace.'/')) {
            $request->session()->put('url.intended', $workspace);
        }
    }

    return redirect()->route('login')->with('status', 'Your account has been created. You can now log in.');
})->name('register.store');

// Admin Dashboard Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-admin'])->group(function () {
    Route::get('organisation-requests', [OrganisationRequestController::class, 'index'])->name('organisation-requests.index');
    Route::get('organisation-requests/{record}', [OrganisationRequestController::class, 'show'])->whereUuid('record')->name('organisation-requests.show');
    Route::patch('organisation-requests/{record}', [OrganisationRequestController::class, 'update'])->whereUuid('record')->name('organisation-requests.update');
    Route::resource('school-requests', SchoolProgrammeRequestController::class)
        ->parameters(['school-requests' => 'programmeRequest'])->only(['index', 'show', 'update']);
    Route::get('/support-chat', [SupportChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/support-chat/{user}', [SupportChatController::class, 'adminShow'])->whereNumber('user')->name('chat.show');
    Route::get('/support-chat/{user}/messages', [SupportChatController::class, 'adminMessages'])->whereNumber('user')->name('chat.messages');
    Route::post('/support-chat/{user}/messages', [SupportChatController::class, 'adminStore'])->whereNumber('user')->middleware('throttle:30,1')->name('chat.store');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [DashboardController::class, 'users'])->name('users');
    Route::get('/users/create', [DashboardController::class, 'createUser'])->name('users.create');
    Route::post('/users', [DashboardController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [DashboardController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [DashboardController::class, 'updateUser'])->name('users.update');
    Route::get('/providers', [ProviderController::class, 'index'])->name('providers');
    Route::get('/providers/create', [ProviderController::class, 'create'])->name('providers.create');
    Route::post('/providers', [ProviderController::class, 'store'])->name('providers.store');
    Route::get('/providers/export', [ProviderController::class, 'export'])->name('providers.export');
    Route::get('/providers/{provider}/edit', [ProviderController::class, 'edit'])->name('providers.edit');
    Route::put('/providers/{provider}', [ProviderController::class, 'update'])->name('providers.update');
    Route::prefix('providers/{provider}/workflows')->name('providers.workflows.')->where(['provider' => '[0-9]+'])->group(function (): void {
        Route::get('/', [AdminProviderWorkflowController::class, 'index'])->name('index');
        Route::post('/review', [AdminProviderWorkflowController::class, 'review'])->name('review');
        Route::post('/documents/{document}/review', [AdminProviderWorkflowController::class, 'document'])->whereNumber('document')->name('documents.review');
        Route::get('/documents/{document}/download', [AdminProviderWorkflowController::class, 'downloadDocument'])->whereNumber('document')->name('documents.download');
        Route::post('/certificate', [AdminProviderWorkflowController::class, 'certificate'])->name('certificate');
        Route::post('/opportunities', [AdminProviderWorkflowController::class, 'opportunity'])->name('opportunities.store');
        Route::patch('/applications/{application}', [AdminProviderWorkflowController::class, 'application'])->whereNumber('application')->name('applications.update');
        Route::post('/invoices', [AdminProviderWorkflowController::class, 'invoice'])->name('invoices.store');
        Route::post('/invoices/{invoice}/payments', [AdminProviderWorkflowController::class, 'payment'])->whereNumber('invoice')->name('payments.store');
        Route::post('/engagements/{connection}/feedback', [AdminProviderWorkflowController::class, 'feedback'])->whereNumber('connection')->name('engagements.feedback');
    });
    Route::resource('solutions', SolutionController::class)->except(['show']);
    Route::get('/content', [SitePageAdminController::class, 'index'])->name('content');
    Route::get('/pages/{slug}/edit', [SitePageAdminController::class, 'editPage'])->name('pages.edit');
    Route::put('/pages/{slug}', [SitePageAdminController::class, 'updatePage'])->name('pages.update');
    Route::get('/content/{sitePage}/edit', [SitePageAdminController::class, 'edit'])->name('content.edit');
    Route::put('/content/{sitePage}', [SitePageAdminController::class, 'update'])->name('content.update');
});

require __DIR__.'/development.php';

require __DIR__.'/masterclasses.php';
