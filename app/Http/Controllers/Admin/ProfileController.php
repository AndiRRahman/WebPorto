<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileSetting;
use App\Services\GithubContributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = ProfileSetting::query()->first() ?? new ProfileSetting();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request, GithubContributionService $github)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:180'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
            'availability_text' => ['nullable', 'string', 'max:120'],
            'photo' => ['nullable', 'string', 'max:2048'],
            'photo_file' => ['nullable', 'image', 'max:4096'],
            'github_username' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9-]+$/'],
            'github_token' => ['nullable', 'string', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
            'email' => ['nullable', 'email', 'max:255'],
            'cv_url' => ['nullable', 'string', 'max:2048'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'github_username.regex' => 'Username GitHub hanya boleh berisi huruf, angka, dan tanda hubung (-).',
            'photo_file.image' => 'File foto profil harus berupa gambar (JPG, PNG, WEBP).',
            'cv_file.mimes' => 'File CV harus berformat PDF.',
        ]);

        $profile = ProfileSetting::query()->first() ?? new ProfileSetting();
        $oldUsername = (string) $profile->github_username;

        $photoPath = $validated['photo'] ?? $profile->photo;
        if ($request->boolean('remove_photo')) {
            $photoPath = null;
        }
        if ($request->hasFile('photo_file')) {
            $stored = $request->file('photo_file')->store('profile', 'public');
            $photoPath = Storage::url($stored);
        }

        $cvPath = $validated['cv_url'] ?? $profile->cv_url;
        if ($request->boolean('remove_cv')) {
            $cvPath = null;
        }
        if ($request->hasFile('cv_file')) {
            $storedCv = $request->file('cv_file')->store('cv', 'public');
            $cvPath = Storage::url($storedCv);
        }

        $username = !empty($validated['github_username']) ? trim($validated['github_username']) : null;
        $githubUrl = !empty($validated['github_url'])
            ? $validated['github_url']
            : ($username ? "https://github.com/{$username}" : null);

        $profile->fill([
            'name' => $validated['name'] ?? null,
            'headline' => $validated['headline'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'availability_text' => !empty($validated['availability_text']) ? trim($validated['availability_text']) : null,
            'photo' => $photoPath,
            'github_username' => $username,
            'github_url' => $githubUrl,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'email' => $validated['email'] ?? null,
            'cv_url' => $cvPath,
        ]);

        // Only update token when explicitly provided (so leaving blank keeps existing token)
        if ($request->filled('github_token')) {
            $profile->github_token = trim((string) $validated['github_token']);
        } elseif ($request->boolean('clear_github_token')) {
            $profile->github_token = null;
        }

        $profile->save();

        // Auto-sync when requested or when GitHub username newly set/changed
        if ($username && ($request->boolean('sync_now') || $username !== $oldUsername)) {
            $sync = $github->sync($profile);
            if ($sync['ok']) {
                return redirect()->route('admin.profile.edit')->with('success', 'Profil disimpan & ' . $sync['message']);
            }

            return redirect()->route('admin.profile.edit')
                ->with('success', 'Profil berhasil disimpan.')
                ->with('error', $sync['message']);
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profil & pengaturan berhasil disimpan.');
    }

    public function syncGithub(GithubContributionService $github)
    {
        $profile = ProfileSetting::query()->first();

        if (!$profile || empty($profile->github_username)) {
            return redirect()->route('admin.profile.edit')->with('error', 'Isi dan simpan Username GitHub terlebih dahulu sebelum sinkronisasi.');
        }

        $result = $github->sync($profile);

        return redirect()->route('admin.profile.edit')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
