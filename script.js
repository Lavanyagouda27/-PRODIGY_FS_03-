let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(id,name,price,image){
    cart.push({id,name,price,image});
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Added to cart!");
}
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Added to cart!");
}

function openCart(){
    window.location="cart.php";
}