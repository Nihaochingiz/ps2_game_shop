document.addEventListener('DOMContentLoaded', function() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    updateCartCount();
    
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const gameId = this.getAttribute('data-id');
            addToCart(gameId);
        });
    });
    
    function addToCart(gameId) {
        if (!cart.includes(gameId)) {
            cart.push(gameId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            alert('Game added to cart!');
        } else {
            alert('This game is already in your cart!');
        }
    }
    
    function updateCartCount() {
        document.getElementById('cart-count').textContent = cart.length;
    }
});