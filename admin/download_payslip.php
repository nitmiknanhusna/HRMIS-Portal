<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session and include config
session_start();
include('../includes/config.php');

// Check if user is logged in and has admin/manager role
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    die('Error: Please login to access this page');
}

$userRole = $_SESSION['srole'];
if ($userRole !== 'Admin' && $userRole !== 'Manager') {
    die('Error: Access denied. Admin/Manager access only.');
}

// Get payroll ID from URL
$payrollId = isset($_GET['payroll_id']) ? intval($_GET['payroll_id']) : 0;

if (empty($payrollId)) {
    die('Error: Payroll ID is required');
}

// Verify the payroll exists and is approved (admin can view any approved payroll)
$query = "SELECT p.*, ps.file_path
          FROM tblpayroll p
          LEFT JOIN tblpayslips ps ON p.id = ps.payroll_id
          WHERE p.id = ? AND LOWER(p.status) IN ('approved', 'paid', 'draft', 'pending_approval')";

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    die('Database error: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'i', $payrollId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$payrollData = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$payrollData) {
    die('Error: Payslip not found or access denied');
}

// Check if PDF file exists and serve it
if (!empty($payrollData['file_path']) && file_exists($payrollData['file_path'])) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($payrollData['file_path']) . '"');
    header('Content-Length: ' . filesize($payrollData['file_path']));
    readfile($payrollData['file_path']);
    exit();
}

// Fetch complete payroll data with details
$dataQuery = "SELECT p.*, e.first_name, e.last_name, e.staff_id, e.designation, e.email_id,
              d.department_name, ss.house_allowance, ss.transport_allowance, ss.medical_allowance,
              ss.other_allowances, ss.provident_fund, ss.tax_deduction, ss.other_deductions
              FROM tblpayroll p
              JOIN tblemployees e ON p.emp_id = e.emp_id
              LEFT JOIN tbldepartments d ON e.department = d.id
              LEFT JOIN tblsalarystructure ss ON p.emp_id = ss.emp_id
              WHERE p.id = ?";

$dataStmt = mysqli_prepare($conn, $dataQuery);
if (!$dataStmt) {
    die('Database error: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($dataStmt, 'i', $payrollId);
mysqli_stmt_execute($dataStmt);
$dataResult = mysqli_stmt_get_result($dataStmt);
$completeData = mysqli_fetch_assoc($dataResult);
mysqli_stmt_close($dataStmt);

if (!$completeData) {
    die('Error: Complete payroll data not found');
}

// Month names
$monthNames = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
];

$monthName = $monthNames[$completeData['payroll_month']] ?? 'Unknown';
$fullName = $completeData['first_name'] . ' ' . $completeData['last_name'];
$fileName = 'Payslip_' . $completeData['staff_id'] . '_' . $monthName . '_' . $completeData['payroll_year'] . '.pdf';

// Start output buffering to capture HTML
ob_start();

// Generate HTML content for PDF
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - <?php echo htmlspecialchars($fullName); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .payslip-container { padding: 20px; }
        .header { text-align: center; border-bottom: 3px solid #4680ff; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #4680ff; font-size: 24px; margin-bottom: 5px; }
        .header p { color: #666; font-size: 11px; }
        .section { margin-bottom: 20px; }
        .section-title { background: #4680ff; color: white; padding: 8px 12px; font-size: 14px; font-weight: bold; margin-bottom: 10px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { padding: 6px 8px; border-bottom: 1px solid #e0e0e0; }
        .info-table td:first-child { font-weight: 600; width: 150px; color: #555; }
        .salary-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .salary-table th { background: #f8f9fa; padding: 8px; text-align: left; font-weight: 600; border-bottom: 2px solid #dee2e6; font-size: 11px; }
        .salary-table td { padding: 7px 8px; border-bottom: 1px solid #f0f0f0; font-size: 11px; }
        .amount { text-align: right; font-weight: 600; }
        .total-row { background: #f8f9fa; font-weight: bold; }
        .net-salary { background: #4680ff; color: white; padding: 15px; text-align: center; margin: 20px 0; }
        .net-salary .label { font-size: 12px; margin-bottom: 5px; }
        .net-salary .value { font-size: 28px; font-weight: bold; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 2px solid #e0e0e0; text-align: center; color: #666; font-size: 10px; font-style: italic; }
        .print-btn { background: #4680ff; color: white; border: none; padding: 12px 30px; font-size: 16px; cursor: pointer; margin: 20px auto; display: block; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-draft { background: #ffc107; color: #000; }
        .status-pending { background: #17a2b8; color: #fff; }
        .status-approved { background: #28a745; color: #fff; }
        .status-paid { background: #007bff; color: #fff; }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="payslip-container">
        <div class="header">
            <h1>HRMIS Portal - Payslip</h1>
            <p>Employee Payroll Management System</p>
        </div>

        <div class="section">
            <div class="section-title">Employee Information</div>
            <table class="info-table">
                <tr><td>Name:</td><td><?php echo htmlspecialchars($fullName); ?></td></tr>
                <tr><td>Staff ID:</td><td><?php echo htmlspecialchars($completeData['staff_id']); ?></td></tr>
                <tr><td>Department:</td><td><?php echo htmlspecialchars($completeData['department_name'] ?: 'N/A'); ?></td></tr>
                <tr><td>Designation:</td><td><?php echo htmlspecialchars($completeData['designation'] ?: 'N/A'); ?></td></tr>
                <tr><td>Email:</td><td><?php echo htmlspecialchars($completeData['email_id']); ?></td></tr>
                <tr><td>Payroll Period:</td><td><?php echo $monthName . ' ' . $completeData['payroll_year']; ?></td></tr>
                <tr><td>Status:</td><td><span class="status-badge status-<?php echo strtolower($completeData['status']); ?>"><?php echo ucfirst($completeData['status']); ?></span></td></tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Attendance Summary</div>
            <table class="salary-table">
                <tr><td>Working Days</td><td class="amount"><?php echo $completeData['working_days']; ?></td><td>Present Days</td><td class="amount"><?php echo $completeData['present_days']; ?></td></tr>
                <tr><td>Absent Days</td><td class="amount"><?php echo $completeData['absent_days']; ?></td><td>Leave Days</td><td class="amount"><?php echo $completeData['leave_days']; ?></td></tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Salary Breakdown</div>
            <table class="salary-table">
                <thead><tr><th>Description</th><th class="amount">Amount (RM)</th></tr></thead>
                <tbody>
                    <tr><td><strong>Basic Salary</strong></td><td class="amount"><?php echo number_format($completeData['basic_salary'], 2); ?></td></tr>
                    <?php
                    $allowances = [
                        'House Allowance' => $completeData['house_allowance'] ?: 0,
                        'Transport Allowance' => $completeData['transport_allowance'] ?: 0,
                        'Medical Allowance' => $completeData['medical_allowance'] ?: 0,
                        'Other Allowances' => $completeData['other_allowances'] ?: 0
                    ];
                    foreach ($allowances as $label => $amount) {
                        if ($amount > 0) echo "<tr><td>+ $label</td><td class='amount'>" . number_format($amount, 2) . "</td></tr>";
                    }
                    if (isset($completeData['task_incentives']) && $completeData['task_incentives'] > 0) {
                        echo "<tr><td>+ Task Incentives</td><td class='amount'>" . number_format($completeData['task_incentives'], 2) . "</td></tr>";
                    }
                    ?>
                    <tr class="total-row"><td>Gross Salary</td><td class="amount"><?php echo number_format($completeData['gross_salary'], 2); ?></td></tr>
                    <?php
                    $deductions = [
                        'Provident Fund' => $completeData['provident_fund'] ?: 0,
                        'Tax Deduction' => $completeData['tax_deduction'] ?: 0,
                        'Other Deductions' => $completeData['other_deductions'] ?: 0,
                        'Leave Deductions' => $completeData['leave_deductions'] ?: 0
                    ];
                    foreach ($deductions as $label => $amount) {
                        if ($amount > 0) echo "<tr><td>- $label</td><td class='amount'>" . number_format($amount, 2) . "</td></tr>";
                    }
                    ?>
                    <tr class="total-row"><td>Total Deductions</td><td class="amount"><?php echo number_format($completeData['total_deductions'], 2); ?></td></tr>
                </tbody>
            </table>
        </div>

        <div class="net-salary">
            <div class="label">NET SALARY</div>
            <div class="value">RM <?php echo number_format($completeData['net_salary'], 2); ?></div>
        </div>

        <div class="footer">
            <p>This is a computer-generated payslip and does not require a signature.</p>
            <p>For any queries regarding this payslip, please contact the HR department.</p>
            <p>Generated on <?php echo date('d/m/Y H:i:s'); ?></p>
            <p>Generated by: <?php echo htmlspecialchars($_SESSION['susername'] ?? 'Admin'); ?></p>
        </div>

        <button class="print-btn" onclick="window.print()">Print Payslip</button>
    </div>
</body>
</html>
<?php
// Get the HTML content
$html = ob_get_clean();

// Try to use Dompdf if available
if (file_exists('../vendor/autoload.php')) {
    try {
        require_once '../vendor/autoload.php';

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', false);
        $options->set('isFontSubsettingEnabled', true);
        $options->set('debugKeepTemp', false);
        $options->set('debugCss', false);
        $options->set('debugLayout', false);
        $options->set('debugLayoutLines', false);
        $options->set('debugLayoutBlocks', false);
        $options->set('debugLayoutInline', false);
        $options->set('debugLayoutPaddingBox', false);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF
        $dompdf->stream($fileName, array('Attachment' => true));

        mysqli_close($conn);
        exit();
    } catch (Exception $e) {
        // If Dompdf fails, fall back to HTML download
        error_log('Dompdf error: ' . $e->getMessage());
        error_log('Dompdf trace: ' . $e->getTraceAsString());
    }
}

// Fallback: Download as HTML (can be printed to PDF)
$htmlFileName = str_replace('.pdf', '.html', $fileName);
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $htmlFileName . '"');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

echo $html;

mysqli_close($conn);
exit();
?>
