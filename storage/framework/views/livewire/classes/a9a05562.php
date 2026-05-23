<?php

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

return new class extends Component {
    use ProfileValidationRules;

    public string $first_name = '';
    public string $second_name = '';
    public string $third_name = '';
    public string $last_name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        // Load profile if not already loaded
        if (!$user->profile) {
            $user->profile()->create([
                'user_id_unique' => User::generateUserId($user->getPrimaryRoleAttribute() ?? 'student'),
            ]);
            $user->refresh();
        }

        $this->first_name = $user->profile?->first_name ?? '';
        $this->second_name = $user->profile?->second_name ?? '';
        $this->third_name = $user->profile?->third_name ?? '';
        $this->last_name = $user->profile?->last_name ?? '';
        $this->email = $user->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        // Update main user email if changed
        if ($user->email !== $validated['email']) {
            $user->email = $validated['email'];
            $user->email_verified_at = null;
        }
        $user->save();

        // Update or create profile with four-part name
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $validated['first_name'],
                'second_name' => $validated['second_name'] ?? null,
                'third_name' => $validated['third_name'] ?? null,
                'last_name' => $validated['last_name'],
            ]
        );

        // Update the name field for backward compatibility
        $fullName = trim(implode(' ', array_filter([
            $validated['first_name'],
            $validated['second_name'],
            $validated['third_name'],
            $validated['last_name']
        ])));
        $user->name = $fullName;
        $user->save();

        $this->dispatch('profile-updated', name: $fullName);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }

    protected function view($data = [])
    {
        return app('view')->file('C:\Users\User\Desktop\New folder\noor-alhuda-lms\storage\framework/views/livewire/views/a9a05562.blade.php', $data);
    }
}; 