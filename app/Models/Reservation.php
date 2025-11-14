<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the user who made the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the car associated with the reservation.
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }


    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->whereHas('user', function($qUser) use ($search) {
                    $qUser->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('car', function($qCar) use ($search) {
                    $qCar->where('brand', 'like', "%{$search}%")
                         ->orWhere('model', 'like', "%{$search}%");
                });
            });
        }

        return $query;
    }

    public function scopePaymentStatusFilter($query, $paymentStatus)
    {
        if ($paymentStatus) {
            return $query->whereHas('payment', function($q) use ($paymentStatus) {
                $q->where('status', $paymentStatus);
            });
        }

        return $query;
    }

    public function scopeReservationStatusFilter($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }

        return $query;
    }











}
