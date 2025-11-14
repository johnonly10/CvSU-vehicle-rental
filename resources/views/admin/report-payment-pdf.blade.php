{{-- resources/views/admin/report-payment-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Payment Status Report</title>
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
            margin: 30px;
        }

        /* Header section */
        .header {
            border-bottom: 2px solid #2c5282;
            padding-bottom: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header h2 {
            color: #2c5282;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .report-info {
            color: #4a5568;
            font-size: 18px;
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
            font-size: 24px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .chart {
            text-align: center;
        }

        .chart img {
            width: 1200px;
            height: 350px;
            margin: 10px 0;
        }

        /* Table styles */
        .recent-payments {
            margin-top: 40px;
        }

        .recent-payments h3 {
            color: #2d3748;
            font-size: 24px;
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
            padding: 16px 20px;
            text-align: left;
            font-size: 16px;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 16px;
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
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
        }

        /* Page numbering */
        @page {
            margin: 30px;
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
        <h2>Payment Status Report</h2>
        <div class="report-info">
            <strong>Period:</strong> {{ $monthName }} {{ $selectedYear }}
        </div>
    </div>

    <div class="chart-container">
        <h3>Monthly Payment Status Distribution</h3>
        <div class="chart">
            <img src="{{ $monthlyChartImage }}" alt="Monthly Payment Status Chart">
        </div>
    </div>

    <div class="chart-container">
        <h3>Weekly Payment Status Distribution</h3>
        <div class="chart">
            <img src="{{ $weeklyChartImage }}" alt="Weekly Payment Status Chart">
        </div>
    </div>

    <div class="chart-container">
        <h3>Daily Payment Status Distribution</h3>
        <div class="chart">
            <img src="{{ $dailyChartImage }}" alt="Daily Payment Status Chart">
        </div>
    </div>

    {{-- <div class="recent-payments">
        <h3>Recently Processed Payments</h3>
        <table>
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Reservation ID</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Processed On</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentPayments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>{{ $payment->reservation_id }}</td>
                        <td>{{ $payment->status }}</td>
                        <td>${{ number_format($payment->total, 2) }}</td>
                        <td>{{ $payment->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div> --}}

    <div class="footer">
        Generated on {{ date('F d, Y') }}
    </div>
</body>
</html>
