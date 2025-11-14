<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Car;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Support\Facades\Crypt;
// use App\Models\Contact;
use App\Http\Controllers\Encryption_DecryptionController;

class adminDashboardController extends Controller
{

    public function __invoke(Request $request)
    {
        // Validate the filter inputs
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'payment_status' => 'nullable|in:Pending,Paid,Canceled',
            'status' => 'nullable|in:Available,Active,Completed,Ended,Canceled',
        ]);
    
        // Retrieve validated inputs
        $search = $validated['search'] ?? null;
        $paymentStatus = $validated['payment_status'] ?? null;
        $reservationStatus = $validated['status'] ?? null;
    
        // Log the received filter parameters for debugging
        \Log::info('Admin Dashboard Filters:', [
            'search' => $search,
            'payment_status' => $paymentStatus,
            'status' => $reservationStatus,
        ]);
    
        // Build the query using scopes
        $query = Reservation::with(['user', 'car', 'payment'])
            ->search($search)
            ->paymentStatusFilter($paymentStatus)
            ->reservationStatusFilter($reservationStatus);
    
        // Debugging: Log the SQL query
        \Log::info('Reservation Query:', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);
    
        // Paginate the results
        $reservations = $query->paginate(10)->appends($request->all());
    
        // Additional data for the dashboard
        $clients = User::where('role', 'client')->count();
        $admins = User::where('role', 'admin')->count();
        $cars = Car::all();
        $avatars = User::all();
        $payments = Payment::all(); 
    
        return view('admin.adminDashboard', compact('clients', 'avatars', 'admins', 'cars', 'reservations', 'payments'));
    }

    public function sensitiveData($user_id, Request $request)
    {

        $user = User::findOrFail($user_id);
    
        $reservations = Reservation::with(['user', 'car'])
            ->where('user_id', $user_id)
            ->paginate(10);
    
        return view('admin.adminDashboard-sensitive', compact('reservations', 'user'));
    }
    


    
    
    
    // public function contacts(Request $request)
    // {
    //     $search = $request->input('search');
    
    //     $contacts = Contact::when($search, function($query, $search) {
    //             return $query->where('name', 'like', "%{$search}%")
    //                          ->orWhere('email', 'like', "%{$search}%")
    //                          ->orWhere('phone', 'like', "%{$search}%");
    //         })
    //         ->orderBy('created_at', 'DESC')
    //         ->paginate(10)
    //         ->appends(['search' => $search]); // Retain the search query in pagination links
    
    //     return view('admin.contacts', compact('contacts', 'search'));
    // }
    

    // public function contact_delete($id)
    // {
    //     $contact = Contact::findOrFail($id);
    //     $contact->delete();

    //     return redirect()->route('admin.contacts')->with('status', 'Contact has been deleted successfully!');
    // }
    
}
