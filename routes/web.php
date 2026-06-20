<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StrayReportController;
use App\Http\Controllers\UserPetController;
use App\Http\Controllers\AdoptionListingController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\PetMatchController;
use App\Http\Controllers\AdminController;


// ─── Root redirect ─────────────────────────────────────────────
Route::get('/', function () {
    if (Auth::guard('web')->check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }
    if (Auth::guard('shelter')->check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
})->name('welcome');

// ─── Auth scaffolding ──────────────────────────────────────────
require __DIR__.'/auth.php';



// ─── USER + SHELTER routes (shared pages, admins blocked) ─────
Route::middleware(['auth:web,shelter', 'block.admin'])->group(function () {

    Route::get('/home', fn() => view('home'))->name('home');

    Route::get('/policy/adoption', fn() => view('policies.adoption'))->name('policy.adoption');
    Route::get('/policy/report',   fn() => view('policies.report'))->name('policy.report');

    Route::get('/learn', function () {
        $history = [];
        if (Auth::guard('web')->check()) {
            $session = \App\Models\ChatbotSession::where('user_id', Auth::id())->first();
            $history = $session ? ($session->messages ?? []) : [];
        }
        return view('learn', ['chatHistory' => $history]);
    })->name('learn');

    // Profile (users + shelters)
    Route::get('/profile',         [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // My Pets
    Route::get('/mypets',                [UserPetController::class, 'index'])->name('mypets');
    Route::post('/mypets',               [UserPetController::class, 'store'])->name('mypets.store');
    Route::get('/mypets/{userPet}/edit', [UserPetController::class, 'edit'])->name('mypets.edit');
    Route::put('/mypets/{userPet}',      [UserPetController::class, 'update'])->name('mypets.update');
    Route::delete('/mypets/{userPet}',   [UserPetController::class, 'destroy'])->name('mypets.destroy');

    // Pet Events
    Route::post('/mypets/{userPet}/events',  [UserPetController::class, 'storeEvent'])->name('pets.events.store');
    Route::post('/events/{petEvent}/toggle', [UserPetController::class, 'toggleEvent'])->name('pets.events.toggle');
    Route::delete('/events/{petEvent}',      [UserPetController::class, 'destroyEvent'])->name('pets.events.destroy');

    // Stray Reports
    Route::get('/report',                    [StrayReportController::class, 'index'])->name('report');
    Route::get('/report/add',                [StrayReportController::class, 'create'])->name('report.add');
    Route::post('/report',                   [StrayReportController::class, 'store'])->name('report.store');
    Route::delete('/report/{strayReport}',   [StrayReportController::class, 'destroy'])->name('report.destroy');

    // Find My Pet (AI image matching)
    Route::get('/find-pet',         [PetMatchController::class, 'index'])->name('findpet');
    Route::post('/find-pet/search', [PetMatchController::class, 'search'])->name('findpet.search');

    // Rescue Claims
    Route::post('/report/{strayReport}/rescue',     [\App\Http\Controllers\RescueClaimController::class, 'store'])->name('rescue.store');
    Route::get('/myclaims',                          [\App\Http\Controllers\RescueClaimController::class, 'myClaims'])->name('myclaims');
    Route::post('/claims/{rescueClaim}/proof',      [\App\Http\Controllers\RescueClaimController::class, 'uploadProof'])->name('claims.proof');
    Route::delete('/claims/{rescueClaim}',           [\App\Http\Controllers\RescueClaimController::class, 'destroy'])->name('claims.destroy');

   // ─── Adoption Listings (new system) ─────────────────────────
    Route::get('/adopt',                              [AdoptionListingController::class, 'index'])->name('adopt');
    Route::get('/adopt/add',                          [AdoptionListingController::class, 'create'])->name('adopt.add');
    Route::post('/adopt',                             [AdoptionListingController::class, 'store'])->name('adopt.store');
    Route::get('/my-listings',                        [AdoptionListingController::class, 'myListings'])->name('adopt.mine');
    Route::get('/adopt/{adoptionListing}',            [AdoptionListingController::class, 'show'])->name('adopt.show');
    Route::delete('/adopt/{adoptionListing}',         [AdoptionListingController::class, 'destroy'])->name('adopt.destroy');
    Route::post('/adopt/{adoptionListing}/mark-adopted', [AdoptionListingController::class, 'markAdopted'])->name('adopt.markAdopted');

    // ─── Adoption Requests ──────────────────────────────────────
    Route::post('/adopt/{adoptionListing}/request',          [AdoptionRequestController::class, 'store'])->name('adopt.request');
    Route::get('/my-adoption-requests',                       [AdoptionRequestController::class, 'myRequests'])->name('adopt.requests.mine');
    Route::post('/adoption-requests/{adoptionRequest}/approve', [AdoptionRequestController::class, 'approve'])->name('adopt.request.approve');
    Route::post('/adoption-requests/{adoptionRequest}/reject',  [AdoptionRequestController::class, 'reject'])->name('adopt.request.reject');
    Route::delete('/adoption-requests/{adoptionRequest}',       [AdoptionRequestController::class, 'destroy'])->name('adopt.request.destroy');

    // ─── Notifications ──────────────────────────────────────────
    Route::get('/notifications',                          [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{notification}/open',     [\App\Http\Controllers\NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/mark-all-read',           [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{notification}',        [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/clear-all',               [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('notifications.clearAll');
});

// ─── USER-ONLY routes (chatbot write endpoints, no shelters) ──
Route::middleware(['auth:web', 'block.admin'])->group(function () {
    Route::post('/learn/chat',       [\App\Http\Controllers\ChatbotController::class, 'send'])->name('chatbot.send');
    Route::post('/learn/chat/clear', [\App\Http\Controllers\ChatbotController::class, 'clear'])->name('chatbot.clear');
});


// ─── ADMIN routes ──────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth:web', 'admin'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Admin's own profile
    Route::get('profile',         [ProfileController::class, 'show'])->name('profile');
    Route::post('profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('users',                       [AdminController::class, 'users'])->name('users');
    Route::post('users/{user}/ban',           [AdminController::class, 'banUser'])->name('users.ban');
    Route::post('users/{user}/unban',         [AdminController::class, 'unbanUser'])->name('users.unban');
    Route::delete('users/{user}',             [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('shelters',                    [AdminController::class, 'shelters'])->name('shelters');
    Route::post('shelters/{shelter}/approve', [AdminController::class, 'approveShelter'])->name('shelters.approve');
    Route::post('shelters/{shelter}/reject',  [AdminController::class, 'rejectShelter'])->name('shelters.reject');
    Route::delete('shelters/{shelter}',       [AdminController::class, 'deleteShelter'])->name('shelters.delete');

    Route::get('reports',                    [AdminController::class, 'reports'])->name('reports');
    // Pet matching index management
    Route::get('pet-match/status', [PetMatchController::class, 'status'])->name('pet-match.status');
    Route::post('pet-match/rebuild', [PetMatchController::class, 'rebuild'])->name('pet-match.rebuild');
    Route::delete('reports/{strayReport}',   [AdminController::class, 'deleteReport'])->name('reports.delete');
    Route::get('claims',                     [AdminController::class, 'claims'])->name('claims');
    Route::post('claims/{rescueClaim}/approve', [AdminController::class, 'approveClaim'])->name('claims.approve');
    Route::post('claims/{rescueClaim}/reject',  [AdminController::class, 'rejectClaim'])->name('claims.reject');

   // ─── Adoption Listings moderation ───────────────────────────
    Route::get('adoption-listings',                          [AdminController::class, 'adoptionListings'])->name('adoption-listings');
    Route::post('adoption-listings/{adoptionListing}/approve', [AdminController::class, 'approveListing'])->name('adoption-listings.approve');
    Route::post('adoption-listings/{adoptionListing}/reject',  [AdminController::class, 'rejectListing'])->name('adoption-listings.reject');
    Route::delete('adoption-listings/{adoptionListing}',       [AdminController::class, 'deleteListing'])->name('adoption-listings.delete');

    // ─── Adoption Requests oversight (new) ──────────────────────
    Route::get('adoption-requests',                         [AdminController::class, 'adoptionRequests'])->name('adoption-requests');
    Route::delete('adoption-requests/{adoptionRequest}',    [AdminController::class, 'deleteAdoptionRequest'])->name('adoption-requests.delete');
});