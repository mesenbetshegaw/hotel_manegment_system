<?= view('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="stat-value"><?= $total_rooms ?></div>
            <div class="stat-label">Total Rooms</div>
            <div class="stat-icon">
                <i class="fas fa-bed"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-value"><?= $available_rooms ?></div>
            <div class="stat-label">Available Rooms</div>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="stat-value"><?= $occupied_rooms ?></div>
            <div class="stat-label">Occupied Rooms</div>
            <div class="stat-icon">
                <i class="fas fa-door-closed"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="stat-value">₱<?= number_format($today_revenue, 2) ?></div>
            <div class="stat-label">Today's Revenue</div>
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i> Room Occupancy
            </div>
            <div class="card-body">
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i> Monthly Revenue
            </div>
            <div class="card-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Today's Check-ins -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <i class="fas fa-sign-in-alt me-2"></i> Today's Check-ins
                <span class="badge bg-light text-dark float-end"><?= count($today_checkins) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if(!empty($today_checkins)): ?>
                        <?php foreach($today_checkins as $checkin): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= $checkin['first_name'] . ' ' . $checkin['last_name'] ?></h6>
                                        <small class="text-muted">
                                            <i class="fas fa-door-open me-1"></i> Room <?= $checkin['room_number'] ?> |
                                            <i class="fas fa-phone me-1"></i> <?= $checkin['phone'] ?? 'N/A' ?>
                                        </small>
                                    </div>
                                    <a href="<?= base_url('bookings/view/' . $checkin['id']) ?>" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-calendar-check fa-2x mb-2"></i>
                            <p class="mb-0">No check-ins scheduled for today</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="<?= base_url('bookings?check_in_date=' . date('Y-m-d')) ?>" class="text-decoration-none">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Today's Check-outs -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-sign-out-alt me-2"></i> Today's Check-outs
                <span class="badge bg-light text-dark float-end"><?= count($today_checkouts) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if(!empty($today_checkouts)): ?>
                        <?php foreach($today_checkouts as $checkout): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= $checkout['first_name'] . ' ' . $checkout['last_name'] ?></h6>
                                        <small class="text-muted">
                                            <i class="fas fa-door-open me-1"></i> Room <?= $checkout['room_number'] ?> |
                                            <i class="fas fa-phone me-1"></i> <?= $checkout['phone'] ?? 'N/A' ?>
                                        </small>
                                    </div>
                                    <a href="<?= base_url('payments/create/' . $checkout['id']) ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-money-bill"></i> Process
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-calendar-check fa-2x mb-2"></i>
                            <p class="mb-0">No check-outs scheduled for today</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="<?= base_url('bookings?check_out_date=' . date('Y-m-d')) ?>" class="text-decoration-none">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-history me-2"></i> Recent Bookings
        <a href="<?= base_url('bookings/create') ?>" class="btn btn-sm btn-primary float-end">
            <i class="fas fa-plus"></i> New Booking
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Booking #</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($recent_bookings)): ?>
                        <?php foreach($recent_bookings as $booking): ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('bookings/view/' . $booking['id']) ?>" class="text-decoration-none">
                                        <?= $booking['booking_number'] ?>
                                    </a>
                                </td>
                                <td><?= $booking['first_name'] . ' ' . $booking['last_name'] ?></td>
                                <td><?= $booking['room_number'] ?></td>
                                <td><?= date('M d, Y', strtotime($booking['check_in_date'])) ?></td>
                                <td><?= date('M d, Y', strtotime($booking['check_out_date'])) ?></td>
                                <td>₱<?= number_format($booking['total_price'], 2) ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch($booking['booking_status']) {
                                        case 'confirmed':
                                            $statusClass = 'success';
                                            break;
                                        case 'pending':
                                            $statusClass = 'warning';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'danger';
                                            break;
                                        case 'completed':
                                            $statusClass = 'info';
                                            break;
                                    }
                                    ?>
                                    <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($booking['booking_status']) ?></span>
                                </td>
                                <td>
                                    <?php
                                    $paymentClass = '';
                                    switch($booking['payment_status']) {
                                        case 'paid':
                                            $paymentClass = 'success';
                                            break;
                                        case 'partial':
                                            $paymentClass = 'warning';
                                            break;
                                        case 'pending':
                                            $paymentClass = 'secondary';
                                            break;
                                        case 'refunded':
                                            $paymentClass = 'danger';
                                            break;
                                    }
                                    ?>
                                    <span class="badge bg-<?= $paymentClass ?>"><?= ucfirst($booking['payment_status']) ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('bookings/view/' . $booking['id']) ?>" class="btn btn-outline-info" data-bs-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('bookings/edit/' . $booking['id']) ?>" class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('bookings/invoice/' . $booking['id']) ?>" class="btn btn-outline-success" data-bs-toggle="tooltip" title="Invoice">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x mb-2 text-muted"></i>
                                <p class="mb-0">No recent bookings found</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="<?= base_url('bookings') ?>" class="text-decoration-none">
            View All Bookings <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<script>
$(document).ready(function() {
    // Occupancy Chart
    var ctx1 = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Available (<?= $room_occupancy["available"] ?>)', 
                     'Occupied (<?= $room_occupancy["occupied"] ?>)', 
                     'Maintenance (<?= $room_occupancy["maintenance"] ?>)'],
            datasets: [{
                data: [<?= $room_occupancy["available"] ?>, 
                       <?= $room_occupancy["occupied"] ?>, 
                       <?= $room_occupancy["maintenance"] ?>],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            cutout: '70%'
        }
    });

    // Revenue Chart
    var ctx2 = document.getElementById('revenueChart').getContext('2d');
    var monthlyData = <?= json_encode($monthly_revenue) ?>;
    
    var months = [];
    var revenues = [];
    
    for(var i = 1; i <= 12; i++) {
        months.push(moment().month(i-1).format('MMM'));
        
        var found = monthlyData.find(function(item) {
            return parseInt(item.month) === i;
        });
        
        revenues.push(found ? parseFloat(found.total) : 0);
    }
    
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenue',
                data: revenues,
                borderColor: '#4facfe',
                backgroundColor: 'rgba(79, 172, 254, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>

<?= view('layout/footer') ?>