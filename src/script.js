document.addEventListener('DOMContentLoaded', function() {
    // Корзина
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    updateCartCount();
    
    // Добавление в корзину
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-to-cart')) {
            const gameId = e.target.getAttribute('data-id');
            addToCart(gameId);
        }
    });
    
    // Фильтрация
    const genreFilter = document.getElementById('genre-filter');
    const yearFilter = document.getElementById('year-filter');
    const resetFilters = document.getElementById('reset-filters');
    
    genreFilter.addEventListener('change', filterGames);
    yearFilter.addEventListener('change', filterGames);
    resetFilters.addEventListener('click', resetAllFilters);
    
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
    
    function filterGames() {
        const selectedGenre = genreFilter.value;
        const selectedYear = yearFilter.value;
        
        document.querySelectorAll('.game-card').forEach(card => {
            const cardGenre = card.getAttribute('data-genre');
            const cardYear = card.getAttribute('data-year');
            
            const genreMatch = !selectedGenre || cardGenre === selectedGenre;
            const yearMatch = !selectedYear || cardYear === selectedYear;
            
            if (genreMatch && yearMatch) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    function resetAllFilters() {
        genreFilter.value = '';
        yearFilter.value = '';
        document.querySelectorAll('.game-card').forEach(card => {
            card.style.display = 'flex';
        });
    }
});

// PS2-style loading animation
const loadingScreen = document.getElementById('loadingScreen');
const progressFill = document.getElementById('progressFill');
const loadingText = document.getElementById('loadingText');

// Simulate loading progress
let progress = 0;
const loadingInterval = setInterval(() => {
    progress += Math.random() * 10;
    if (progress > 100) progress = 100;
    progressFill.style.width = `${progress}%`;
    
    // Update loading text
    if (progress < 30) {
        loadingText.textContent = "Initializing memory card...";
    } else if (progress < 60) {
        loadingText.textContent = "Loading game assets...";
    } else if (progress < 90) {
        loadingText.textContent = "Finalizing data...";
    } else {
        loadingText.textContent = "Ready to play!";
    }
    
    if (progress >= 100) {
        clearInterval(loadingInterval);
        setTimeout(() => {
            loadingScreen.style.opacity = '0';
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 500);
        }, 500);
    }
}, 200);

// Make sure loading screen hides even if something goes wrong
setTimeout(() => {
    if (progress < 100) {
        clearInterval(loadingInterval);
        progressFill.style.width = '100%';
        loadingText.textContent = "Ready to play!";
        setTimeout(() => {
            loadingScreen.style.opacity = '0';
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 500);
        }, 500);
    }
}, 5000);