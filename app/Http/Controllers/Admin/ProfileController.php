<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display the user's profile view.
     */
    public function view(Request $request): View
    {
        return view('profile.view', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user's profile edit form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'defaultAvatars' => $this->getDefaultAvatars(),
            'defaultAvatarsCompany' => $this->getDefaultAvatarsCompany(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update($locale, Request $request)
    {   
        $avatar_validate = [
            'image',
            'mimes:jpg,jpeg,png,gif,svg',
            'max:2048',
            'dimensions:min_width=490,max_width=510,min_height=490,max_height=510'
        ];
        if ($request->has('save'))
        {
            $avatar_validate[] = 'nullable';
            $request->validate(['avatar' => $avatar_validate]);

            $user = $request->user();
            $user->fill($request->except('avatar'));
            
            if ($request->has('avatar_default') && !empty($request->avatar_default)) 
            {
                $this->setDefaultAvatar($request, $user);
            }
            elseif ($request->has('avatar_default_company') && !empty($request->avatar_default_company)) 
            {
                $this->setDefaultAvatarCompany($request, $user);
            }
            elseif ($request->hasFile('avatar')) 
            {
                $this->updateAvatar($request, $user);
            }

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            return Redirect::route('profile.edit', $locale)->with('status', 'profile-updated');
        }
        else if ($request->has('avatar_default_company_delete'))
        {
            $avatar_default_company_delete = 'avatars/' . $this->get_path_company() . '/' . $request->input('avatar_default_company_delete');
            Storage::disk('public')->delete($avatar_default_company_delete);
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        }
        else if ($request->hasFile('default_avatar_company'))
        {
            $avatar_validate[] = 'required';
            $request->validate(['default_avatar_company' => $avatar_validate]);

            $this->store_files($request->file('default_avatar_company'), 'avatars');
            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        return redirect()->back();
    }

    /**
     * Set the user's avatar to a default avatar.
     */
    protected function setDefaultAvatar(Request $request, $user)
    {
        if ($user->avatar && !str_starts_with($user->avatar, 'avatars/default/')) {
            if (strpos($user->avatar, $this->get_path_company()) === false) {
                Storage::disk('public')->delete($user->avatar);
                Log::info('Old custom avatar deleted');
            }
        }
        $user->avatar = 'avatars/default/' . $request->avatar_default;
    }

    /**
     * Set the user's avatar to a default avatar company.
     */
    protected function setDefaultAvatarCompany(Request $request, $user)
    {
        if ($user->avatar && !str_starts_with($user->avatar, 'avatars/default/')) {
            if (strpos($user->avatar, $this->get_path_company()) === false) {
                Storage::disk('public')->delete($user->avatar);
                Log::info('Old custom avatar deleted');
            }
        }
        $user->avatar = 'avatars/' . $this->get_path_company() . '/' . $request->avatar_default_company;    
    }

    /**
     * Update the user's avatar.
     */
    protected function updateAvatar(Request $request, $user)
    {
        Log::info('Avatar update initiated'); 

        // Delete old custom avatar if exists
        if ($user->avatar && !str_starts_with($user->avatar, 'avatars/default/')) {
            Storage::disk('public')->delete($user->avatar);
            Log::info('Old custom avatar deleted');
        }

        // Store new avatar
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        Log::info('Avatar stored at: ' . $avatarPath); 

        $user->avatar = $avatarPath;
    }

    /**
     * Get the list of default avatars.
     */
    protected function getDefaultAvatars()
    {
        return [
            asset('assets/images/profile/user-1.jpg'),
            asset('assets/images/profile/user-2.jpg'),
            asset('assets/images/profile/user-3.jpg'),
            asset('assets/images/profile/user-4.jpg'),
            asset('assets/images/profile/user-5.jpg'),
            asset('assets/images/profile/user-6.jpg'),
            asset('assets/images/profile/user-7.jpg'),
            asset('assets/images/profile/user-8.jpg'),
            asset('assets/images/profile/user-9.jpg'),
            asset('assets/images/profile/user-10.jpg'),
            asset('assets/images/profile/user-11.jpg'),
            asset('assets/images/profile/user-12.jpg'),
        ];
    }

    /**
     * Get the list of default avatars company.
     */
    protected function getDefaultAvatarsCompany()
    {
        $path_avatar_company = $this->get_path('avatars');
        $allFiles = Storage::allFiles($path_avatar_company);
        $path_avatar_company = [];
        foreach ($allFiles as $file)
        {
            $path_avatar_company[] = asset(Storage::url($file));
        }
        return $path_avatar_company;
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Change password.
     */
    public function change_password(Request $request): View
    {
        return view('profile.update-password', [
            'user' => $request->user(),
        ]);
    }

    public function update_password(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[0-9]).+$/',
                'confirmed'
            ],
        ], [
            'password.regex' => 'Le mot de passe doit contenir au moins 1 chiffre.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.'
        ]);
        
        // Validate current password
        if (!Hash::check($request->current_password, $request->user()->password)) {
            return back()->withErrors(['current_password' => __('The provided password does not match your current password.'),
            ])->withInput();
        }
        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->password_plain = $request->password;
        $user->save();
        return Redirect::route('profile.update-password')->with('status', 'password-updated');
    }
    
}