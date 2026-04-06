function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    
    // Fix existing cart data if it lacks quantity
    cart = cart.map(item => {
        if (!item.quantity) item.quantity = 1;
        return item;
    });

    let existingItem = cart.find(item => item.name === name);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ name: name, price: price, quantity: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Added " + name + " to Cart!");
}

function addToWishlist(name) {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    if (!wishlist.includes(name)) {
        wishlist.push(name);
        localStorage.setItem("wishlist", JSON.stringify(wishlist));
        alert("Added to Wishlist");
    } else {
        alert("Already in Wishlist");
    }
}