<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Vehicle Rental Invoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            color: #1a1a1a;
            background-color: #f8f9fa;
            line-height: 1.6;
        }

        .container {
            padding: 40px;
            width: 1000px;
            max-width: 90%;
            margin: 15px auto;
            background-color: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
        }

        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .company-details,
        .client-details {
            width: 45%;
        }

        .inv-title {
            margin-bottom: 35px;
        }

        .inv-title h1 {
            font-size: 24px;
            color: #2563eb;
            margin: 0 0 12px 0;
            font-weight: 600;
        }

        .inv-subtitle {
            font-size: 15px;
            color: #4b5563;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th,
        table td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f8f9fa;
            color: #1f2937;
            font-weight: 600;
            font-size: 14px;
        }

        table td {
            font-size: 14px;
        }

        .car-details {
            margin: 0;
        }

        .car-model {
            font-weight: 600;
            color: #1f2937;
        }

        .car-engine {
            color: #6b7280;
            font-size: 13px;
        }

        .total-section {
            text-align: right;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }

        .total-section h3 {
            margin: 0;
            font-size: 18px;
            color: #2563eb;
            font-weight: 600;
        }

        .footer-note {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            color: #4b5563;
            font-size: 14px;
        }

        h2 {
            font-size: 16px;
            color: #1f2937;
            margin: 0 0 16px 0;
            font-weight: 600;
        }

        .details-text {
            margin: 8px 0;
            font-size: 14px;
            color: #4b5563;
        }

        .details-text strong {
            color: #1f2937;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .container {
                padding: 24px;
            }

            .inv-header {
                flex-direction: column;
            }

            .company-details,
            .client-details {
                width: 100%;
                margin-bottom: 24px;
            }

            table th,
            table td {
                padding: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="inv-title">
            <h1>Invoice #{{ rand() }}__{{ $reservation->id }}</h1>
            <p class="inv-subtitle">Rental Confirmation & Payment Details</p>
        </div>

        <div class="inv-header">
            <div class="company-details">
                <h2>Cavite State University Vehicle Rental Services</h2>
                <p class="details-text">Professional Vehicle Rental Solutions</p>
                {{-- <p class="details-text">License #: CVR-2024-{{ rand() }}</p> --}}
                <p class="details-text">Date Issued: {{ now()->format('F j, Y') }}</p>
            </div>

            <div class="client-details">
                <h2>Client Information</h2>
                <p class="details-text"><strong>Name:</strong> {{ $reservation->user->name }}</p>
                <p class="details-text"><strong>Email:</strong> {{ $reservation->user->email }}</p>
                @if($reservation->user->phone)
                    <p class="details-text"><strong>Contact:</strong> {{ $reservation->user->phone }}</p>
                @endif
                <p class="details-text"><strong>Reservation ID:</strong> RSV-{{ $reservation->id }}</p>
            </div>
        </div>

        <div class="inv-body">
            <table>
                <thead>
                    <tr>
                        <th>Vehicle Details</th>
                        <th>Rental Period</th>
                        <th>Duration</th>
                        <th>Rate (Per Day)</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <p class="car-details">
                                <span class="car-model">{{ $reservation->car->brand }} {{ $reservation->car->model }}</span><br>
                                <span class="car-engine">{{ $reservation->car->engine }}</span>
                            </p>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($reservation->start_date)->format('M j, Y') }} - 
                            {{ \Carbon\Carbon::parse($reservation->end_date)->format('M j, Y') }}
                        </td>
                        <td>{{ $reservation->days }} day(s)</td>
                        <td>₱{{ number_format($reservation->price_per_day, 2) }}</td>
                        <td>₱{{ number_format($reservation->payment->total, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="total-section">
            <h3>Total Amount Due: ₱{{ number_format($reservation->payment->total, 2) }}</h3>
        </div>

        <div class="footer-note">
            <p>Thank you for choosing Cavite State University Vehicle Rental Services. For assistance or inquiries, please contact our customer support team.</p>
        </div>
    </div>
</body>
</html>