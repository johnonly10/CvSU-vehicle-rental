<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
// use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class AddNewUserController extends Controller
{
    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.addUser'); // Correctly reference the view in the 'admin' folder
    }


    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
            'phone' => 'required|numeric|digits:11', 
            'id_type' => 'required|in:PHILSYS,POSTAL,NATIONAL,PHILHEALTH,DRIVERS',
            'id_number' => 'required|numeric|digits:12',
            // 'avatar_choose' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        

        $avatarPath = $request->file('avatar_choose') ? $request->file('avatar_choose')->store('avatars', 'public') : $request->avatar_option;


        $encryptionController = new Encryption_DecryptionController();

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $encryptionController->customEncrypt($request->password),
            'id_type' => $request->id_type,
            'id_number' => $encryptionController->customEncrypt($request->id_number),
            'avatar' => $avatarPath,
            'role' => 'client',
        ]);
        

        return redirect()->route('users')->with('success', 'New user added successfully.');
    }
}
