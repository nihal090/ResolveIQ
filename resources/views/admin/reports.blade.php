
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #172554;
            color: white;
            padding: 25px 30px;
        }

        .report-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .report-card h2 {
            font-weight: bold;
            margin-top: 12px;
        }

        .report-card p {
            color: #64748b;
            margin-bottom: 0;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }
    </style>
</head>

<body>

<!-- Header -->
<div class="header">
    <h2>ResolveIQ - Reports</h2>
    <p class="mb-0">Support Ticket Analytics and Reports</p>
</div>

<div class="container-fluid p-4">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Reports Dashboard</h3>
            <p class="text-muted">Complete overview of your support system.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
            Back to Dashboard
        </a>
    </div>

    <!-- Ticket Statistics -->
    <h5 class="mb-3">Ticket Overview</h5>

    <div class="row g-4">

        <div class="col-md-6 col-xl-3">
            <div class="report-card">
                <span class="badge bg-primary">All Tickets</span>
                <h2>{{ $totalTickets }}</h2>
                <p>Total Tickets</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="report-card">
                <span class="badge bg-warning text-dark">Open</span>
                <h2>{{ $openTickets }}</h2>
                <p>Open Tickets</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="report-card">
                <span class="badge bg-info text-dark">In Progress</span>
                <h2>{{ $inProgressTickets }}</h2>
                <p>In Progress Tickets</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="report-card">
                <span class="badge bg-success">Resolved</span>
                <h2>{{ $resolvedTickets }}</h2>
                <p>Resolved Tickets</p>
            </div>
        </div>

    </div>

    <!-- Priority Reports -->
    <div class="section-card">

        <h5 class="mb-4">Priority Wise Reports</h5>

        <div class="row g-4">

            <div class="col-md-4">
                <h6>High Priority</h6>
                <h3 class="text-danger">{{ $highPriority }}</h3>
            </div>

            <div class="col-md-4">
                <h6>Medium Priority</h6>
                <h3 class="text-warning">{{ $mediumPriority }}</h3>
            </div>

            <div class="col-md-4">
                <h6>Low Priority</h6>
                <h3 class="text-success">{{ $lowPriority }}</h3>
            </div>

        </div>

    </div>

    <!-- Charts Section -->
    <div class="row g-4 mt-2">

        <div class="col-md-6">
            <div class="section-card">
                <h5 class="mb-4">Ticket Status Analysis</h5>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="section-card">
                <h5 class="mb-4">Ticket Priority Analysis</h5>
                <div class="chart-container">
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- Agent Performance Reports -->
    <div class="section-card">

        <h5 class="mb-4">Agent Performance Reports</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Agent Name</th>
                        <th>Email</th>
                        <th>Assigned Tickets</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($agentReports as $agent)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $agent->name }}</td>
                            <td>{{ $agent->email }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $agent->assigned_tickets_count }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No agents found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Chart Scripts -->
<script>

    // Ticket Status Doughnut Chart
    new Chart(document.getElementById('statusChart'), {

        type: 'doughnut',

        data: {
            labels: ['Open', 'In Progress', 'Resolved'],

            datasets: [{
                data: [
                    {{ $openTickets }},
                    {{ $inProgressTickets }},
                    {{ $resolvedTickets }}
                ],

                backgroundColor: [
                    '#ffc107',
                    '#0dcaf0',
                    '#198754'
                ],

                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }

    });


    // Ticket Priority Bar Chart
    new Chart(document.getElementById('priorityChart'), {

        type: 'bar',

        data: {
            labels: ['High', 'Medium', 'Low'],

            datasets: [{
                label: 'Number of Tickets',

                data: [
                    {{ $highPriority }},
                    {{ $mediumPriority }},
                    {{ $lowPriority }}
                ],

                backgroundColor: [
                    '#dc3545',
                    '#ffc107',
                    '#198754'
                ],

                borderRadius: 6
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
                        precision: 0
                    }
                }
            }
        }

    });

</script>

</body>
</html>
