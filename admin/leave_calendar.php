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

$page_name = 'leave_calendar';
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
                <?php include('../includes/sidebar.php')?>
                <div class="pcoded-content">
                    <div class="pcoded-inner-content">
                        <!-- Main-body start -->
                        <div class="main-body">
                            <div class="page-wrapper">
                                <!-- Page-header start -->
                                <div class="page-header">
                                    <div class="row align-items-end">
                                        <div class="col-lg-8">
                                            <div class="page-header-title">
                                                <div class="d-inline">
                                                    <h4>Leave Calendar</h4>
                                                    <span>Manage and approve leave requests from calendar view</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="page-header-breadcrumb">
                                                <ul class="breadcrumb-title">
                                                    <li class="breadcrumb-item">
                                                        <a href="index.php"> <i class="feather icon-home"></i> </a>
                                                    </li>
                                                    <li class="breadcrumb-item"><a href="#!">Leave Calendar</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Page-header end -->

                                <!-- Page-body start -->
                                <div class="page-body">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <!-- Calendar card start -->
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Leave Calendar</h5>
                                                    <div class="card-header-right">
                                                        <ul class="list-unstyled card-option">
                                                            <li><i class="feather icon-maximize full-card"></i></li>
                                                            <li><i class="feather icon-minus minimize-card"></i></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-block">
                                                    <!-- Legend -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                                                <span class="badge badge-warning p-2"><i class="fa fa-circle"></i> Pending</span>
                                                                <span class="badge badge-success p-2"><i class="fa fa-circle"></i> Approved</span>
                                                                <span class="badge badge-danger p-2"><i class="fa fa-circle"></i> Rejected</span>
                                                                <span class="badge badge-info p-2"><i class="fa fa-circle"></i> Recalled</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Calendar -->
                                                    <div id="calendar"></div>
                                                </div>
                                            </div>
                                            <!-- Calendar card end -->
                                        </div>
                                    </div>
                                </div>
                                <!-- Page-body end -->
                            </div>
                        </div>
                        <!-- Main-body end -->
                        <div id="styleSelector"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leave Details Modal -->
<div class="modal fade" id="leaveDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leaveModalTitle">Leave Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="leaveModalBody">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer" id="leaveModalFooter">
                <!-- Buttons will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<?php include('../includes/scripts.php')?>

<!-- FullCalendar CSS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />

<!-- FullCalendar JS -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<style>
    #calendar {
        max-width: 100%;
        margin: 0 auto;
    }

    .fc-event {
        cursor: pointer;
        border-radius: 4px;
        padding: 2px 5px;
        font-size: 0.85em;
    }

    .fc-event:hover {
        opacity: 0.8;
    }

    .leave-status-pending {
        background-color: #f39c12 !important;
        border-color: #f39c12 !important;
    }

    .leave-status-approved {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
    }

    .leave-status-rejected {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
    }

    .leave-status-recalled {
        background-color: #17a2b8 !important;
        border-color: #17a2b8 !important;
    }

    .leave-detail-row {
        margin-bottom: 10px;
        padding: 8px;
        background-color: #f8f9fa;
        border-radius: 4px;
    }

    .leave-detail-label {
        font-weight: bold;
        color: #495057;
    }

    .leave-detail-value {
        color: #212529;
    }

    .fc .fc-toolbar-title {
        font-size: 1.5em;
        font-weight: 600;
    }

    .fc .fc-button {
        padding: 0.4em 0.65em;
        font-size: 0.9em;
    }

    .gap-3 {
        gap: 1rem !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },
        height: 'auto',
        events: function(info, successCallback, failureCallback) {
            $.ajax({
                url: 'leave_calendar_functions.php',
                type: 'POST',
                data: {
                    action: 'fetch-leaves',
                    start: info.startStr,
                    end: info.endStr
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.status === 'success') {
                        successCallback(data.events);
                    } else {
                        failureCallback();
                    }
                },
                error: function() {
                    failureCallback();
                }
            });
        },
        eventClick: function(info) {
            showLeaveDetails(info.event.id);
        },
        eventDidMount: function(info) {
            // Add tooltip
            $(info.el).tooltip({
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        }
    });

    calendar.render();

    // Function to show leave details
    window.showLeaveDetails = function(leaveId) {
        $.ajax({
            url: 'leave_calendar_functions.php',
            type: 'POST',
            data: {
                action: 'get-leave-details',
                id: leaveId
            },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.status === 'success') {
                    var leave = data.leave;
                    var statusText = getStatusText(leave.leave_status);
                    var statusBadge = getStatusBadge(leave.leave_status);

                    var modalBody = `
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Employee:</span>
                            <span class="leave-detail-value">${leave.employee_name}</span>
                        </div>
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Leave Type:</span>
                            <span class="leave-detail-value">${leave.leave_type}</span>
                        </div>
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">From Date:</span>
                            <span class="leave-detail-value">${leave.from_date}</span>
                        </div>
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">To Date:</span>
                            <span class="leave-detail-value">${leave.to_date}</span>
                        </div>
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Days Requested:</span>
                            <span class="leave-detail-value">${leave.requested_days}</span>
                        </div>
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Status:</span>
                            <span class="leave-detail-value">${statusBadge}</span>
                        </div>
                        ${leave.remarks ? `
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Remarks:</span>
                            <span class="leave-detail-value">${leave.remarks}</span>
                        </div>
                        ` : ''}
                        <div class="leave-detail-row">
                            <span class="leave-detail-label">Applied On:</span>
                            <span class="leave-detail-value">${leave.created_date}</span>
                        </div>
                    `;

                    $('#leaveModalBody').html(modalBody);

                    // Add action buttons based on status
                    var modalFooter = '';
                    if (leave.leave_status == 0) { // Pending
                        modalFooter = `
                            <button type="button" class="btn btn-success" onclick="updateLeaveStatus(${leave.id}, 1)">
                                <i class="fa fa-check"></i> Approve
                            </button>
                            <button type="button" class="btn btn-danger" onclick="updateLeaveStatus(${leave.id}, 2)">
                                <i class="fa fa-times"></i> Reject
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        `;
                    } else if (leave.leave_status == 1) { // Approved
                        modalFooter = `
                            <button type="button" class="btn btn-info" onclick="updateLeaveStatus(${leave.id}, 3)">
                                <i class="fa fa-undo"></i> Recall
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        `;
                    } else {
                        modalFooter = `
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        `;
                    }

                    $('#leaveModalFooter').html(modalFooter);
                    $('#leaveDetailsModal').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load leave details'
                });
            }
        });
    };

    // Function to update leave status
    window.updateLeaveStatus = function(leaveId, status) {
        var statusText = status == 1 ? 'approve' : (status == 2 ? 'reject' : 'recall');

        Swal.fire({
            title: 'Are you sure?',
            text: `You want to ${statusText} this leave request!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${statusText} it!`
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../admin/leave_functions.php',
                    type: 'POST',
                    data: {
                        action: 'update-leave-status',
                        id: leaveId,
                        status: status
                    },
                    success: function(response) {
                        var data = JSON.parse(response);
                        if (data.status === 'success') {
                            // Update the calendar event color immediately
                            var event = calendar.getEventById(leaveId);
                            if (event) {
                                // Remove old status class
                                var oldClassNames = event.classNames.filter(function(className) {
                                    return !className.startsWith('leave-status-');
                                });

                                // Add new status class based on the new status
                                var newClassName = '';
                                switch(parseInt(status)) {
                                    case 0: newClassName = 'leave-status-pending'; break;
                                    case 1: newClassName = 'leave-status-approved'; break;
                                    case 2: newClassName = 'leave-status-rejected'; break;
                                    case 3: newClassName = 'leave-status-recalled'; break;
                                }

                                oldClassNames.push(newClassName);
                                event.setProp('classNames', oldClassNames);

                                // Update the event title to reflect new status
                                var statusText = getStatusText(status);
                                var currentTitle = event.title;
                                var newTitle = currentTitle.replace(/\((Pending|Approved|Rejected|Recalled)\)/, '(' + statusText + ')');
                                event.setProp('title', newTitle);
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message,
                                confirmButtonColor: '#01a9ac'
                            }).then(() => {
                                $('#leaveDetailsModal').modal('hide');
                                // No need to refetch events - color already updated!
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update leave status'
                        });
                    }
                });
            }
        });
    };

    // Helper functions
    function getStatusText(status) {
        switch(parseInt(status)) {
            case 0: return 'Pending';
            case 1: return 'Approved';
            case 2: return 'Rejected';
            case 3: return 'Recalled';
            default: return 'Unknown';
        }
    }

    function getStatusBadge(status) {
        switch(parseInt(status)) {
            case 0: return '<span class="badge badge-warning">Pending</span>';
            case 1: return '<span class="badge badge-success">Approved</span>';
            case 2: return '<span class="badge badge-danger">Rejected</span>';
            case 3: return '<span class="badge badge-info">Recalled</span>';
            default: return '<span class="badge badge-secondary">Unknown</span>';
        }
    }
});
</script>

</body>
</html>

