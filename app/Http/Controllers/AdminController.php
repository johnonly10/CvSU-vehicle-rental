<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    public function users(Request $request)
    {
        // Search functionality
        $search = $request->input('search');
        
        // Query for admins
        $admins = User::where('role', 'admin')->get();

        // Query for clients with search functionality
        $clients = User::where('role', 'client')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('admin.users', compact('admins', 'clients'));
    }



    public function contacts(Request $request)
    {
        $search = $request->input('search');
    
        $contacts = Contact::when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(10)
            ->appends(['search' => $search]); // Retain the search query in pagination links
    
        return view('admin.contacts', compact('contacts', 'search'));
    }
    

    public function contact_delete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts')->with('status', 'Contact has been deleted successfully!');
    }


  






}
