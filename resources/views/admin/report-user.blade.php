@extends('layouts.myapp') 
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Main Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="card-title mb-0 text-primary">
                            <i class="fas fa-chart-line me-2"></i>User Registration Analytics {{ $selectedYear }}
                        </h4>
                        
                        <!-- Filter Form -->
                        <div class="d-flex gap-3 flex-wrap">
                            <form action="{{ route('report-user') }}" method="GET" class="d-flex align-items-center gap-2">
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

                                    <button type="submit" class="btn btn-primary px-4" style="color: black;">
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>                                    
                                </div>
                            </form>

                            <!-- Export Buttons -->
                            <div class="btn-group">
                                <form id="pdfForm" action="{{ route('report-user.pdf') }}" method="POST" class="me-2">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                    <input type="hidden" name="year" value="{{ $selectedYear }}">
                                    <input type="hidden" name="monthlyChartImage">
                                    <input type="hidden" name="weeklyChartImage">   
                                    <input type="hidden" name="dailyChartImage">
                                    <button id="pdfDownloadButton" type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-file-pdf me-1"></i> Export Charts
                                    </button>
                                </form>

                                <form id="tablePdfForm" action="{{ route('report-user.table-pdf') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                    <input type="hidden" name="year" value="{{ $selectedYear }}">
                                    <button type="submit" class="btn btn-outline-success">
                                        <i class="fas fa-table me-1"></i> Export Table
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="card-body">
                    <!-- Monthly Chart -->
                    <div class="chart-container mb-4">
                        <div id="user-registration-chart-monthly" class="chart-height"></div>
                    </div>

                    <!-- Weekly Chart -->
                    <div class="chart-container mb-4">
                        <h5 class="text-secondary mb-3">
                            <i class="fas fa-calendar-week me-2"></i>
                            Weekly Registrations - {{ $availableMonths->firstWhere('id', $selectedMonth)->name }} {{ $selectedYear }}
                        </h5>
                        <div id="user-registration-chart-weekly" class="chart-height"></div>
                    </div>

                    <!-- Daily Chart -->
                    <div class="chart-container mb-4">
                        <h5 class="text-secondary mb-3">
                            <i class="fas fa-calendar-day me-2"></i>
                            Daily Registrations - {{ $availableMonths->firstWhere('id', $selectedMonth)->name }} {{ $selectedYear }}
                            @if($selectedWeek)
                                <span class="badge bg-primary">Week {{$selectedWeek}}</span>
                            @endif
                        </h5>
                        <div id="user-registration-chart-daily" class="chart-height"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Users Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Recently Registered Users
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach ($recentUsers as $user)
                            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-user-circle me-2 text-primary"></i>
                                    <span class="fw-medium">{{ $user->name }}</span>
                                </div>
                                <span class="text-muted small">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $user->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    

<style>
    .chart-height {
        min-height: 300px;
    }
    .chart-container {
        background: #ffffff;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 0 10px rgba(0,0,0,0.02);
    }
    .input-group .form-select {
        min-width: 120px;
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .list-group-item {
        transition: all 0.2s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('scripts')
<script>
    // Add Font Awesome if not already included in your layout
    if (!document.querySelector('link[href*="font-awesome"]')) {
        const fontAwesome = document.createElement('link');
        fontAwesome.rel = 'stylesheet';
        fontAwesome.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css';
        document.head.appendChild(fontAwesome);
    }
</script>
@endpush

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseFontSize = '14px';

    var monthlyChart = new ApexCharts(document.querySelector("#user-registration-chart-monthly"), {
        series: [{
            name: 'Users Registered',
            data: [{{ $userRegistrationsByMonth }}]
        }],
        chart: {
            type: 'bar',
            height: 350,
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
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Months of the Year',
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
                text: 'Number of Users',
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
                    return val + " Users";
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
            text: 'Monthly User Registrations',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        }
    });

    monthlyChart.render();

    var weeklyChart = new ApexCharts(document.querySelector("#user-registration-chart-weekly"), {
        series: [{
            name: 'Users Registered',
            data: [{{ $weeklyChartData }}]
        }],
        chart: {
            type: 'bar',
            height: 350,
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
            categories: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
            labels: {
                style: {
                    fontSize: baseFontSize,
                    fontWeight: 600,
                }
            },
            title: {
                text: 'Weeks of the Month',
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
                text: 'Number of Users',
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
                    return val + " Users";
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
            text: 'Weekly User Registrations',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        }
    });

    weeklyChart.render();

    var dailyChart = new ApexCharts(document.querySelector("#user-registration-chart-daily"), {
        series: [{
            name: 'Users Registered',
            data: [{{ $dailyChartData }}]
        }],
        chart: {
            type: 'bar',
            height: 350,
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
            categories: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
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
                text: 'Number of Users',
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
                    return val + " Users";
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
            text: 'Daily User Registrations',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 700,
                color: '#2c5282'
            }
        }
    });

    dailyChart.render();

    document.querySelector('#pdfDownloadButton').addEventListener('click', function(e) {
        e.preventDefault();

        Promise.all([
            monthlyChart.dataURI(),
            weeklyChart.dataURI(),
            dailyChart.dataURI(),
        ]).then(function(chartImages) {
            document.querySelector('input[name="monthlyChartImage"]').value = chartImages[0].imgURI;
            document.querySelector('input[name="weeklyChartImage"]').value = chartImages[1].imgURI;
            document.querySelector('input[name="dailyChartImage"]').value = chartImages[2].imgURI;

            document.querySelector('#pdfForm').submit();
        });
    });
});
</script>
@endpush
