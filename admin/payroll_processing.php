<?php include('../includes/header.php')?>

<?php
// Check if the user is logged in
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    header('Location: ../index.php');
    exit();
}

// Check if the user has the role of Manager or Admin
$userRole = $_SESSION['srole'];
if ($userRole !== 'Manager' && $userRole !== 'Admin') {
    header('Location: ../index.php');
    exit();
}
?>

<body>
    <!-- Pre-loader start -->
    <?php include('../includes/loader.php')?>
    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">

           <?php include('../includes/topbar.php')?>

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    <?php $page_name = "payroll_processing"; ?>
                    <?php include('../includes/sidebar.php')?>
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>Payroll Processing</h5>
                                                        <div class="card-header-right">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <select class="form-control" id="payrollMonth">
                                                                        <option value="">Select Month</option>
                                                                        <?php
                                                                        for ($i = 1; $i <= 12; $i++) {
                                                                            $monthName = date('F', mktime(0, 0, 0, $i, 1));
                                                                            $selected = ($i == date('n')) ? 'selected' : '';
                                                                            echo "<option value='$i' $selected>$monthName</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select class="form-control" id="payrollYear">
                                                                        <option value="">Select Year</option>
                                                                        <?php
                                                                        $currentYear = date('Y');
                                                                        for ($i = $currentYear - 1; $i <= $currentYear + 1; $i++) {
                                                                            $selected = ($i == $currentYear) ? 'selected' : '';
                                                                            echo "<option value='$i' $selected>$i</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <button type="button" class="btn btn-primary btn-sm" id="processPayrollBtn">
                                                                        <i class="feather icon-play"></i> Process Payroll
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="alert alert-info" id="processingStatus" style="display: none;">
                                                            <i class="feather icon-info"></i> Processing payroll... Please wait.
                                                        </div>

                                                        <div class="dt-responsive table-responsive">
                                                            <table id="payrollTable" class="table table-striped table-bordered nowrap">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Employee</th>
                                                                        <th>Basic Salary</th>
                                                                        <th>Total Allowances</th>
                                                                        <th>Task Incentives</th>
                                                                        <th>Leave Deductions</th>
                                                                        <th>Total Deductions</th>
                                                                        <th>Gross Salary</th>
                                                                        <th>Net Salary</th>
                                                                        <th>Status</th>
                                                                        <th>Actions</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <!-- Data will be loaded via AJAX -->
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Details Modal -->
    <div class="modal fade" id="payrollDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Payroll Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Employee Information</h6>
                            <div id="employeeInfo"></div>
                        </div>
                        <div class="col-md-6">
                            <h6>Payroll Summary</h6>
                            <div id="payrollSummary"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Earnings Breakdown</h6>
                            <div id="earningsBreakdown"></div>
                        </div>
                        <div class="col-md-6">
                            <h6>Deductions Breakdown</h6>
                            <div id="deductionsBreakdown"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h6>Attendance & Leave Summary</h6>
                            <div id="attendanceSummary"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="approvePayrollBtn" style="display: none;">
                        <i class="feather icon-check"></i> Approve Payroll
                    </button>
                    <button type="button" class="btn btn-primary" id="generatePayslipBtn" style="display: none;">
                        <i class="feather icon-file-text"></i> Generate Payslip
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS for Payroll Modal -->
    <style>
        #earningsBreakdown table,
        #deductionsBreakdown table {
            table-layout: auto !important;
            width: 100% !important;
        }

        #earningsBreakdown table td:first-child,
        #deductionsBreakdown table td:first-child {
            width: 65% !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            padding-right: 10px !important;
        }

        #earningsBreakdown table td:last-child,
        #deductionsBreakdown table td:last-child {
            width: 35% !important;
            white-space: nowrap !important;
            text-align: right !important;
            padding-left: 10px !important;
            vertical-align: top !important;
        }

        #earningsBreakdown table td,
        #deductionsBreakdown table td {
            font-size: 13px !important;
            padding: 8px !important;
        }
    </style>

    <!-- Required Jquery -->
    <?php include('../includes/scripts.php')?>
    <script>
    $(document).ready(function() {
        // Initialize DataTable
        const payrollTable = $('#payrollTable').DataTable({
            ajax: {
                url: 'payroll_ajax.php',
                type: 'POST',
                data: function(d) {
                    d.action = 'load';
                    d.month = $('#payrollMonth').val();
                    d.year = $('#payrollYear').val();
                }
            },
            columns: [
                { data: 'employee_name' },
                { data: 'basic_salary', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'total_allowances', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'task_incentives', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'leave_deductions', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'total_deductions', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'gross_salary', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'net_salary', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                {
                    data: 'status',
                    render: function(data) {
                        const statusClasses = {
                            'draft': 'badge badge-warning',
                            'pending_approval': 'badge badge-info',
                            'approved': 'badge badge-success',
                            'paid': 'badge badge-primary'
                        };
                        const statusLabels = {
                            'draft': 'Draft',
                            'pending_approval': 'Pending Approval',
                            'approved': 'Approved',
                            'paid': 'Paid'
                        };
                        return `<span class="${statusClasses[data] || 'badge badge-secondary'}">${statusLabels[data] || data}</span>`;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        let actions = `<button class="btn btn-sm btn-info view-btn" data-id="${row.id}">
                            <i class="feather icon-eye"></i> View
                        </button> `;

                        if (row.status === 'draft' || row.status === 'pending_approval') {
                            actions += `<button class="btn btn-sm btn-success approve-btn" data-id="${row.id}">
                                <i class="feather icon-check"></i> Approve
                            </button> `;
                        }

                        if (row.status === 'approved') {
                            actions += `<button class="btn btn-sm btn-primary payslip-btn" data-id="${row.id}">
                                <i class="feather icon-file-text"></i> Payslip
                            </button> `;
                        }

                        return actions;
                    }
                }
            ],
            responsive: true,
            pageLength: 10
        });

        // Reload table when month/year changes
        $('#payrollMonth, #payrollYear').on('change', function() {
            payrollTable.ajax.reload();
        });

        // Process payroll button
        $('#processPayrollBtn').on('click', function() {
            const month = $('#payrollMonth').val();
            const year = $('#payrollYear').val();

            if (!month || !year) {
                toastr.error('Please select both month and year');
                return;
            }

            if (confirm(`Process payroll for ${$('#payrollMonth option:selected').text()} ${year}? This will calculate salaries for all employees.`)) {
                $('#processingStatus').show();
                $('#processPayrollBtn').prop('disabled', true);

                $.post('payroll_ajax.php', {
                    action: 'process',
                    month: month,
                    year: year
                }, function(response) {
                    $('#processingStatus').hide();
                    $('#processPayrollBtn').prop('disabled', false);

                    if (response.success) {
                        payrollTable.ajax.reload();
                        toastr.success(response.message || 'Payroll processed successfully');
                    } else {
                        toastr.error(response.message || 'Failed to process payroll');
                    }
                }, 'json').fail(function() {
                    $('#processingStatus').hide();
                    $('#processPayrollBtn').prop('disabled', false);
                    toastr.error('An error occurred while processing payroll');
                });
            }
        });

        // View payroll details
        $('#payrollTable').on('click', '.view-btn', function() {
            const id = $(this).data('id');
            loadPayrollDetails(id);
        });

        // Approve payroll
        $('#payrollTable').on('click', '.approve-btn', function() {
            const id = $(this).data('id');

            if (confirm('Are you sure you want to approve this payroll?')) {
                $.post('payroll_ajax.php', { action: 'approve', id: id }, function(response) {
                    if (response.success) {
                        payrollTable.ajax.reload();
                        toastr.success(response.message || 'Payroll approved successfully');
                    } else {
                        toastr.error(response.message || 'Failed to approve payroll');
                    }
                }, 'json');
            }
        });

        // Generate payslip
        $('#payrollTable').on('click', '.payslip-btn', function() {
            const id = $(this).data('id');
            window.open(`download_payslip.php?payroll_id=${id}`, '_blank');
        });

        function loadPayrollDetails(payrollId) {
            $.post('payroll_ajax.php', { action: 'details', id: payrollId }, function(response) {
                if (response.success) {
                    const data = response.data;

                    // Employee Info
                    $('#employeeInfo').html(`
                        <p><strong>Name:</strong> ${data.employee_name}</p>
                        <p><strong>Staff ID:</strong> ${data.staff_id}</p>
                        <p><strong>Department:</strong> ${data.department_name}</p>
                        <p><strong>Designation:</strong> ${data.designation}</p>
                    `);

                    // Payroll Summary
                    $('#payrollSummary').html(`
                        <p><strong>Payroll Period:</strong> ${data.payroll_month}/${data.payroll_year}</p>
                        <p><strong>Status:</strong> <span class="badge badge-${getStatusClass(data.status)}">${getStatusLabel(data.status)}</span></p>
                        <p><strong>Working Days:</strong> ${data.working_days}</p>
                        <p><strong>Present Days:</strong> ${data.present_days}</p>
                        <p><strong>Absent Days:</strong> ${data.absent_days}</p>
                    `);

                    // Earnings Breakdown
                    let earningsHtml = `
                        <table class="table table-sm table-bordered">
                            <tbody>
                                <tr><td>Basic Salary</td><td class="text-right">RM ${parseFloat(data.basic_salary).toFixed(2)}</td></tr>
                                <tr><td>House Allowance</td><td class="text-right">RM ${parseFloat(data.house_allowance || 0).toFixed(2)}</td></tr>
                                <tr><td>Transport Allowance</td><td class="text-right">RM ${parseFloat(data.transport_allowance || 0).toFixed(2)}</td></tr>
                                <tr><td>Medical Allowance</td><td class="text-right">RM ${parseFloat(data.medical_allowance || 0).toFixed(2)}</td></tr>
                                <tr><td>Other Allowances</td><td class="text-right">RM ${parseFloat(data.other_allowances || 0).toFixed(2)}</td></tr>
                                <tr><td>Task Incentives</td><td class="text-right">RM ${parseFloat(data.task_incentives || 0).toFixed(2)}</td></tr>
                                <tr class="table-info"><td><strong>Total Earnings</strong></td><td class="text-right"><strong>RM ${parseFloat(data.gross_salary).toFixed(2)}</strong></td></tr>
                            </tbody>
                        </table>
                    `;
                    $('#earningsBreakdown').html(earningsHtml);

                    // Deductions Breakdown
                    let deductionsHtml = `
                        <table class="table table-sm table-bordered">
                            <tbody>
                                <tr><td>Provident Fund</td><td class="text-right">RM ${parseFloat(data.provident_fund || 0).toFixed(2)}</td></tr>
                                <tr><td>Tax Deduction</td><td class="text-right">RM ${parseFloat(data.tax_deduction || 0).toFixed(2)}</td></tr>
                                <tr><td>Other Deductions</td><td class="text-right">RM ${parseFloat(data.other_deductions || 0).toFixed(2)}</td></tr>
                                <tr><td>Leave Deductions</td><td class="text-right">RM ${parseFloat(data.leave_deductions || 0).toFixed(2)}</td></tr>
                                <tr class="table-warning"><td><strong>Total Deductions</strong></td><td class="text-right"><strong>RM ${parseFloat(data.total_deductions).toFixed(2)}</strong></td></tr>
                            </tbody>
                        </table>
                    `;
                    $('#deductionsBreakdown').html(deductionsHtml);

                    // Attendance Summary
                    $('#attendanceSummary').html(`
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h4 class="text-success">${data.present_days}</h4>
                                        <p class="text-muted">Present Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h4 class="text-danger">${data.absent_days}</h4>
                                        <p class="text-muted">Absent Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h4 class="text-warning">${data.leave_days}</h4>
                                        <p class="text-muted">Leave Days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h4 class="text-info">${data.working_days}</h4>
                                        <p class="text-muted">Working Days</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);

                    // Show/hide action buttons based on status
                    if (data.status === 'draft' || data.status === 'pending_approval') {
                        $('#approvePayrollBtn').show().data('id', payrollId);
                        $('#generatePayslipBtn').hide();
                    } else if (data.status === 'approved') {
                        $('#approvePayrollBtn').hide();
                        $('#generatePayslipBtn').show().data('id', payrollId);
                    } else {
                        $('#approvePayrollBtn').hide();
                        $('#generatePayslipBtn').hide();
                    }

                    $('#payrollDetailsModal').modal('show');
                } else {
                    toastr.error(response.message || 'Failed to load payroll details');
                }
            }, 'json');
        }

        function getStatusClass(status) {
            const classes = {
                'draft': 'warning',
                'pending_approval': 'info',
                'approved': 'success',
                'paid': 'primary'
            };
            return classes[status] || 'secondary';
        }

        function getStatusLabel(status) {
            const labels = {
                'draft': 'Draft',
                'pending_approval': 'Pending Approval',
                'approved': 'Approved',
                'paid': 'Paid'
            };
            return labels[status] || status;
        }
    });
    </script>
</body>

</html>
