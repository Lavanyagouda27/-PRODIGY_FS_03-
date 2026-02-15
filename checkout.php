<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Checkout</h2>

<form style="text-align:center;">
<input placeholder="Name" required><br><br>
<input placeholder="Address" required><br><br>
<input placeholder="Phone" required><br><br>
<button onclick="finish()">Place Order</button>
</form>

<script>
function finish(){
localStorage.removeItem("cart");
alert("Order placed successfully!");
window.location="index.php";
}
</script>

</body>
</html>