<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\User;
use App\Models\Car;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class ReservationsPaymentsSeeder extends Seeder
{
    public function run(): void
{
    $users = User::all();
    $cars = Car::all();

    if ($users->isEmpty() || $cars->isEmpty()) {
        $this->command->error('Users or Cars table is empty. Please seed Users and Cars before running this seeder.');
        return;
    }

    $numberOfReservations = 500;

    $reservationStatuses = ['Active', 'Completed', 'Ended', 'Canceled'];
    $paymentStatuses = ['Pending', 'Paid', 'Canceled'];

    for ($i = 0; $i < $numberOfReservations; $i++) {
        $user = $users->random();
        $car = $cars->random();

        $startDate = Carbon::today()->addDays(rand(-365, 365));
        $days = rand(1, 14);
        $endDate = (clone $startDate)->addDays($days);
        $pricePerDay = rand(50, 200);
        $randomReservationStatus = Arr::random($reservationStatuses);
        $reservationCreatedAt = $this->randomDateBetween($startDate->copy()->subDays(60), $startDate);
        $reservationUpdatedAt = $this->randomDateBetween($reservationCreatedAt, $startDate->copy()->addDays(1));

        $reservation = Reservation::create([
            'user_id'       => $user->id,
            'car_id'        => $car->id,
            'start_date'    => $startDate->toDateString(),
            'end_date'      => $endDate->toDateString(),
            'days'          => $days,
            'price_per_day' => $pricePerDay,
            'status'        => $randomReservationStatus,
            'created_at'    => $reservationCreatedAt,
            'updated_at'    => $reservationUpdatedAt,
        ]);

        if ($randomReservationStatus === 'Canceled') {
            $randomPaymentStatus = 'Canceled';
        } else {
            $randomPaymentStatus = Arr::random($paymentStatuses);
        }

        $paymentCreatedAt = $this->randomDateBetween($reservationCreatedAt, $reservationUpdatedAt->copy()->addDays(30));
        $paymentUpdatedAt = $this->randomDateBetween($paymentCreatedAt, $paymentCreatedAt->copy()->addDays(1));

        Payment::create([
            'reservation_id' => $reservation->id,
            'status'         => $randomPaymentStatus,
            'total'          => $days * $pricePerDay,
            'created_at'     => $paymentCreatedAt,
            'updated_at'     => $paymentUpdatedAt,
        ]);
    }

    $this->command->info("Successfully created {$numberOfReservations} reservations and associated payments.");
}

private function randomDateBetween(Carbon $start, Carbon $end): Carbon
{
    return Carbon::createFromTimestamp(rand($start->timestamp, $end->timestamp));
}

}
