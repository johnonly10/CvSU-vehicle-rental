@extends('layouts.myapp') 
@section('content')

<div class="main-content-inner">
    <div class="main-content-wrap">
        <!-- Main Report Card -->
        <div class="card shadow-lg rounded-lg overflow-hidden">
            <div class="card-header bg-white p-4 border-bottom">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h4 class="m-0 text-primary fw-bold">Payment Status Report for {{ $selectedYear }}</h4>
                    
                    <div class="d-flex gap-3 flex-wrap">
                        <form action="{{ route('report-payment') }}" method="GET" class="d-flex align-items-center gap-2">
                            <div class="input-group">
                                <select name="month" class="form-select border-primary">
                                    @foreach($availableMonths as $month)
                                        <option value="{{ $month->id }}" {{ $month->id == $selectedMonth ? 'selected' : '' }}>
                                            {{ $month->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="week" class="form-select border-primary">
                                    @foreach($availableWeeks as $week)
                                        <option value="{{ $week->id }}" {{ $week->id == $selectedWeek ? 'selected' : '' }}>
                                            {{ $week->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="year" class="form-select border-primary">
                                    @foreach($yearRange as $year)
                                        <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn btn-primary px-4" style="color:black">
                                    <i class="fas fa-search me-1" ></i> Filter
                                </button>
                            </div>
                        </form>

                        <form id="pdfForm" action="{{ route('report-payment.pdf') }}" method="POST">
                            @csrf
                            <input type="hidden" name="month" value="{{ $selectedMonth }}">
                            <input type="hidden" name="year" value="{{ $selectedYear }}">
                            <input type="hidden" name="monthlyChartImage">
                            <input type="hidden" name="weeklyChartImage">   
                            <input type="hidden" name="dailyChartImage">
                            <button id="pdfDownloadButton" type="button" class="btn btn-danger" style="color:red"> 
                                <i class="fas fa-file-pdf me-1"></i> Export PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="card-body p-4">
                <!-- Monthly Chart -->
                <div class="mb-5">
                    <div id="payment-status-chart-monthly"></div>
                </div>

                <!-- Weekly Chart -->
                <div class="mb-5">
                    <h5 class="text-primary mb-3">Weekly Payment Status for {{ $availableMonths->firstWhere('id', $selectedMonth)->name }} {{ $selectedYear }}</h5>
                    <div id="payment-status-chart-weekly"></div>
                </div>

                <!-- Daily Chart -->
                <div class="mb-5">
                    <h5 class="text-primary mb-3">Daily Payment Status for {{ $availableMonths->firstWhere('id', $selectedMonth)->name }} {{ $selectedYear }} Week #{{$selectedWeek}}</h5>
                    <div id="payment-status-chart-daily"></div>
                </div>

                <!-- Recently Processed Payments -->
                {{-- <div class="mt-4">
                    <h5 class="text-primary mb-3">Recently Processed Payments</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Vehicle Details</th>
                                    <th>Reservation ID</th>
                                    <th>Payment Status</th>
                                    <th>Total Amount</th>
                                    <th>Processed Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPayments as $payment)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($payment->user->avatar)
                                                    <img src="{{ $payment->user->avatar }}" class="rounded-circle me-2" width="32" height="32">
                                                
                                                @endif
                                                {{ $payment->user->name }}
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-bold">{{ $payment->car->brand }} {{ $payment->car->model }}</span><br>
                                                <small class="text-muted">{{ $payment->car->license_number }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $payment->reservation_id }}</td>
                                        <td>
                                            <span class="badge rounded-pill bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                        <td class="fw-bold">${{ number_format($payment->total, 2) }}</td>
                                        <td>{{ $payment->created_at->format('M d, Y h:ia') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseFontSize = '14px';

    function prepareSeries(data) {
        const series = [];
        for (const [status, counts] of Object.entries(data)) {
            series.push({
                name: status,
                data: Array.isArray(counts) ? counts : [counts]
            });
        }
        return series;
    }

    const colorPalette = {
        'Paid': '#2E7D6F',      
        'Pending': '#4B6DC8',  
        'Canceled': '#D64B4B'  
    };

    function mapColors(statuses) {
        return statuses.map(status => colorPalette[status] || '#7DCEA0');
    }

    const allStatuses = @json(array_keys($monthlyChartData['data']));
    const chartColors = mapColors(allStatuses);

    var monthlyChart = new ApexCharts(document.querySelector("#payment-status-chart-monthly"), {
        series: prepareSeries(@json($monthlyChartData['data'])),
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
            toolbar: {
                show: true
            },
            foreColor: '#333',
            fontFamily: 'Helvetica, Arial, sans-serif',
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        xaxis: {
            categories: @json($monthlyChartData['labels']),
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Months',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Number of Payments',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                },
                rotate: -90
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Payments";
                },
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            style: {
                fontSize: baseFontSize,
                fontFamily: 'Helvetica, Arial, sans-serif',
            }
        },
        dataLabels: {
            style: {
                fontSize: baseFontSize,
            }
        },
        title: {
            text: 'Monthly Payment Status Distribution',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: baseFontSize,
            labels: {
                colors: ['#333'],
            },
        },
        colors: chartColors,
    });

    monthlyChart.render();

    var weeklyChart = new ApexCharts(document.querySelector("#payment-status-chart-weekly"), {
        series: prepareSeries(@json($weeklyChartData['data'])),
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
            toolbar: {
                show: true
            },
            foreColor: '#333',
            fontFamily: 'Helvetica, Arial, sans-serif',
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        xaxis: {
            categories: @json($weeklyChartData['labels']),
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Weeks',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Number of Payments',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                },
                rotate: -90
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Payments";
                },
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            style: {
                fontSize: baseFontSize,
                fontFamily: 'Helvetica, Arial, sans-serif',
            }
        },
        dataLabels: {
            style: {
                fontSize: baseFontSize,
            }
        },
        title: {
            text: 'Weekly Payment Status Distribution',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: baseFontSize,
            labels: {
                colors: ['#333'],
            },
        },
        colors: chartColors,
    });

    weeklyChart.render();

    var dailyChart = new ApexCharts(document.querySelector("#payment-status-chart-daily"), {
        series: prepareSeries(@json($dailyChartData['data'])),
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
            toolbar: {
                show: true
            },
            foreColor: '#333',
            fontFamily: 'Helvetica, Arial, sans-serif',
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        xaxis: {
            categories: @json($dailyChartData['labels']),
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Days of the Week',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Number of Payments',
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                },
                rotate: -90
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Payments";
                },
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            style: {
                fontSize: baseFontSize,
                fontFamily: 'Helvetica, Arial, sans-serif',
            }
        },
        dataLabels: {
            style: {
                fontSize: baseFontSize,
            }
        },
        title: {
            text: 'Daily Payment Status Distribution',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: baseFontSize,
            labels: {
                colors: ['#333'],
            },
        },
        colors: chartColors,
    });

    dailyChart.render();

    document.querySelector('#pdfDownloadButton').addEventListener('click', function(e) {
        e.preventDefault();

        Promise.all([
            monthlyChart.dataURI(),
            weeklyChart.dataURI(),
            dailyChart.dataURI(),
        ]).then(function(chartImages) {
            if (!chartImages[0].imgURI || !chartImages[1].imgURI || !chartImages[2].imgURI) {
                alert("Failed to capture all chart images. Please try again.");
                return;
            }

            document.querySelector('input[name="monthlyChartImage"]').value = chartImages[0].imgURI;
            document.querySelector('input[name="weeklyChartImage"]').value = chartImages[1].imgURI;
            document.querySelector('input[name="dailyChartImage"]').value = chartImages[2].imgURI;

            document.querySelector('#pdfForm').submit();
        }).catch(function(error) {
            console.error("Error capturing chart images:", error);
            alert("An error occurred while capturing chart images. Please try again.");
        });
    });
});
</script>
@endpush



