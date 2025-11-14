{{-- resources/views/admin/report-user-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>User Registration Report</title>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 30px; /* Reduced margin to accommodate larger images */
        }

        /* Header section */
        .header {
            border-bottom: 2px solid #2c5282;
            padding-bottom: 20px;
            margin-bottom: 30px;
            text-align: center; /* Centered header for better aesthetics */
        }

        .header h2 {
            color: #2c5282;
            font-size: 32px; /* Increased font size for better visibility */
            font-weight: 600;
            margin-bottom: 10px;
        }

        .report-info {
            color: #4a5568;
            font-size: 18px; /* Increased font size for readability */
            margin-bottom: 20px;
        }

        /* Chart sections */
        .chart-container {
            margin-bottom: 40px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .chart-container h3 {
            color: #2d3748;
            font-size: 24px; /* Increased font size for section titles */
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .chart {
            text-align: center;
        }

        .chart img {
            width: 1200px; /* Increased width to make charts larger */
            height: 350px;
            margin: 10px 0;
        }

        /* Table styles */
        .recent-users {
            margin-top: 40px;
        }

        .recent-users h3 {
            color: #2d3748;
            font-size: 24px; /* Increased font size for section titles */
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #2c5282;
            color: white;
            font-weight: 600;
            padding: 16px 20px; /* Increased padding for better readability */
            text-align: left;
            font-size: 16px; /* Increased font size */
        }

        td {
            padding: 16px 20px; /* Increased padding */
            border-bottom: 1px solid #e2e8f0;
            font-size: 16px; /* Increased font size */
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #718096;
            font-size: 14px; /* Increased font size */
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
        }

        /* Page numbering */
        @page {
            margin: 30px; /* Adjusted margin to fit larger content */
        }

        @page :footer {
            content: "Page " counter(page) " of " counter(pages);
            font-size: 14px;
            text-align: center;
            color: #718096;
        }

        /* Print optimization */
        @media print {
            body {
                margin: 20px;
            }
            
            .chart-container {
                break-inside: avoid;
            }
            
            table {
                break-inside: auto;
            }
            
            tr {
                break-inside: avoid;
                break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        {{-- Optional: Add your company logo here --}}
        {{-- <img src="{{ asset('path/to/your/logo.png') }}" alt="Company Logo"> --}}
        <h2>User Registration Report</h2>
        <div class="report-info">
            <strong>Period:</strong> {{ $monthName }} {{ $selectedYear }}
        </div>
    </div>

    <div class="chart-container">
        <h3>Monthly Registrations</h3>
        <div class="chart">
            <img src="{{ $monthlyChartImage }}" alt="Monthly Registration Chart">
        </div>
    </div>

    <div class="chart-container">
        <h3>Weekly Registrations</h3>
        <div class="chart">
            <img src="{{ $weeklyChartImage }}" alt="Weekly Registration Chart">
        </div>
    </div>

    <div class="chart-container">
        <h3>Daily Registrations</h3>
        <div class="chart">
            <img src="{{ $dailyChartImage }}" alt="Daily Registration Chart">
        </div>
    </div>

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
                @foreach ($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Generated on {{ date('F d, Y') }}
    </div>
</body>
</html>
