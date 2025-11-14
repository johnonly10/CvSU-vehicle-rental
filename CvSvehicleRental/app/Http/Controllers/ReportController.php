<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\MonthName;
use App\Models\WeekName;
use App\Models\DayName;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 
use App\Models\Reservation;

class ReportController extends Controller
{

    public function index(Request $request)
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $selectedYear = $request->input('year', $currentYear);
        $selectedMonth = $request->input('month', $currentMonth);
        $selectedWeek = $request->input('week', null);
    
        $weeklyData = array_fill(1, 6, 0);
        $newUsersCount = null;
        $newUsers = null;
        $startDate = null;
        $endDate = null;
        $chartData = null;
    
        if ($request->isMethod('POST') && $request->has(['start_date', 'end_date'])) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
    
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
    
            $newUsersCount = User::whereBetween('created_at', [$startDate, $endDate])->count();
    
            $userRegistrations = User::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();
    
            $chartData = [
                'dates' => $userRegistrations->pluck('date')->map(function ($date) {
                    return Carbon::parse($date)->format('Y-m-d');
                })->toArray(),
                'counts' => $userRegistrations->pluck('count')->toArray(),
            ];
    
            $newUsers = User::whereBetween('created_at', [$startDate, $endDate])->get();
        }
    
        $recentUsers = User::orderBy('created_at', 'DESC')->take(10)->get();
    
        $userRegistrations = DB::select("SELECT COUNT(*) AS TotalUsers, MONTH(created_at) AS MonthNo FROM users WHERE YEAR(created_at) = ? GROUP BY MonthNo ORDER BY MonthNo", [$selectedYear]);
    
        $monthlyData = array_fill(1, 12, 0);
        foreach ($userRegistrations as $data) {
            $monthlyData[$data->MonthNo] = $data->TotalUsers;
        }
        $userRegistrationsByMonth = implode(',', $monthlyData);
    
        // Weekly data - keeping original logic
        $weeklyData = array_fill(1, 6, 0);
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
        $weeklyChartData = implode(',', $weeklyData);
    
        // Daily data with weekly filter
        $dailyData = array_fill(0, 7, 0);
        $dailyQuery = DB::table('users')
            ->selectRaw('DAYOFWEEK(created_at) as day_of_week')
            ->selectRaw('COUNT(*) as count')
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth);
            
        // Apply week filter only to daily data
        if ($selectedWeek) {
            $dailyQuery->whereRaw('WEEK(created_at, 1) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at) - 1 DAY), 1) + 1 = ?', [$selectedWeek]);
        }
            
        $dailyCounts = $dailyQuery->groupBy('day_of_week')->get();
    
        foreach ($dailyCounts as $count) {
            $dayIndex = $count->day_of_week - 2;
            if ($dayIndex < 0) {
                $dayIndex = 6;
            }
            if (isset($dailyData[$dayIndex])) {
                $dailyData[$dayIndex] = $count->count;
            }
        }
        $dailyChartData = implode(',', $dailyData);
    
        $availableMonths = MonthName::all();
        $availableWeeks = WeekName::all();
        $yearRange = range($currentYear, $currentYear - 10);
    
        $pageTitle = 'User Registrations Report';
    
        return view('admin.report-user', compact(
            'recentUsers',
            'userRegistrationsByMonth',
            'weeklyChartData',
            'dailyChartData',
            'availableMonths',
            'availableWeeks',
            'yearRange',
            'selectedMonth',
            'selectedYear',
            'selectedWeek',
            'pageTitle',
            'newUsersCount',
            'newUsers',
            'startDate',
            'endDate',
            'chartData'
        ))->with('showChart', true);
    }

    



    public function paymentIndex(Request $request)
    {
        
        $currentYear = now()->year;
        $currentMonth = now()->month;
        $selectedYear = $request->input('year', $currentYear);
        $selectedMonth = $request->input('month', $currentMonth);
        $selectedWeek = $request->input('week', null);  // Added weekly filter
        $paymentStatuses = ['Pending', 'Paid', 'Canceled'];

        // Monthly data - unchanged
        $monthlyPayments = Payment::select(DB::raw('MONTH(created_at) as month_number'), 'status', DB::raw('COUNT(*) as count'))
            ->whereYear('created_at', $selectedYear)
            ->groupBy('month_number', 'status')
            ->get();

        $months = DB::table('month_names')
            ->orderBy('id', 'asc') 
            ->pluck('name', 'id')
            ->toArray();

        $monthlyChartData = [
            'labels' => array_values($months),
            'data' => []
        ];

        foreach ($paymentStatuses as $status) {
            $monthlyChartData['data'][$status] = array_fill(0, 12, 0); 
        }

        foreach ($monthlyPayments as $payment) {
            $monthIndex = $payment->month_number - 1; 
            if (isset($months[$payment->month_number])) {
                $monthlyChartData['data'][$payment->status][$monthIndex] = $payment->count;
            }
        }

        // Weekly data - unchanged
        $weeklyPayments = DB::table('payments')
            ->select(DB::raw('WEEK(created_at, 1) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at) - 1 DAY), 1) + 1 as week_number'), 'status', DB::raw('COUNT(*) as count'))
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->groupBy('week_number', 'status')
            ->get();

        $weeks = DB::table('week_names')
            ->orderBy('id', 'asc') 
            ->pluck('name', 'id')
            ->toArray();

        $weeklyChartData = [
            'labels' => array_values($weeks), 
            'data' => []
        ];

        foreach ($paymentStatuses as $status) {
            $weeklyChartData['data'][$status] = array_fill(0, count($weeks), 0); 
        }

        foreach ($weeklyPayments as $payment) {
            $weekIndex = $payment->week_number - 1; 
            if (isset($weeklyChartData['data'][$payment->status][$weekIndex])) {
                $weeklyChartData['data'][$payment->status][$weekIndex] = $payment->count;
            }
        }

        // Daily data with weekly filter
        $dailyPaymentsQuery = DB::table('payments')
            ->select(DB::raw('DAYOFWEEK(created_at) as day_of_week'), 'status', DB::raw('COUNT(*) as count'))
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth);

        // Apply week filter only to daily data
        if ($selectedWeek) {
            $dailyPaymentsQuery->whereRaw('WEEK(created_at, 1) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at) - 1 DAY), 1) + 1 = ?', [$selectedWeek]);
        }

        $dailyPayments = $dailyPaymentsQuery->groupBy('day_of_week', 'status')->get();

        $dayMap = [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];

        $dailyChartData = [
            'labels' => array_values($dayMap), 
            'data' => []
        ];

        foreach ($paymentStatuses as $status) {
            $dailyChartData['data'][$status] = array_fill(0, 7, 0); 
        }

        foreach ($dailyPayments as $payment) {
            $dayIndex = $payment->day_of_week - 1; 
            if (isset($dailyChartData['data'][$payment->status][$dayIndex])) {
                $dailyChartData['data'][$payment->status][$dayIndex] = $payment->count;
            }
        }

        $recentPayments = Payment::orderBy('created_at', 'DESC')->take(10)->get();
        $availableMonths = DB::table('month_names')->get();
        $availableWeeks = DB::table('week_names')->get(); // Added for week filter dropdown
        $yearRange = range($currentYear, $currentYear - 10);
        $pageTitle = 'Payment Status Report';

        return view('admin.report-payment', compact(
            'recentPayments',
            'monthlyChartData',
            'weeklyChartData',
            'dailyChartData',
            'availableMonths',
            'availableWeeks',
            'yearRange',
            'selectedMonth',
            'selectedYear',
            'selectedWeek',
            'pageTitle'
        ));
    }
    


    public function billing(Request $request)
    {
      
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'today' => 'nullable|boolean',
            'search' => 'nullable|string|max:255',
            'payment_status' => 'nullable|in:Pending,Paid,Canceled',
            'reservation_status' => 'nullable|in:Available,Active,Completed,Ended,Canceled',
        ]);
    
    
        if ($validator->fails()) {
            return redirect()->route('report-billing')
                ->withErrors($validator)
                ->withInput();
        }
    
     
        if ($request->has('today') && $request->input('today') == '1') {
            $startDate = Carbon::today()->toDateString();
            $endDate = Carbon::today()->toDateString();
        } else {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        }
    
       
        if ($startDate && $endDate && Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
            return redirect()->route('report-billing')
                ->withErrors(['end_date' => 'The end date must be after or equal to the start date.'])
                ->withInput();
        }
    
      
        $reservationsQuery = Reservation::with(['user', 'car', 'payment']);
    
        
        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $reservationsQuery->whereBetween('created_at', [$start, $end]);
        }
    
        if ($request->filled('search')) {
            $search = $request->input('search');
            $reservationsQuery->where(function($query) use ($search) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('car', function($q) use ($search) {
                    $q->where('brand', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%");
                })
                ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($request->filled('payment_status')) {
            $paymentStatus = $request->input('payment_status');
            $reservationsQuery->whereHas('payment', function($q) use ($paymentStatus) {
                $q->where('status', $paymentStatus);
            });
        }
    
        if ($request->filled('reservation_status')) {
            $status = $request->input('reservation_status');
            $reservationsQuery->where('status', $status);
        }
    
        $reservations = $reservationsQuery->orderBy('created_at', 'desc')->paginate(10);
        $paymentQuery = Payment::query();

        if ($request->filled('payment_status')) {
            $paymentQuery->where('status', $request->input('payment_status'));
        }

        $paymentQuery->whereHas('reservation', function($query) use ($request, $startDate, $endDate) {
            if ($request->has('today') && $request->input('today') == '1') {
                $query->whereDate('created_at', Carbon::today()->toDateString());
            } else {
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
            }

            if ($request->filled('search')) {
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
            }

            if ($request->filled('reservation_status')) {
                $status = $request->input('reservation_status');
                $query->where('status', $status);
            }
        });
        $overallTotal = $paymentQuery->sum('total');

        return view('admin.report-billing', compact('reservations', 'startDate', 'endDate', 'overallTotal'));
    }
    






 


    




}
