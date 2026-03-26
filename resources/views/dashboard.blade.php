@extends("layout.main")

@section("content")
@php
    $myColors = [
    "#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0", "#9966FF", "#FF9F40", "#FF5733", "#C70039", "#900C3F", "#581845",
    "#1ABC9C", "#2ECC71", "#3498DB", "#9B59B6", "#34495E", "#16A085", "#27AE60", "#2980B9", "#8E44AD", "#2C3E50",
    "#F1C40F", "#E67E22", "#E74C3C", "#95A5A6", "#F39C12", "#D35400", "#C0392B", "#7F8C8D", "#556270", "#4ECDC4",
    "#C7F464", "#FF6B6B", "#C44D58", "#FFCC33", "#FF9900", "#FF6600", "#6699FF", "#33CC33", "#0099CC", "#660066",
    "#FFB3BA", "#FFDFBA", "#FFFFBA", "#BAFFC9", "#BAE1FF", "#D4A5A5", "#FFCCBC", "#FFE082", "#C5E1A5", "#80CBC4",
    "#81D4FA", "#9FA8DA", "#CE93D8", "#F48FB1", "#BC8A5F", "#E6EE9C", "#A5D6A7", "#FFF59D", "#FFAB91", "#B0BEC5",
    "#607D8B", "#8D6E63", "#455A64", "#7E57C2", "#26A69A", "#D4E157", "#FFA726", "#78909C", "#81C784", "#64B5F6",
    "#FF8A65", "#A1887F", "#E57373", "#F06292", "#BA68C8", "#9575CD", "#7986CB", "#4FC3F7", "#4DD0E1", "#4DB6AC",
    "#AED581", "#DCE775", "#FFF176", "#FFD54F", "#FFB74D", "#90A4AE", "#B08968", "#7B2CBF", "#5A189A", "#240046",
    "#0077B6", "#00B4D8", "#90E0EF", "#0096C7", "#023E8A", "#03045E", "#606C38", "#283618", "#DDA15E", "#BC6C25"
];
@endphp
<div class="row">
    <div class="col-md-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-sm-flex align-items-baseline report-summary-header">
                            <h5 class="font-weight-semibold">{{ __('dashboard.report_summary') }}</h5> 
                            <span class="ms-auto">{{ __('dashboard.updated_report') }}</span> 
                            <button class="btn btn-icons border-0 p-2"><i class="icon-refresh"></i></button>
                        </div>
                    </div>
                </div>
                <div class="row report-inner-cards-wrapper">
                    <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                            <span class="report-title">{{ __('dashboard.students') }}</span>
                            <h4>{{$numberOfStudent}}</h4>
                            <span class="report-count">{{$recentStudents}} {{ __('dashboard.registered_last_days') }}</span>
                        </div>
                        <div class="inner-card-icon bg-success">
                            <i class="icon-user"></i>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                            <span class="report-title">{{ __('dashboard.schools') }}</span>
                            <h4>{{$numberOfSchools}}</h4>
                            <span class="report-count">3 {{ __('dashboard.report') }}</span>
                        </div>
                        <div class="inner-card-icon bg-danger">
                            <i class="icon-home"></i>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                            <span class="report-title">{{ __('dashboard.sectors') }}</span>
                            <h4>{{$numberOfSectors}}</h4>
                            <span class="report-count">5 {{ __('dashboard.report') }}</span>
                        </div>
                        <div class="inner-card-icon bg-warning">
                            <i class="icon-note"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body performane-indicator-card">
                <div class="d-sm-flex">
                    <h4 class="card-title flex-shrink-1">{{ __('dashboard.performance_indicator') }}</h4>
                    <p class="m-sm-0 ms-sm-auto flex-shrink-0">
                        <span class="data-time-range ms-0 chart-filter" data-days="7">7d</span>
                        <span class="data-time-range active chart-filter" data-days="14">2w</span>
                        <span class="data-time-range chart-filter" data-days="30">1m</span>
                        <span class="data-time-range chart-filter" data-days="90">3m</span>
                        <span class="data-time-range chart-filter" data-days="180">6m</span>
                    </p>
                </div>
                <div class="d-sm-flex flex-wrap mt-3">
                    <div class="d-flex align-items-center">
                        <span class="dot-indicator bg-primary ms-2"></span>
                        <p class="mb-0 ms-2 text-muted font-weight-semibold">{{ __('dashboard.complaints') }} (2098)</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="dot-indicator bg-info ms-2"></span>
                        <p class="mb-0 ms-2 text-muted font-weight-semibold">{{ __('dashboard.task_done') }} (1123)</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="dot-indicator bg-danger ms-2"></span>
                        <p class="mb-0 ms-2 text-muted font-weight-semibold">{{ __('dashboard.attends') }} (876)</p>
                    </div>
                </div>
                <div class="dotted-chart-height">
                    <canvas id="performance-indicator-chart" class="mt-5"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ __('dashboard.sessions_by_channel') }}</h4>
            <div class="aligner-wrapper py-3">
                <div class="doughnut-chart-height">
                    <canvas id="sessionsDoughnutChart" height="210"></canvas>
                </div>
                <div class="wrapper d-flex flex-column justify-content-center absolute absolute-center">
                    {{-- Total Students jay men l-controller --}}
                    <h2 class="text-center mb-0 font-weight-bold">{{ $numberOfStudent }}</h2>
                    <small class="d-block text-center text-muted font-weight-semibold mb-0">{{ __('dashboard.total_leads') }}</small>
                </div>
            </div>
            <div class="wrapper mt-4 d-flex flex-wrap align-items-center">
    {{-- Legend dynamique m-syncronisée m3a l-array myColors --}}
    @foreach($sectorNames as $index => $name)
    <div class="d-flex me-3 mb-2">
        {{-- Kan-akhdo l-loun men l-array PHP b l-index dyal l-sector --}}
        <span class="square-indicator ms-2" style="background-color: {{ $myColors[$index] }}"></span>
        <p class="mb-0 ms-2 text-muted">{{ $name }}</p>
    </div>
    @endforeach
</div>
        </div>
    </div>
</div>
</div>

@endsection

@section("script")
<script>
let myBarChart; // Bach n-storiw l-chart hna

function initChart(labels, data) {
    const ctx = document.getElementById('performance-indicator-chart');
    if (myBarChart) myBarChart.destroy(); // N-ms7o l-chart l-9dim

    myBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: "{{ __('dashboard.offline_sales') }}",
                data: data,
                backgroundColor: '#ff4d6b',
                borderRadius: 5,
                barPercentage: 0.2,
            }]
        },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        border: {
                            display: true,
                            dash: [2, 2],
                        },
                        stacked: true,
                        grid: {
                            display: true,
                            drawTicks: true,
                        },
                        ticks: {
                            display: true,
                            color: "#6C7383",
                        },
                    },
                    y: {
                        border: {
                            display: true,
                            dash: [2, 2],
                        },
                        stacked: true,
                        grid: {
                            display: true,
                        },
                        ticks: {
                            color: "#6C7383",
                            min: 0,
                            max: 560,
                            autoSkip: true,
                            maxTicksLimit: 6,
                        },
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            },
        });
    }
    $('.chart-filter').on('click', function() {
    $('.chart-filter').removeClass('active');
    $(this).addClass('active');
    
    const days = $(this).data('days');

    // N-3ayto le l-API li saybna
    fetch(`/api/chart-data/${days}`)
        .then(response => response.json())
        .then(res => {
            initChart(res.labels, res.data);
        });
});
    initChart({!! json_encode($labels) !!}, {!! json_encode($numberOfStudentAsArray) !!});
    if ($("#sessionsDoughnutChart").length) {
        const doughnutChartCanvas = document.getElementById('sessionsDoughnutChart').getContext("2d");
        const myColors = {!! json_encode($myColors) !!};
        new Chart(doughnutChartCanvas, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($sectorNames) !!},
                datasets: [{
                    data: {!! json_encode($studentCountsBySector) !!},
                    backgroundColor: myColors,
                    borderColor: "rgba(0,0,0,0)",
                }]
            },
            options: {
                cutout: 70,
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
</script>
@endsection