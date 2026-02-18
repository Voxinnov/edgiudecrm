<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo e($lead_count); ?></h3>

                            <p>My Leads</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="<?php echo e(route('user.myleads')); ?>" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo e($lead_created); ?></h3>

                            <p>Created Leads</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="<?php echo e(route('user.listleads')); ?>" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo e($today_leads); ?></h3>

                            <p>Leads Scheduled Today</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-gradient-indigo">
                        <div class="inner">
                            <h3><?php echo e($due_leads_count); ?></h3>
                            <p>Due Leads</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
           
            <!-- ./col -->
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box bg-gradient-maroon">
                    <div class="inner">
                        <h3><?php echo e($customers); ?></h3>

                        <p>My Customers</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="<?php echo e(route('usercreatedcustomer.index')); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>

            </div>
            </div>
            <!-- ./col -->
        </div>
        <div class="row card-body mt-3">
            <div class="col-lg-10 text-center"><b>Enquiry(Lead) Comparison Graph</b></div>
            <div class="col-lg-10">
                <div class="chart-container"><canvas id="leadsChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas></div>
            </div>
        </div>
        <!-- <div class="row card-body mt-3">
            <div class="col-lg-10 text-center"><b>Graph</b></div>
            <div class="col-lg-10">
                <canvas id="donutChart"
                    style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div> -->
</div>
</section>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    fetch('/leads/comparison-data')
        .then(response => response.json())
        .then(data => {
            var ctx = document.getElementById('leadsChart').getContext('2d');

            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: data.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
//     //-------------
//     //- DONUT CHART -
//     //-------------
//     // Get context with jQuery - using jQuery's .get() method.
//     var donutChartCanvas = $('#donutChart').get(0).getContext('2d')
//     var donutData = {
//         labels: [
//             'Chrome',
//             'IE',
//             'FireFox',
//             'Safari',
//             'Opera',
//             'Navigator',
//         ],
//         datasets: [{
//             data: [700, 500, 400, 600, 300, 100],
//             backgroundColor: ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'],
//         }]
//     }
//     var donutOptions = {
//         maintainAspectRatio: false,
//         responsive: true,
//     }
//     //Create pie or douhnut chart
//     // You can switch between pie and douhnut using the method below.
//     new Chart(donutChartCanvas, {
//         type: 'doughnut',
//         data: donutData,
//         options: donutOptions
//     })
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/userdashboard.blade.php ENDPATH**/ ?>