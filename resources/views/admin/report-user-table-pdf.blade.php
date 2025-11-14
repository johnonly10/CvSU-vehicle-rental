{{-- resources/views/admin/user-registration-report.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration Report</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            margin: 20px;
            text-align: center;
        }

        /* Header Styles from Old Code */
        .header {
            width: 100%;
            margin-bottom: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .header-table td {
            vertical-align: middle;
            border: none;
            padding: 0;
        }
        .header-table td:first-child {
            width: 80px;
            text-align: right;
            padding-right: 10px;
        }
        .header-table td:nth-child(2) {
            width: auto;
        }
        .header-table td:last-child {
            width: 80px;
        }
        .header-table img {
            height: 60px;
            width: auto;
            vertical-align: middle;
        }
        .center-text {
            text-align: center;
            padding: 0;
            margin: 0;
            line-height: 1.2;
 
        }
        .university-title {
            font-size: 14px;
            margin: 0;
            padding: 0;
        }
        .university-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        .campus-name {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        .location {
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .website {
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .website a {
            color: blue;
            text-decoration: underline;
        }
        .office-name {
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }

        /* Report Specific Styles */
        h2, h3 {
            color: #2c5282;
            margin-bottom: 10px;
        }

        h2 {
            font-size: 24px;
            margin-top: 20px;
        }

        .report-info {
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 12px;
        }

        th {
            background-color: #2c5282;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Recently Registered Users Table */
        .recent-users {
            margin-top: 20px;
        }

        /* Footer Styles from Old Code */
        .footer {
            text-align: center;
            font-size: 10px;
            color: #888;
            margin-top: 50px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        /* Page numbering */
        @page {
            margin: 30px;
        }

        @page :footer {
            content: "Page " counter(page) " of " counter(pages);
            font-size: 10px;
            text-align: center;
            color: #888;
        }

        /* Print Optimization */
        @media print {
            body {
                margin: 20px;
            }
            
            table {
                page-break-inside: avoid;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }

        /* New class for top margin */
        .margin-top {
            margin-top: 120px; /* Adjust the value as needed */
        }
    </style>
</head>
<body>
    <!-- Integrated Header from Old Code -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <img src="{{ public_path('/images/logos/LOGOtext.png') }}" alt="Cavite State University Logo">
                </td>
                <td class="center-text">
                    <div class="university-title">Republic of the Philippines</div>
                    <div class="university-name">CAVITE STATE UNIVERSITY</div>
                    <div class="campus-name">Don Severino delas Alas Campus</div>
                    <div class="location">Indang, Cavite</div>
                    <div class="website"><a href="http://www.cvsu.edu.ph">www.cvsu.edu.ph</a></div>
                </td>
                <td></td>
            </tr>
        </table>
    </div>

    <div class="office-name">
       CVSU VEHICLE RENTAL SERVICES
    </div>

    <!-- Report Specific Header -->
    <h2>User Registration Report</h2>
    <div class="report-info">
        <strong>Period:</strong> {{ $monthName }} {{ $selectedYear }}<br>
        <strong>Downloaded on:</strong> {{ \Carbon\Carbon::now()->setTimezone('Asia/Manila')->format('F j, Y, g:i a') }}
    </div>

    <!-- Monthly Registrations Table -->
    <h3>Monthly Registrations</h3>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Number of Users</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyData as $monthNo => $count)
                <tr>
                    <td>{{ \Carbon\Carbon::create()->month($monthNo)->format('F') }}</td>
                    <td>{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Weekly Registrations Table with Top Margin -->
    <h3 class="margin-top">Weekly Registrations for {{ $monthName }} {{ $selectedYear }}</h3>
    <table>
        <thead>
            <tr>
                <th>Week</th>
                <th>Number of Users</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeklyData as $weekNo => $count)
                <tr>
                    <td>Week {{ $weekNo }}</td>
                    <td>{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Daily Registrations Table -->
    <h3>Daily Registrations for the Latest Week in {{ $monthName }} {{ $selectedYear }}</h3>
    <table>
        <thead>
            <tr>
                <th>Day</th>
                <th>Number of Users</th>
            </tr>
        </thead>
        <tbody>
            @php
                $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            @endphp
            @foreach($dailyData as $dayIndex => $count)
                <tr>
                    <td>{{ $daysOfWeek[$dayIndex] }}</td>
                    <td>{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Recently Registered Users -->
    <div class="recent-users">
        <h3>Recently Registered Users</h3>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No recent users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; {{ date('Y') }} Cavite State University. All rights reserved.<br>
        {{-- Generated on {{ \Carbon\Carbon::now()->setTimezone('Asia/Manila')->format('F d, Y') }} --}}
    </div>
</body>
</html>
