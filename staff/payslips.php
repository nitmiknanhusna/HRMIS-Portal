<?php include('../includes/header.php')?>

<?php
// Check if the user is logged in
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    header('Location: ../index.php');
    exit();
}

// Check if the user has the role of Staff
$userRole = $_SESSION['srole'];
if ($userRole !== 'Staff') {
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
                    <?php $page_name = "payslips"; ?>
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
                                                        <h5>My Payslips</h5>
                                                        <div class="card-header-right">
                                                            <p class="text-muted">Download your approved payslips</p>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div id="noDataMessage" class="alert alert-info" style="display: none;">
                                                            <h5><i class="feather icon-info"></i> No Payslips Available</h5>
                                                            <p>You don't have any approved payslips yet. Payslips will appear here once your payroll has been approved by the administrator.</p>
                                                            <p><strong>Note:</strong> Only payslips with status "Approved" or "Paid" can be downloaded.</p>
                                                        </div>
                                                        <div class="dt-responsive table-responsive">
                                                            <table id="payslipsTable" class="table table-striped table-bordered nowrap">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Payroll Period</th>
                                                                        <th>Net Salary</th>
                                                                        <th>Status</th>
                                                                        <th>Generated Date</th>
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

    <!-- Required Jquery -->
    <?php include('../includes/scripts.php')?>
    <script>
    $(document).ready(function() {
        // Initialize DataTable
        const payslipsTable = $('#payslipsTable').DataTable({
            ajax: {
                url: 'payroll_view_ajax.php',
                type: 'POST',
                data: function(d) {
                    d.action = 'load_payslips';
                },
                dataSrc: function(json) {
                    // Check if there's data
                    if (json.data && json.data.length > 0) {
                        $('#noDataMessage').hide();
                        $('#payslipsTable').show();
                    } else {
                        $('#noDataMessage').show();
                        $('#payslipsTable').hide();
                    }
                    return json.data || [];
                },
                error: function(xhr, error, thrown) {
                    console.error('Error loading payslips:', error, thrown);
                    $('#noDataMessage').html(`
                        <h5><i class="feather icon-alert-circle"></i> Error Loading Payslips</h5>
                        <p>There was an error loading your payslips. Please try refreshing the page.</p>
                        <p class="text-muted">Error: ${error}</p>
                    `).show();
                    $('#payslipsTable').hide();
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row) {
                        const monthNames = ["January", "February", "March", "April", "May", "June",
                                          "July", "August", "September", "October", "November", "December"];
                        return monthNames[row.payroll_month - 1] + ' ' + row.payroll_year;
                    }
                },
                { data: 'net_salary', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                {
                    data: 'status',
                    render: function(data) {
                        const statusClasses = {
                            'approved': 'badge badge-success',
                            'paid': 'badge badge-primary'
                        };
                        const statusLabels = {
                            'approved': 'Approved',
                            'paid': 'Paid'
                        };
                        return `<span class="${statusClasses[data] || 'badge badge-secondary'}">${statusLabels[data] || data}</span>`;
                    }
                },
                {
                    data: 'created_at',
                    render: function(data) {
                        return new Date(data).toLocaleDateString();
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-primary download-btn" data-id="${row.id}">
                            <i class="feather icon-download"></i> Download PDF
                        </button>`;
                    }
                }
            ],
            responsive: true,
            pageLength: 12,
            order: [[3, 'desc']], // Order by created date desc
            language: {
                emptyTable: "No approved payslips available",
                zeroRecords: "No payslips found"
            }
        });

        // Download payslip
        $('#payslipsTable').on('click', '.download-btn', function() {
            const id = $(this).data('id');
            window.open(`download_payslip.php?payroll_id=${id}`, '_blank');
        });
    });
    </script>
</body>

</html>
