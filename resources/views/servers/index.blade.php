<!DOCTYPE html>
<html>
<head>
    <title>Server Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('assets/style/app.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/scripts/script.js') }}"></script>
</head>
<body class="p-4">

    <h2 class="mb-3">Server Status Dashboard</h2>
    <div id="server-summary" class="mb-3 fw-bold"></div>
    <button id="refreshBtn" class="btn btn-primary mb-3">Refresh Status</button>
    <h5 id="counter" style="color:#ed1c25"></h5>
    <table id="serverTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hostname</th>
                <th>Status</th>
                <th>Uptime (days)</th>
                <th>CPU Usage (%)</th>
                <th>Memory Usage (%)</th>
                <th>IP Address</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody id="serverTableBody"></tbody>
    </table>
</body>
</html>
