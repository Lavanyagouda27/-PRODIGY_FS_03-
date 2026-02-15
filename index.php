<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Local Store</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>🛒 Local Store</h1>
<button onclick="openCart()">Cart 🛍️</button>
</header>

<div class="products">
<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()){
?>
<div class="card">
<img src="<?= $row['image']; ?>">
<h3><?= $row['name']; ?></h3>
<p><?= $row['description']; ?></p>
<h4>₹<?= $row['price']; ?></h4>
<button onclick="addToCart(
<?= $row['id']; ?>,
'<?= $row['name']; ?>',
<?= $row['price']; ?>,
'<?= $row['image']; ?>'
)">
Add to Cart
</button>
</div>
<?php } ?>
</div>

<script src="script.js"></script>
</body>
</html>