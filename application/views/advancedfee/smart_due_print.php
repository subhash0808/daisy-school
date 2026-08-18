<?php
$summary       = $dashboard['summary'];
$students      = $dashboard['students'];
$route_summary = $dashboard['route_summary'];

if (!function_exists('smart_due_print_money')) {
    function smart_due_print_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('smart_due_print_reminder')) {
    function smart_due_print_reminder($student)
    {
        if (empty($student['last_reminder'])) {
            return 'Not reminded';
        }

        return date('d-m-Y h:i A', strtotime($student['last_reminder']['created_at']));
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo html_escape($title); ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #17202a;
            margin: 18px;
            font-size: 12px;
        }
        .header {
            border-bottom: 2px solid #17202a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .school {
            font-size: 18px;
            font-weight: 700;
        }
        .muted {
            color: #66727f;
            font-size: 11px;
        }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary td {
            border: 1px solid #dfe5eb;
            padding: 8px;
            width: 16.66%;
        }
        .summary .label {
            color: #66727f;
            font-size: 10px;
            text-transform: uppercase;
        }
        .summary .value {
            font-size: 15px;
            font-weight: 700;
            margin-top: 4px;
        }
        table.list {
            width: 100%;
            border-collapse: collapse;
        }
        table.list th,
        table.list td {
            border: 1px solid #cfd7df;
            padding: 6px;
            vertical-align: top;
        }
        table.list th {
            background: #edf1f5;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .section-title {
            font-weight: 700;
            margin: 14px 0 6px;
        }
        @media print {
            body {
                margin: 10mm;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Print</button>
    <div class="header">
        <div class="school"><?php echo html_escape($sch_setting->name); ?></div>
        <div>Smart Fee + Transport Due</div>
        <div class="muted">Generated on <?php echo html_escape($generated_on); ?></div>
    </div>

    <table class="summary">
        <tr>
            <td><div class="label">Total Due</div><div class="value"><?php echo smart_due_print_money($summary['total_due'], $currency_symbol); ?></div></td>
            <td><div class="label">Transport Due</div><div class="value"><?php echo smart_due_print_money($summary['transport_due'], $currency_symbol); ?></div></td>
            <td><div class="label">Fee Due</div><div class="value"><?php echo smart_due_print_money($summary['fee_due'], $currency_symbol); ?></div></td>
            <td><div class="label">31+ Days</div><div class="value"><?php echo $summary['age_31_plus_count']; ?></div></td>
            <td><div class="label">Missing Route/Bus</div><div class="value"><?php echo $summary['missing_transport']; ?></div></td>
            <td><div class="label">Reminded Today</div><div class="value"><?php echo $summary['reminders_today']; ?></div></td>
        </tr>
    </table>

    <div class="section-title">Student Action Queue</div>
    <table class="list">
        <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Phone</th>
                <th>Route / Bus</th>
                <th class="text-right">Fee Due</th>
                <th class="text-right">Transport Due</th>
                <th class="text-right">Total Due</th>
                <th>Aging</th>
                <th>Last Reminder</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student) { ?>
                <tr>
                    <td>
                        <b><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></b><br>
                        <span class="muted">Adm: <?php echo html_escape($student['admission_no']); ?></span>
                    </td>
                    <td><?php echo html_escape($student['class'] . ' - ' . $student['section']); ?></td>
                    <td><?php echo html_escape(!empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone']); ?></td>
                    <td>
                        <?php echo html_escape($student['route_title']); ?><br>
                        <span class="muted"><?php echo !empty($student['vehicle_no']) ? 'Bus: ' . html_escape($student['vehicle_no']) : 'Bus not selected'; ?></span>
                    </td>
                    <td class="text-right"><?php echo smart_due_print_money($student['fee_due'], $currency_symbol); ?></td>
                    <td class="text-right"><?php echo smart_due_print_money($student['transport_due'], $currency_symbol); ?></td>
                    <td class="text-right"><?php echo smart_due_print_money($student['total_due'], $currency_symbol); ?></td>
                    <td><?php echo html_escape($student['aging_label']); ?></td>
                    <td><?php echo smart_due_print_reminder($student); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="section-title">Route Wise Transport</div>
    <table class="list">
        <thead>
            <tr>
                <th>Route</th>
                <th class="text-right">Students</th>
                <th class="text-right">Expected</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Due</th>
                <th class="text-right">Missing Bus</th>
                <th class="text-right">31+ Days</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($route_summary as $route) { ?>
                <tr>
                    <td><?php echo html_escape($route['route_title']); ?></td>
                    <td class="text-right"><?php echo $route['students']; ?></td>
                    <td class="text-right"><?php echo smart_due_print_money($route['expected_transport'], $currency_symbol); ?></td>
                    <td class="text-right"><?php echo smart_due_print_money($route['transport_paid'], $currency_symbol); ?></td>
                    <td class="text-right"><?php echo smart_due_print_money($route['transport_due'], $currency_symbol); ?></td>
                    <td class="text-right"><?php echo $route['missing_bus']; ?></td>
                    <td class="text-right"><?php echo $route['overdue_students']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
