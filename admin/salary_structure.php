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
                    <?php $page_name = "salary_structure"; ?>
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
                                                        <h5>Salary Structure Management</h5>
                                                        <div class="card-header-right">
                                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addSalaryModal">
                                                                <i class="feather icon-plus"></i> Add Salary Structure
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <table id="salaryTable" class="table table-striped table-bordered nowrap">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Employee</th>
                                                                        <th>Basic Salary</th>
                                                                        <th>House Allowance</th>
                                                                        <th>Transport Allowance</th>
                                                                        <th>Medical Allowance</th>
                                                                        <th>Other Allowances</th>
                                                                        <th>Total Allowances</th>
                                                                        <th>Provident Fund</th>
                                                                        <th>Tax Deduction</th>
                                                                        <th>Other Deductions</th>
                                                                        <th>Task Incentive Rate</th>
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

    <!-- Add Salary Structure Modal -->
    <div class="modal fade" id="addSalaryModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Add Salary Structure</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="salaryForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employee">Employee</label>
                                    <select class="form-control" id="employee" name="employee" required>
                                        <option value="">Select Employee</option>
                                        <!-- Employees will be loaded via AJAX -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="basic_salary">Basic Salary (RM)</label>
                                    <input type="number" class="form-control" id="basic_salary" name="basic_salary" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="house_allowance">House Allowance (RM)</label>
                                    <input type="number" class="form-control" id="house_allowance" name="house_allowance" step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="transport_allowance">Transport Allowance (RM)</label>
                                    <input type="number" class="form-control" id="transport_allowance" name="transport_allowance" step="0.01" min="0" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medical_allowance">Medical Allowance (RM)</label>
                                    <input type="number" class="form-control" id="medical_allowance" name="medical_allowance" step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="other_allowances">Other Allowances (RM)</label>
                                    <input type="number" class="form-control" id="other_allowances" name="other_allowances" step="0.01" min="0" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="provident_fund">Provident Fund (RM)</label>
                                    <input type="number" class="form-control" id="provident_fund" name="provident_fund" step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_deduction">Tax Deduction (RM)</label>
                                    <input type="number" class="form-control" id="tax_deduction" name="tax_deduction" step="0.01" min="0" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="other_deductions">Other Deductions (RM)</label>
                                    <input type="number" class="form-control" id="other_deductions" name="other_deductions" step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="task_incentive_rate">Task Incentive Rate (RM per task)</label>
                                    <input type="number" class="form-control" id="task_incentive_rate" name="task_incentive_rate" step="0.01" min="0" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Salary Structure</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Salary Structure Modal -->
    <div class="modal fade" id="editSalaryModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Edit Salary Structure</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editSalaryForm">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Employee</label>
                                    <p id="edit_employee_name" class="form-control-plaintext"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_basic_salary">Basic Salary (RM)</label>
                                    <input type="number" class="form-control" id="edit_basic_salary" name="basic_salary" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_house_allowance">House Allowance (RM)</label>
                                    <input type="number" class="form-control" id="edit_house_allowance" name="house_allowance" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_transport_allowance">Transport Allowance (RM)</label>
                                    <input type="number" class="form-control" id="edit_transport_allowance" name="transport_allowance" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_medical_allowance">Medical Allowance (RM)</label>
                                    <input type="number" class="form-control" id="edit_medical_allowance" name="medical_allowance" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_other_allowances">Other Allowances (RM)</label>
                                    <input type="number" class="form-control" id="edit_other_allowances" name="other_allowances" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_provident_fund">Provident Fund (RM)</label>
                                    <input type="number" class="form-control" id="edit_provident_fund" name="provident_fund" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_tax_deduction">Tax Deduction (RM)</label>
                                    <input type="number" class="form-control" id="edit_tax_deduction" name="tax_deduction" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_other_deductions">Other Deductions (RM)</label>
                                    <input type="number" class="form-control" id="edit_other_deductions" name="other_deductions" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_task_incentive_rate">Task Incentive Rate (RM per task)</label>
                                    <input type="number" class="form-control" id="edit_task_incentive_rate" name="task_incentive_rate" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Salary Structure</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Required Jquery -->
    <?php include('../includes/scripts.php')?>
    <script>
    $(document).ready(function() {
        // Initialize DataTable
        const salaryTable = $('#salaryTable').DataTable({
            ajax: {
                url: 'salary_structure_ajax.php',
                type: 'POST',
                data: { action: 'load' }
            },
            columns: [
                { data: 'employee_name' },
                { data: 'basic_salary', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'house_allowance', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'transport_allowance', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'medical_allowance', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'other_allowances', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'total_allowances', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'provident_fund', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'tax_deduction', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'other_deductions', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'task_incentive_rate', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-info edit-btn" data-id="${row.id}">
                                <i class="feather icon-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">
                                <i class="feather icon-trash"></i>
                            </button>
                        `;
                    }
                }
            ],
            responsive: true,
            pageLength: 10
        });

        // Load employees for dropdown
        $.post('salary_structure_ajax.php', { action: 'load_employees' }, function(response) {
            if (response.success) {
                const select = $('#employee');
                select.empty().append('<option value="">Select Employee</option>');
                response.data.forEach(employee => {
                    select.append(`<option value="${employee.emp_id}">${employee.first_name} ${employee.last_name} (${employee.staff_id})</option>`);
                });
            }
        }, 'json');

        // Add salary structure
        $('#salaryForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'add');

            $.ajax({
                url: 'salary_structure_ajax.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#addSalaryModal').modal('hide');
                        $('#salaryForm')[0].reset();
                        salaryTable.ajax.reload();
                        // Show success message
                        toastr.success(response.message || 'Salary structure added successfully');
                    } else {
                        toastr.error(response.message || 'Failed to add salary structure');
                    }
                },
                error: function() {
                    toastr.error('An error occurred while processing your request');
                }
            });
        });

        // Edit button click
        $('#salaryTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');

            $.post('salary_structure_ajax.php', { action: 'get', id: id }, function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#edit_id').val(data.id);
                    $('#edit_employee_name').text(data.employee_name);
                    $('#edit_basic_salary').val(data.basic_salary);
                    $('#edit_house_allowance').val(data.house_allowance);
                    $('#edit_transport_allowance').val(data.transport_allowance);
                    $('#edit_medical_allowance').val(data.medical_allowance);
                    $('#edit_other_allowances').val(data.other_allowances);
                    $('#edit_provident_fund').val(data.provident_fund);
                    $('#edit_tax_deduction').val(data.tax_deduction);
                    $('#edit_other_deductions').val(data.other_deductions);
                    $('#edit_task_incentive_rate').val(data.task_incentive_rate);

                    $('#editSalaryModal').modal('show');
                } else {
                    toastr.error(response.message || 'Failed to load salary structure');
                }
            }, 'json');
        });

        // Update salary structure
        $('#editSalaryForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'update');

            $.ajax({
                url: 'salary_structure_ajax.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#editSalaryModal').modal('hide');
                        salaryTable.ajax.reload();
                        toastr.success(response.message || 'Salary structure updated successfully');
                    } else {
                        toastr.error(response.message || 'Failed to update salary structure');
                    }
                },
                error: function() {
                    toastr.error('An error occurred while processing your request');
                }
            });
        });

        // Delete button click
        $('#salaryTable').on('click', '.delete-btn', function() {
            const id = $(this).data('id');

            if (confirm('Are you sure you want to delete this salary structure?')) {
                $.post('salary_structure_ajax.php', { action: 'delete', id: id }, function(response) {
                    if (response.success) {
                        salaryTable.ajax.reload();
                        toastr.success(response.message || 'Salary structure deleted successfully');
                    } else {
                        toastr.error(response.message || 'Failed to delete salary structure');
                    }
                }, 'json');
            }
        });
    });
    </script>
</body>

</html>
