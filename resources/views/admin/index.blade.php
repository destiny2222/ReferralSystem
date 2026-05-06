@extends('layouts.master')
@section('content')
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col-12">
                <h4 class="mb-0 fw-semibold text-dark">Dashboard Overview</h4>
            </div>
        </div>

        <!--  Stats Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 zoom-in bg-primary-subtle shadow-none h-100">
                    <div class="card-body">
                        <div class="text-center">
                            <img src="/assets/images/svgs/icon-user-male.svg" width="50" height="50" class="mb-3"
                                alt="Total Users">
                            <p class="fw-semibold fs-3 text-primary mb-1">Total Users</p>
                            <h5 class="fw-semibold text-primary mb-0">{{ number_format($total_users) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 zoom-in bg-danger-subtle shadow-none h-100">
                    <div class="card-body">
                        <div class="text-center">
                            <i class="ti ti-users text-danger mb-3" style="font-size: 50px;"></i>
                            <p class="fw-semibold fs-3 text-danger mb-1">Total Referrals</p>
                            <h5 class="fw-semibold text-danger mb-0">{{ number_format($total_referrals) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--  Chart Analysis row -->
        <div class="row mt-4">
            <div class="col-lg-8 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                            <div class="mb-3 mb-sm-0">
                                <h5 class="card-title fw-semibold">Platform Metrics Overview</h5>
                                <p class="card-subtitle mb-0">Comparison of current platform statistics</p>
                            </div>
                        </div>
                        <div id="overview-chart"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Include ApexCharts for the charts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: { show: false }
                },
                series: [{
                    name: 'Total Users',
                    data: [{{ $total_users }}]
                }, {
                    name: 'Total Referrals',
                    data: [{{ $total_referrals }}]
                }],
                xaxis: {
                    categories: ['Metrics']
                },
                colors: ['#3b82f6', '#ef4444'],
                dataLabels: { enabled: false },
                legend: { position: 'top' }
            };

            var chart = new ApexCharts(document.querySelector("#overview-chart"), options);
            chart.render();
        });
    </script>
@endsection
