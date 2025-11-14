<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

use Illuminate\Http\Request;

use App\Models\MonthName;
use App\Models\WeekName;
use App\Models\DayName;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 

class InvoiceController extends Controller
{
    // public function invoice($reservation_id)
    // {

    //     $reservation = Reservation::findOrFail($reservation_id);
    
      
    //     $pdf = PDF::loadView('invoice', compact('reservation'));

    //     $filename = 'Reservation-' . $reservation_id . '-invoice.pdf';
    //     return $pdf->download($filename);
    // }
    
    // INVOICE USER REPORT
    public function invoice($reservation_id)
    {
        $reservation = Reservation::with(['user', 'car', 'payment'])->findOrFail($reservation_id);
    
        if (!$reservation->payment) {
            abort(404, 'Payment information not found for this reservation.');
        }
    
        // Load the PDF view
        $pdf = PDF::loadView('invoice', compact('reservation'))
                  ->setPaper([0, 0, 595.28, 1000]) 
                  ->setOption('margin-left', 0) 
                  ->setOption('margin-right', 0) 
                  ->setOption('margin-top', 0) 
                  ->setOption('margin-bottom', 0); 
        $filename = 'Reservation-' . $reservation_id . '-invoice.pdf';
    
        return $pdf->download($filename);
    }
    



    // ADMIN USER
    public function generatePDF(Request $request)
    {
        // Validate request
        $request->validate([
            'month' => 'required|integer',
            'year' => 'required|integer',
            'monthlyChartImage' => 'required|string',
            'weeklyChartImage' => 'required|string',
            'dailyChartImage' => 'required|string',
        ]);
    
        // Retrieve data from the request
        $selectedMonth = $request->input('month');
        $selectedYear = $request->input('year');
        $monthlyChartImage = $request->input('monthlyChartImage');
        $weeklyChartImage = $request->input('weeklyChartImage');
        $dailyChartImage = $request->input('dailyChartImage');
    
        // Fetch additional data if needed
        $recentUsers = User::orderBy('created_at', 'DESC')->take(10)->get();
        $monthName = MonthName::find($selectedMonth)->name ?? 'Unknown Month';
        

        /*
        $customPaper = array(0, 0, 612, 1152); // 8.5 x 16 inches in points
        */
    
        // Load the view and pass data
        $pdf = PDF::loadView('admin.report-user-pdf', compact(
            'recentUsers',
            'monthlyChartImage',
            'weeklyChartImage',
            'dailyChartImage',
            'selectedMonth',
            'selectedYear',
            'monthName'
        ));
    

        $pdf->setPaper('legal', 'landscape');

        // $pdf->setPaper($customPaper, 'landscape');
    
        // Download the PDF
        return $pdf->download('user_registration_report.pdf');
    }

    public function generateTablePDF(Request $request)
    {
        // Validate request
        $request->validate([
            'month' => 'required|integer',
            'year' => 'required|integer',
        ]);

        // Retrieve data from the request
        $selectedMonth = $request->input('month');
        $selectedYear = $request->input('year');

        // Fetch the month name
        $monthName = MonthName::find($selectedMonth)->name ?? 'Unknown Month';

        // Fetch data for monthly, weekly, and daily registrations

        // Monthly Data
        $userRegistrations = DB::select("
            SELECT COUNT(*) AS TotalUsers, MONTH(created_at) AS MonthNo
            FROM users
            WHERE YEAR(created_at) = ?
            GROUP BY MonthNo
            ORDER BY MonthNo", [$selectedYear]);

        $monthlyData = array_fill(1, 12, 0);
        foreach ($userRegistrations as $data) {
            $monthlyData[$data->MonthNo] = $data->TotalUsers;
        }

        // Weekly Data
        $weeklyData = array_fill(1, 6, 0); // Assuming maximum 6 weeks in a month
        $userCounts = DB::table('users')
            ->selectRaw('WEEK(created_at, 1) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at) - 1 DAY), 1) + 1 as week_number')
            ->selectRaw('COUNT(*) as count')
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->groupBy('week_number')
            ->get();

        foreach ($userCounts as $count) {
            $weekIndex = $count->week_number;
            if (isset($weeklyData[$weekIndex])) {
                $weeklyData[$weekIndex] = $count->count;
            }
        }

        // Daily Data
        $dailyData = array_fill(0, 7, 0);
        $dailyCounts = DB::table('users')
            ->selectRaw('DAYOFWEEK(created_at) as day_of_week')
            ->selectRaw('COUNT(*) as count')
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->groupBy('day_of_week')
            ->get();

        foreach ($dailyCounts as $count) {
            $dayIndex = $count->day_of_week - 2;
            if ($dayIndex < 0) {
                $dayIndex = 6; // Adjust for Sunday
            }
            if (isset($dailyData[$dayIndex])) {
                $dailyData[$dayIndex] = $count->count;
            }
        }

        // Recent Users
        $recentUsers = User::orderBy('created_at', 'DESC')->take(10)->get();

        // Pass all data to the PDF view
        $pdf = PDF::loadView('admin.report-user-table-pdf', [
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'monthName' => $monthName,
            'monthlyData' => $monthlyData,
            'weeklyData' => $weeklyData,
            'dailyData' => $dailyData,
            'recentUsers' => $recentUsers,
        ]);

        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');

        // Optional: Adjust the margins if your PDF library allows it
        // For example, with Dompdf you can set options like this:
        // $pdf->setOptions(['margin_top' => 72]); // 1 inch = 72 points

        // Download the PDF
        return $pdf->download('user_registration_table_report.pdf');
    }






    // ADMIN PAYMENT 
    public function generatePaymentPDF(Request $request)
    {
        // Validate request
        $request->validate([
            'month' => 'required|integer',
            'year' => 'required|integer',
            'monthlyChartImage' => 'required|string',
            'weeklyChartImage' => 'required|string',
            'dailyChartImage' => 'required|string',
        ]);

        // Retrieve data from the request
        $selectedMonth = $request->input('month');
        $selectedYear = $request->input('year');
        $monthlyChartImage = $request->input('monthlyChartImage');
        $weeklyChartImage = $request->input('weeklyChartImage');
        $dailyChartImage = $request->input('dailyChartImage');

        // Fetch additional data if needed
        $recentPayments = Payment::orderBy('created_at', 'DESC')->take(10)->get();
        $monthName = MonthName::find($selectedMonth)->name ?? 'Unknown Month';

        // Load the view and pass data
        $pdf = PDF::loadView('admin.report-payment-pdf', compact(
            'recentPayments',
            'monthlyChartImage',
            'weeklyChartImage',
            'dailyChartImage',
            'selectedMonth',
            'selectedYear',
            'monthName'
        ));

        // Set paper size to Legal and orientation to Landscape
        $pdf->setPaper('legal', 'landscape');

        // Download the PDF
        return $pdf->download('payment_status_report.pdf');
    }


    public function generateBilling(Request $request)
    {
        // 1. Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'today' => 'nullable|boolean',
            'search' => 'nullable|string|max:255',
            'payment_status' => 'nullable|in:Pending,Paid,Canceled',
            'reservation_status' => 'nullable|in:Available,Active,Completed,Ended,Canceled',
        ]);
    
        // 2. Handle validation failures
        if ($validator->fails()) {
            return redirect()->route('report-billing')
                ->withErrors($validator)
                ->withInput();
        }
    
        // 3. Determine the date range based on the "Today" checkbox
        if ($request->has('today') && $request->input('today') == '1') {
            $startDate = Carbon::today()->toDateString();
            $endDate = Carbon::today()->toDateString();
        } else {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        }
    
        // 4. Ensure the end date is not before the start date
        if ($startDate && $endDate && Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
            return redirect()->route('report-billing')
                ->withErrors(['end_date' => 'The end date must be after or equal to the start date.'])
                ->withInput();
        }
    
        // 5. Build the Reservations query with necessary filters
        $reservationsQuery = Reservation::with(['user', 'car', 'payment'])
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->whereHas('user', function($qq) use ($search) {
                        $qq->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('car', function($q2) use ($search) {
                        $q2->where('brand', 'like', "%{$search}%")
                           ->orWhere('model', 'like', "%{$search}%");
                    })
                    ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('reservation_status'), function ($query) use ($request) {
                $query->where('status', $request->input('reservation_status'));
            })
            ->when($request->filled('payment_status'), function ($query) use ($request) {
                $paymentStatus = $request->input('payment_status');
                $query->whereHas('payment', function($q) use ($paymentStatus) {
                    $q->where('status', $paymentStatus);
                });
            });
    
        // 6. Fetch all matching reservations without pagination for PDF
        $reservations = $reservationsQuery->orderBy('created_at', 'desc')->get();
    
        // 7. Calculate the Overall Total by summing payments linked to the filtered reservations
        $overallTotal = $reservations->sum(function($reservation) {
            return $reservation->payment ? $reservation->payment->total : 0;
        });
    
        // 8. Generate the PDF using the filtered reservations and overall total
        $pdf = PDF::loadView('admin.report-billing-pdf', [
            'reservations' => $reservations,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'overallTotal' => $overallTotal
        ])
        ->setPaper('legal', 'landscape'); 
    
        // 9. Return the generated PDF for download
        return $pdf->download('billing_statements.pdf');
    }
    
    
    
    
    
    


}
