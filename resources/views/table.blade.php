@extends('vasu-theme::layouts.app')
@section('title', 'Quotations')

@section('content')
    <div class="container-fluid pl-3">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="font-weight-bold text-dark">
                All Quotations
            </h4>
        </div>

        {{-- FILTERS --}}
        <div class="elite-card p-3 mb-3">
            <div class="row">
                <div class="col-md-3">
                    <label class="small text-muted">Status</label>
                    <select class="form-control" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="draft">Draft</option>
                        <option value="pending">Pending Approval</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="converted">Converted</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">Customer</label>
                    <input type="text" class="form-control" id="filterCustomer" placeholder="Type customer name...">
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">Date</label>
                    <input type="date" class="form-control" id="filterDate">
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">&nbsp;</label>
                    <button class="btn btn-elite-primary btn-block" id="resetFilters">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="elite-card">
            <div class="table-responsive">
                <table class="table elite-table mb-0" id="quotationsTable">
                    <thead>
                        <tr>
                            <th>Quote Number</th>
                            <th>Customer</th>
                            <th>Lead ID</th>
                            <th>Amount</th>
                            <th>Discount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>QT-1001</td>
                            <td>Rahul Sharma</td>
                            <td>201</td>
                            <td>₹ 25,000</td>
                            <td>₹ 2,000</td>
                            <td><span class="badge badge-secondary">Draft</span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-primary mr-2" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning mr-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success mr-2" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger mr-2" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-dark mr-2" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>QT-1002</td>
                            <td>Priya Singh</td>
                            <td>202</td>
                            <td>₹ 40,000</td>
                            <td>₹ 5,000</td>
                            <td><span class="badge badge-success">Approved</span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-primary mr-2" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning mr-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success mr-2" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger mr-2" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-dark mr-2" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>QT-1003</td>
                            <td>Amit Verma</td>
                            <td>203</td>
                            <td>₹ 60,000</td>
                            <td>₹ 3,000</td>
                            <td><span class="badge badge-info">Converted</span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-primary mr-2" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning mr-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success mr-2" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger mr-2" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-dark mr-2" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {

            // Simple DataTable (No server side)
            let table = $('#quotationsTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true
            });

            // Filter by status (client side)
            $('#filterStatus').on('change', function() {
                table.column(5).search(this.value).draw();
            });

            // Filter by customer name
            $('#filterCustomer').on('keyup', function() {
                table.column(1).search(this.value).draw();
            });

            // Reset filters
            $('#resetFilters').on('click', function() {
                $('#filterStatus').val('');
                $('#filterCustomer').val('');
                $('#filterDate').val('');
                table.search('').columns().search('').draw();
            });

        });
    </script>
@endpush
