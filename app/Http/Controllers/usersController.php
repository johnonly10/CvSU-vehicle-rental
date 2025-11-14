<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\Reservation;
use App\Http\Controllers\Encryption_DecryptionController;



class usersController extends Controller
{
    public function show(User $user)
    {
        $user = User::with('reservations.payment')->find($user->id);
        return view('admin.clientDetails', compact('user'));
    }
    

    public function create(){
        return view('admin.addAdmin');
    }


    public function editProfile()
    {
        $user = Auth::user();
        $encryptionController = new Encryption_DecryptionController();

        try {
            $user->id_number = $encryptionController->customDecrypt($user->id_number);
        } catch (\Exception $e) {
            $user->id_number = 'N/A'; // Handle decryption failure gracefully
        }

        return view('profile-edit', compact('user'));
    }

   
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $encryptionController = new Encryption_DecryptionController();
    
        $validatedData = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'     => 'nullable|string|max:20',
            'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_type'   => 'required|in:PHILSYS,POSTAL,NATIONAL,PHILHEALTH,DRIVERS',
            'id_number' => 'required|digits:12', 
        ]);
    
        $user->name      = $validatedData['name'];
        $user->email     = $validatedData['email'];
        $user->phone     = $validatedData['phone'] ?? $user->phone;
        $user->id_type   = $validatedData['id_type'];
    
        try {
            $user->id_number = $encryptionController->customEncrypt($validatedData['id_number']);
        } catch (\Exception $e) {
            return back()->withErrors(['id_number' => 'Failed to encrypt ID number.']);
        }
    
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $avatarName = $request->name . '-' . Str::random(10) . '.' . $request->file('avatar')->extension();
            $avatarNameNospaces = preg_replace('/\s+/', '', $avatarName);
            $directory = $user->avatar ? pathinfo(str_replace('storage/', '', $user->avatar), PATHINFO_DIRNAME) : 'images/avatars';
            $path = $request->file('avatar')->storeAs($directory, $avatarNameNospaces);
    
            $user->avatar = '/' . $path; 
        }
        $user->save();
    
        return redirect()->route('clientReservation')->with('success', 'Profile updated successfully.');
    }
    

    
    

    public function showChangePasswordForm()
    {
        return view('profile-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'string'],
            'new_password'          => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        $encryptionController = new Encryption_DecryptionController();

        if (!$encryptionController->comparePasswords($user->password, $request->current_password)) {
            return back()->withErrors(['current_password' => 'Current password does not match our records.']);
        }

        $user->password = $encryptionController->customEncrypt($request->new_password);
        $user->save();

        return redirect()->route('clientReservation')->with('success', 'Password changed successfully.');
    }

    
    

    public function clientReservations()
    {
        $reservations = Reservation::where('user_id', Auth::user()->id)
            ->with('payment')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('clientReservations', compact('reservations'));
    }
    


    
    

}
