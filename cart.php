<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">🛒 Shopping Cart</h2>
<div id="cartItems"></div>

<center>
<a href="checkout.php">
<button>Proceed to Checkout</button>
</a>
</center>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let html="";
let total=0;

cart.forEach(item=>{
    html += `
<div style="display:flex;align-items:center;gap:10px;margin:10px;">
    <img src="${item.image}" width="60" height="60"
         style="border-radius:8px;">
    <div>
        <p>${item.name}</p>
        <p>₹${item.price}</p>
    </div>
</div>
`;
    total += Number(item.price);
});

html += <h3>Total: ₹${total}</h3>;
document.getElementById("cartItems").innerHTML = html;
</script>

</body>
</html>