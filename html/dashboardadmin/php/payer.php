<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="text-center my-5">
  <form action="generat_payment.php" method="POST" id="paymentForm">
    <button type="submit" class="btn btn-primary py-2 px-4" id="payButton">
      <i class="bi bi-credit-card" id="payIcon"></i> <span id="payText">Payer</span>
    </button>
  </form>
</div>

<!-- MINI-JS TO HANDLE THE SPINNER -->
<script>
  const paymentForm = document.getElementById('paymentForm');
  const payButton = document.getElementById('payButton');
  const payText = document.getElementById('payText');
  const payIcon = document.getElementById('payIcon');

  paymentForm.addEventListener('submit', function() {
    payButton.disabled = true; // disable button to avoid multiple clicks
    payIcon.className = "spinner-border spinner-border-sm me-2"; // show a small spinner
    payText.innerText = "Processing..."; // change text
  });
</script>


</body>
</html>