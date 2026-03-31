<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\AlertService;
use App\Traits\FileUploadTrait;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use FileUploadTrait;

    public function index(): View
    {
        return view('frontend.dashboard.account.index');
    }

    public function profileUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'unique:users,email,' . auth('web')->user()->id],
            'avatar'=> ['nullable', 'image', 'max:2048']
        ]);

        $user = auth('web')->user();
        if ($request->hasFile('avatar')) {
            $filepath = $this->uploadFile($request->file('avatar'), $user->avatar);
            $filepath ? $user->avatar = $filepath : null;
        }
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        AlertService::updated('profile');
        //example
        // AlertService::updated(null, 'Email updated and saved!');

        return redirect()->back();
    }

    public function passwordUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            "current_password" => ['required', 'string', 'current_password'],
            "password" => ['required', 'min:8', 'string', 'confirmed']
        ]);

        $user = auth('web')->user();

        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'The new password cannot be the same as the old one.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        AlertService::updated('password');

        return redirect()->back();
    }
}
