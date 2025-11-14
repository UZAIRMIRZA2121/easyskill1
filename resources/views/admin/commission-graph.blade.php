@extends('layouts.admin.master')

@section('admin')
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column card flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid mt-2">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <form method="GET" action="{{ route('admin.commission.graph') }}" class="row mb-4">
                    <div class="col-md-3">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3 align-self-end">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </form>
                
                @if (Auth::user()->role == 3)
                    <!-- Summary Cards -->
                    <div class="row mb-5">
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Received Amount</h5>
                                    <h3 class="text-success">PKR {{ number_format($totalPaid, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Commission Amount</h5>
                                    <h3 class="text-primary">PKR {{ number_format($totalCommission, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Profit Amount</h5>
                                    <h3 class="text-dark">PKR {{ number_format($profit, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Commission Chart Section -->
                    <div class="row mb-5">
                        <div class="card card-bordered">
                            <div class="card-body">
                                <div class="mb-4">
                                    <h2 class="text-dark">Paid / Commission Structure</h2>
                                </div>
                                <div id="commission_chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->

    @if (Auth::user()->role == 3)
        <!-- Load ApexCharts -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var options = {
                    series: [
                        {
                            name: 'Paid Amount',
                            data: @json($paidAmounts)
                        },
                        {
                            name: 'Commission Amount',
                            data: @json($earningAmounts)
                        }
                    ],
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: {
                            show: true
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        type: 'datetime',
                        categories: @json($dates),
                        labels: {
                            format: 'dd/MM/yyyy'
                        }
                    },
                    tooltip: {
                        x: {
                            format: 'dd/MM/yy HH:mm'
                        }
                    },
                    colors: ['#28a745', '#007bff']
                };

                var chart = new ApexCharts(document.querySelector("#commission_chart"), options);
                chart.render();
            });
        </script>
    @endif
@endsection
