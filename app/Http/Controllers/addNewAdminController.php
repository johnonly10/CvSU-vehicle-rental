<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Controllers\Encryption_DecryptionController;
use Illuminate\Auth\Events\Registered;

class addNewAdminController extends Controller
{
    /**
     * Validate the incoming registration data.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'numeric', 'digits:11'],
            'id_type' => ['required', 'in:PHILSYS,POSTAL,NATIONAL,PHILHEALTH,DRIVERS'],
            'id_number' => ['required', 'numeric', 'digits:12'],
        ]);
    }
    

    /**
     * Handle the registration of a new admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function register(Request $request)
    {
        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        // Handle avatar upload
        if ($request->hasFile('avatar_choose') && $request->file('avatar_choose')->isValid()) {
            $avatarName = $request->name . '-' . Str::random(10) . '.' . $request->file('avatar_choose')->extension();
            $avatarNameNospaces = preg_replace('/\s+/', '', $avatarName);
            $path = $request->file('avatar_choose')->storeAs('/images/avatars', $avatarNameNospaces, 'public');
            $user->avatar = '/' . $path;
            $user->save();
        } else {
            $user->avatar = $request->avatar_option;
            $user->save();
        }

        event(new Registered($user));

        return redirect()->route('users')->with('success', 'New admin added successfully.');
    }

    /**
     * Create a new admin user instance.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $encryptionController = new Encryption_DecryptionController();
    
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'id_type' => $data['id_type'],
            'id_number' => $encryptionController->customEncrypt($data['id_number']),
            'password' => $encryptionController->customEncrypt($data['password']),
            'role' => 'admin',
        ]);
    }
    
}
