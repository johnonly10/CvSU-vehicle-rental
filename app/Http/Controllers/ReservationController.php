<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($car_id)
    {
        $user = auth()->user();
        $car = Car::find($car_id);
        return view('reservation.create', compact('car', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $car_id)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
    
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
    
        // Check for overlapping reservations
        $overlap = Reservation::where('car_id', $car_id)
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                      ->orWhereBetween('end_date', [$start, $end])
                      ->orWhere(function ($q) use ($start, $end) {
                          $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                      });
            })->exists();
    
        if ($overlap) {
            return back()->withErrors(['date' => 'The selected dates overlap with an existing reservation. Please choose different dates.']);
        }
    
        $car = Car::find($car_id);
        $user = User::find($request->user);
    
        $reservation = new Reservation();
        $reservation->user()->associate($user);
        $reservation->car()->associate($car);
        $reservation->start_date = $start;
        $reservation->end_date = $end;
        $reservation->days = $start->diffInDays($end) + 1;
        $reservation->price_per_day = $car->price_per_day;
        // $reservation->total_price = $reservation->days * $reservation->price_per_day;
        $reservation->status = 'Active';
        // $reservation->payment_status = 'Pending';
        $reservation->save();
    
        $payment = new Payment();
        $payment->reservation_id = $reservation->id;
        $payment->status = 'Pending';
        $payment->total =  $reservation->days * $reservation->price_per_day;
        $payment->save();
    
        
        return view('thankyou', ['reservation' => $reservation, 'payment' => $payment]);
    }
    
 
    

    
    

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        //
    }

    // Edit and Update Payment status
    public function editPayment(Reservation $reservation)
    {
        $reservation = Reservation::find($reservation->id);
        return view('admin.updatePayment', compact('reservation'));
    }

    public function updatePayment(Reservation $reservation, Request $request)
    {
        $payment = Payment::where('reservation_id', $reservation->id)->first();
        
        if ($payment) {
            $payment->status = $request->payment_status;
            $payment->save();
        }
    
        return redirect()->route('adminDashboard');
    }
    
    

    // Edit and Update Reservation Status
    public function editStatus(Reservation $reservation)
    {
        $reservation = Reservation::find($reservation->id);
        return view('admin.updateStatus', compact('reservation'));
    }

    public function updateStatus(Reservation $reservation, Request $request)
    {
        $today = Carbon::today();
        $newStatus = $request->status;
    
        // Only override to 'Ended' if the reservation period has ended and the new status is 'Active'
        if ($today->greaterThanOrEqualTo(Carbon::parse($reservation->end_date)) && $newStatus === 'Active') {
            $reservation->status = 'Ended';
        } else {
            $reservation->status = $newStatus;
        }
    
        $car = $reservation->car;
    
        if (in_array($reservation->status, ['Ended', 'Canceled', 'Completed'])) {
            $car->status = 'Available';
            $car->save();
        }
    
        $reservation->save();
        return redirect()->route('adminDashboard')->with('success', 'Reservation status updated successfully.');
    }
    
    
    
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        //
    }
}
