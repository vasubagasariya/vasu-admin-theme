@extends('vasu-theme::layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid pl-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark">Admin Dashboard</h4>
        <span class="badge badge-light px-3 py-2">Today: 20 Feb 2026</span>
    </div>

    {{-- STAT CARDS --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="elite-stat-card mb-3">
                <div class="label">Total Users</div>
                <div class="value">150</div>
                <small class="text-muted">Active: 120</small>
            </div>
        </div>

        <div class="col-md-3">
            <a href="#" class="text-decoration-none">
                <div class="elite-stat-card mb-3" style="cursor: pointer;">
                    <div class="label">Total Leads</div>
                    <div class="value text-primary">320</div>
                    <small class="text-primary"><i class="fas fa-arrow-right"></i> View All</small>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="#" class="text-decoration-none">
                <div class="elite-stat-card mb-3" style="cursor: pointer;">
                    <div class="label">Total Quotations</div>
                    <div class="value text-info">180</div>
                    <small class="text-primary"><i class="fas fa-arrow-right"></i> View All</small>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="#" class="text-decoration-none">
                <div class="elite-stat-card mb-3" style="cursor: pointer;">
                    <div class="label">Total Orders</div>
                    <div class="value text-success">95</div>
                    <small class="text-primary"><i class="fas fa-arrow-right"></i> View All</small>
                </div>
            </a>
        </div>
    </div>

    {{-- SECOND ROW --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="elite-stat-card mb-3">
                <div class="label">New Leads</div>
                <div class="value text-warning">45</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="elite-stat-card mb-3">
                <div class="label">Approved Leads</div>
                <div class="value text-success">210</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="elite-stat-card mb-3">
                <div class="label">Converted Leads</div>
                <div class="value text-info">150</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="elite-stat-card mb-3">
                <div class="label">Total Revenue</div>
                <div class="value text-success">₹ 12,50,000</div>
            </div>
        </div>
    </div>

    {{-- CHARTS & QUICK STATS --}}
    <div class="row">
        <div class="col-md-8">
            <div class="elite-card p-3 mb-3">
                <h6 class="font-weight-bold mb-3">Leads Created (Last 7 Days)</h6>
                <div class="chart-container">
                    <canvas id="leadsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="elite-card p-3 mb-3">
                <h6 class="font-weight-bold mb-3">Quick Stats</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><strong>Customers:</strong> 500</li>
                    <li class="mb-2"><strong>Pending Quotations:</strong> 35</li>
                    <li class="mb-2"><strong>Approved Quotations:</strong> 120</li>
                    <li class="mb-2"><strong>Converted Quotations:</strong> 75</li>
                    <li class="mb-2"><strong>Completed Orders:</strong> 60</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- RECENT LEADS --}}
    <div class="elite-card mt-3">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0">Recent Leads</h6>
            <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
        </div>

        <div class="table-responsive">
            <table class="table elite-table mb-0">
                <thead>
                    <tr>
                        <th>Lead ID</th>
                        <th>Customer</th>
                        <th>Company</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>101</td>
                        <td>Rahul Sharma</td>
                        <td>BioTech Pvt Ltd</td>
                        <td><span class="badge badge-info">Consumables</span></td>
                        <td><span class="badge badge-secondary">New</span></td>
                        <td>18 Feb 2026</td>
                        <td><button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button></td>
                    </tr>

                    <tr>
                        <td>102</td>
                        <td>Priya Singh</td>
                        <td>MedLab Solutions</td>
                        <td><span class="badge badge-primary">Equipment</span></td>
                        <td><span class="badge badge-success">Approved</span></td>
                        <td>17 Feb 2026</td>
                        <td><button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button></td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    new Chart(document.getElementById('leadsChart'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Leads Created',
                data: [5, 8, 6, 10, 7, 12, 9],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102,126,234,0.15)',
                borderWidth: 3,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

});
</script>
@endpush

<style>
.elite-stat-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}
.elite-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}
.elite-stat-card .label {
    font-size: 13px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.elite-stat-card .value {
    font-size: 32px;
    font-weight: 700;
    color: #1e293b;
}
.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}
</style>
