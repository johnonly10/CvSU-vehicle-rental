{{-- resources/views/admin/report-billing-pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cavite State University Billing Statements</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif; /* Updated to use DejaVu Sans */
            margin: 20px;
            text-align: center;
        }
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 12px;
        }
        th {
            background-color: #f4f4f4;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #888;
        }
        .total-row td {
            font-weight: bold;
        }
    </style>
</head>
<body>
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

    <h3>Billing Statements</h3>
    <p style="font-size: 14px;">
        Downloaded on: {{ \Carbon\Carbon::now()->setTimezone('Asia/Manila')->format('F j, Y, g:i a') }}<br>
        Date Range:
        @if ($startDate && $endDate)
            {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}
        @else
            N/A
        @endif
    </p>

    
    <table>
        <thead>
            <tr>
                {{-- <th>No.</th> --}}
                <th>Name</th>
                <th>Email</th>
                <th>Car</th>
                <th>Total</th>
                <th>Payment Status</th>
                <th>Reservation Date</th>
                <th>Reservation Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $index => $reservation)
            <tr>
                {{-- <td>{{ $index + 1 }}</td> --}}
                <td>{{ $reservation->user->name }}</td>
                <td>{{ $reservation->user->email }}</td>
                <td>{{ $reservation->car->brand }} {{ $reservation->car->model }}</td>
                <td>
                    @if ($reservation->payment)
                        &#8369;{{ number_format($reservation->payment->total, 2) }}
                    @else
                        N/A
                    @endif
                </td>
                
                <td>
                    @if ($reservation->payment)
                        {{ ucfirst($reservation->payment->status) }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $reservation->created_at->format('F d, Y') }}</td>
                <td>{{ $reservation->status ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No reservations found.</td>
            </tr>
            @endforelse
        </tbody>
        @if($overallTotal !== null)
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">Overall Total:</td>
                <td>&#8369;{{ number_format($overallTotal, 2) }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Cavite State University. All rights reserved.
    </div>
</body>
</html>
