$(document).ready(function() {
    loadServers();

    $("#refreshBtn").click(function() {
        loadServers();
    });
});

function loadServers() {
    $.ajax({
        url: "/servers/status",
        method: "GET",
        success: function(data) {
            let tableRows = "";

            data.forEach(function(server, index) {

                let rowStyle = "";

                // Now build the row using the rowStyle
                tableRows += `
                    <tr ${rowStyle}>
                        <td>${index + 1}</td>
                        <td>${server.hostname}</td>
                        <td>${server.status}</td>
                        <td>${server.uptime_days}</td>
                        <td>${server.cpu_usage}</td>
                        <td>${server.memory_usage}</td>
                        <td>${server.ip_address}</td>
                        <td>${server.location}</td>
                    </tr>
                `;
            });

            // Destroy old DataTable (avoid re-init bug)
            if ($.fn.DataTable.isDataTable("#serverTable")) {
                $('#serverTable').DataTable().destroy();
            }

            $("#serverTableBody").html(tableRows);

            // Rendering of table DataTable
            $('#serverTable').DataTable();
        }
    });
}