<?php

use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ExperientController;
use App\Http\Controllers\Admin\ExperientDetailController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SkillController;
use App\Models\Certificate;
use App\Models\Experient;
use App\Models\ProfileSetting;
use App\Models\ProjectCategory;
use App\Models\Skill;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'profile' => ProfileSetting::current(),
        'projectCount' => Experient::count(),
        'skillCount' => Skill::count(),
        'certificateCount' => Certificate::count(),
        'featured' => Experient::with('tags')->latest()->take(3)->get(),
        'certificates' => Certificate::latest()->take(6)->get(),
        'coreSkills' => Skill::all(),
    ]);
});

Route::get('/experients', function () {
    $experients = Experient::with('tags')->orderBy('id')->get();
    return view('experients', compact('experients'));
});

Route::get('/experients/{experient}', function (Experient $experient) {
    $experient->load(['tags', 'blocks', 'projectCategory', 'projectLinks']);
    $prev = Experient::where('id', '<', $experient->id)->orderByDesc('id')->first();
    $next = Experient::where('id', '>', $experient->id)->orderBy('id')->first();
    return view('experient_detail', compact('experient', 'prev', 'next'));
})->name('experients.show');

Route::get('/skills', function () {
    $skills = Skill::all();
    return view('skills', compact('skills'));
});

Route::get('/certificates', function () {
    $certificates = Certificate::orderByDesc('date')->latest()->get();
    return view('certificates', compact('certificates'));
})->name('certificates.public');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('admin');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard', [
            'totalSkills' => Skill::count(),
            'totalExperients' => Experient::count(),
            'totalCertificates' => Certificate::count(),
            'totalTags' => Tag::count(),
            'recentExperients' => Experient::with('tags')->latest()->take(5)->get(),
            'recentCertificates' => Certificate::latest()->take(5)->get(),
            'projectsByCategory' => ProjectCategory::has('experients')
                ->withCount('experients')
                ->orderByDesc('experients_count')
                ->get()
                ->map(fn ($c) => (object) ['category' => $c->name, 'total' => $c->experients_count]),
        ]);
    })->name('admin.dashboard');

    Route::prefix('admin')->group(function () {
        Route::resource('skills', SkillController::class)->except('show')->names('skills');

        Route::get('experients/{experient}/builder', [ExperientDetailController::class, 'edit'])->name('experients.builder');
        Route::put('experients/{experient}/builder', [ExperientDetailController::class, 'update'])->name('experients.builder.update');
        Route::resource('experients', ExperientController::class)->except('show')->names('experients');

        Route::resource('certificates', CertificateController::class)->except('show')->names('certificates');

        Route::get('profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('admin.profile.update');
        Route::post('profile/sync-github', [ProfileController::class, 'syncGithub'])->name('admin.profile.sync-github');
    });
});
