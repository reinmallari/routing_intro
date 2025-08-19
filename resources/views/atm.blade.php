<!DOCTYPE html>
<html>
<head>
    <title>ATM Simulator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container mt-5">

    <h2 class="mb-3">ATM Withdrawal</h2>

    <div class="mb-3">
        <label for="amount" class="form-label">Enter Amount</label>
        <input type="number" id="amount" class="form-control" placeholder="Enter amount (e.g., 1500)">
    </div>

    <button id="withdrawBtn" class="btn btn-primary">Withdraw</button>

    <div id="result" class="mt-4"></div>

<script>
$(document).ready(function(){
    $("#withdrawBtn").click(function(){
        let amount = $("#amount").val();

        $.post("{{ route('atm.withdraw') }}", {
            amount: amount,
            _token: "{{ csrf_token() }}"
        }, function(data){
            let resultDiv = $("#result").empty();

            if(data.error){
                resultDiv.html('<div class="alert alert-danger">'+data.error+'</div>');
            } else {
                let list = "<ul class='list-group'>";
                $.each(data.success, function(i, bill){
                    list += "<li class='list-group-item'>" + bill + "</li>";
                });
                list += "</ul>";
                resultDiv.html(list);
            }
        });
    });
});
</script>

</body>
</html>