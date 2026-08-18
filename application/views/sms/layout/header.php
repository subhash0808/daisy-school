<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo html_escape($sms_title ?? 'SMS v1'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f6f7fb; }
        .sms-sidebar { min-height: 100vh; background: #0b1f3a; }
        .sms-sidebar a { color: rgba(255,255,255,.85); text-decoration: none; }
        .sms-sidebar a.active, .sms-sidebar a:hover { color: #fff; }
        .sms-card { border: 0; box-shadow: 0 6px 18px rgba(0,0,0,.06); }
    </style>
</head>
<body>

