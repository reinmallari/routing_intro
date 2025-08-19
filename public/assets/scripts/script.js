$(document).ready(function() {
  $("#withdrawBtn").click(function() {
    withdraw();
  });

});

function withdraw() {
  var amount = parseInt($("#amount").val());
  var outputDiv = $("#output");
  outputDiv.html("").hide();

  if (isNaN(amount) || amount <= 0 || amount % 100 !== 0) {
    outputDiv.html("<p class='text-danger'>Please enter a valid amount (multiples of 100).</p>").fadeIn();
    return;
  }

  var bills = [1000, 500, 200, 100];
  var remainingAmount = amount;
  var resultText = `<p class='fw-bold'>₱${amount} can be withdrawn as:</p><ul>`;

  for (var i = 0; i < bills.length; i++) {
    var count = Math.floor(remainingAmount / bills[i]);
    if (count > 0) {
      resultText += `<li>${count} bill${count > 1 ? "s" : ""} of ₱${bills[i]}</li>`;
      remainingAmount -= count * bills[i];
    }
  }

  resultText += "</ul>";
  outputDiv.html(resultText).fadeIn();
}
