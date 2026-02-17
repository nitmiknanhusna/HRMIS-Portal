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
                    <?php $page_name = "employee_deductions"; ?>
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
                                                        <h5>Employee Deductions Management</h5>
                                                        <div class="card-header-right">
                                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addDeductionModal">
                                                                <i class="feather icon-plus"></i> Add Deduction
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="dt-responsive table-responsive">
                                                            <table id="deductionsTable" class="table table-striped table-bordered nowrap">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Employee</th>
                                                                        <th>Deduction Type</th>
                                                                        <th>Amount</th>
                                                                        <th>Description</th>
                                                                        <th>Status</th>
                                                                        <th>Created Date</th>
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

    <!-- Add Deduction Modal -->
    <div class="modal fade" id="addDeductionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Add Employee Deduction</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deductionForm">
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
                                    <label for="deduction_type">Deduction Type</label>
                                    <select class="form-control" id="deduction_type" name="deduction_type" required>
                                        <option value="">Select Type</option>
                                        <option value="Loan">Loan</option>
                                        <option value="Advance">Advance</option>
                                        <option value="Fine">Fine</option>
                                        <option value="Insurance">Insurance</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount (RM)</label>
                                    <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="is_active">Status</label>
                                    <select class="form-control" id="is_active" name="is_active" required>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Deduction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Deduction Modal -->
    <div class="modal fade" id="editDeductionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Edit Employee Deduction</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editDeductionForm">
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
                                    <label for="edit_deduction_type">Deduction Type</label>
                                    <select class="form-control" id="edit_deduction_type" name="deduction_type" required>
                                        <option value="Loan">Loan</option>
                                        <option value="Advance">Advance</option>
                                        <option value="Fine">Fine</option>
                                        <option value="Insurance">Insurance</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_amount">Amount (RM)</label>
                                    <input type="number" class="form-control" id="edit_amount" name="amount" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_is_active">Status</label>
                                    <select class="form-control" id="edit_is_active" name="is_active" required>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_description">Description</label>
                                    <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Deduction</button>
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
        const deductionsTable = $('#deductionsTable').DataTable({
            ajax: {
                url: 'employee_deductions_ajax.php',
                type: 'POST',
                data: { action: 'load' }
            },
            columns: [
                { data: 'employee_name' },
                { data: 'deduction_type' },
                { data: 'amount', render: $.fn.dataTable.render.number(',', '.', 2, 'RM ') },
                { data: 'description' },
                {
                    data: 'is_active',
                    render: function(data) {
                        return data == 1 ?
                            '<span class="badge badge-success">Active</span>' :
                            '<span class="badge badge-secondary">Inactive</span>';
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
        $.post('employee_deductions_ajax.php', { action: 'load_employees' }, function(response) {
            if (response.success) {
                const select = $('#employee');
                select.empty().append('<option value="">Select Employee</option>');
                response.data.forEach(employee => {
                    select.append(`<option value="${employee.emp_id}">${employee.first_name} ${employee.last_name} (${employee.staff_id})</option>`);
                });
            }
        }, 'json');

        // Add deduction
        $('#deductionForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'add');

            $.ajax({
                url: 'employee_deductions_ajax.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#addDeductionModal').modal('hide');
                        $('#deductionForm')[0].reset();
                        deductionsTable.ajax.reload();
                        toastr.success(response.message || 'Deduction added successfully');
                    } else {
                        toastr.error(response.message || 'Failed to add deduction');
                    }
                },
                error: function() {
                    toastr.error('An error occurred while processing your request');
                }
            });
        });

        // Edit button click
        $('#deductionsTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');

            $.post('employee_deductions_ajax.php', { action: 'get', id: id }, function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#edit_id').val(data.id);
                    $('#edit_employee_name').text(data.employee_name);
                    $('#edit_deduction_type').val(data.deduction_type);
                    $('#edit_amount').val(data.amount);
                    $('#edit_is_active').val(data.is_active);
                    $('#edit_description').val(data.description);

                    $('#editDeductionModal').modal('show');
                } else {
                    toastr.error(response.message || 'Failed to load deduction');
                }
            }, 'json');
        });

        // Update deduction
        $('#editDeductionForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'update');

            $.ajax({
                url: 'employee_deductions_ajax.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#editDeductionModal').modal('hide');
                        deductionsTable.ajax.reload();
                        toastr.success(response.message || 'Deduction updated successfully');
                    } else {
                        toastr.error(response.message || 'Failed to update deduction');
                    }
                },
                error: function() {
                    toastr.error('An error occurred while processing your request');
                }
            });
        });

        // Delete button click
        $('#deductionsTable').on('click', '.delete-btn', function() {
            const id = $(this).data('id');

            if (confirm('Are you sure you want to delete this deduction?')) {
                $.post('employee_deductions_ajax.php', { action: 'delete', id: id }, function(response) {
                    if (response.success) {
                        deductionsTable.ajax.reload();
                        toastr.success(response.message || 'Deduction deleted successfully');
                    } else {
                        toastr.error(response.message || 'Failed to delete deduction');
                    }
                }, 'json');
            }
        });
    });
    </script>
</body>

</html>
