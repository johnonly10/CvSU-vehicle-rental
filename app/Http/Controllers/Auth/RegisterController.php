<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Encryption_DecryptionController;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $allowedDomains = ['gmail.com', 'cvsu.edu.ph'];
                    $domain = substr(strrchr($value, "@"), 1);
        
                    if (!in_array(strtolower($domain), $allowedDomains)) {
                        $fail('The ' . $attribute . ' must be a valid email address ending with @gmail.com or @cvsu.edu.ph.');
                    }
                },
            ],
            'phone' => ['required', 'digits:11'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'id_type' => ['required', 'string', 'in:PHILSYS,POSTAL,NATIONAL,PHILHEALTH,DRIVERS'],
            'id_number' => ['required', 'digits:12'],
        ]);
    }
    
    
    

    protected function register(Request $request)
    {
        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        // Handle avatar upload
        if ($request->hasFile('avatar_choose') && $request->file('avatar_choose')->isValid()) {
            $avatarName = $request->name . '-' . Str::random(10) . '.' . $request->file('avatar_choose')->extension();
            $avatarNameNospaces = preg_replace('/\s+/', '', $avatarName);
            $path = $request->file('avatar_choose')->storeAs('/images/avatars', $avatarNameNospaces);
            $user->avatar = '/' . $path;
            $user->save();
        } else {
            $user->avatar = $request->avatar_option;
            $user->save();
        }

        event(new Registered($user));

        $this->guard()->login($user);

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }

    protected function create(array $data)
    {
        $encryptionController = new Encryption_DecryptionController();
    
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $encryptionController->customEncrypt($data['password']),
            'id_type' => $data['id_type'],
            'id_number' => $encryptionController->customEncrypt($data['id_number']),
        ]);
    }
}
