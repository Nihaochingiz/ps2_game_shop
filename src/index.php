<?php 
include 'includes/header.php'; 
include 'config.php';

// Получаем список игр из базы данных
$stmt = $pdo->query("SELECT * FROM games ORDER BY rating DESC, title");
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1 class="page-title">Top 100 PlayStation 2 Games</h1>
    
    <div class="filters">
        <select id="genre-filter">
            <option value="">All Genres</option>
            <?php
            $genres = $pdo->query("SELECT DISTINCT genre FROM games WHERE genre IS NOT NULL ORDER BY genre");
            while ($genre = $genres->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.htmlspecialchars($genre['genre']).'">'.htmlspecialchars($genre['genre']).'</option>';
            }
            ?>
        </select>
        
        <select id="year-filter">
            <option value="">All Years</option>
            <?php
            $years = $pdo->query("SELECT DISTINCT release_year FROM games WHERE release_year IS NOT NULL ORDER BY release_year DESC");
            while ($year = $years->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.htmlspecialchars($year['release_year']).'">'.htmlspecialchars($year['release_year']).'</option>';
            }
            ?>
        </select>
        
        <button id="reset-filters">Reset Filters</button>
    </div>
    
    <div class="games-list">
        <?php foreach ($games as $game): ?>
            <div class="game-card" data-genre="<?= htmlspecialchars($game['genre']) ?>" data-year="<?= htmlspecialchars($game['release_year']) ?>">
                <div class="game-rating">
                    <?= number_format($game['rating'], 1) ?>
                    <div class="rating-stars" style="--rating: <?= $game['rating'] * 10 ?>%"></div>
                </div>
                <div class="game-info">
                    <h3><?= htmlspecialchars($game['title']) ?></h3>
                    <p class="game-meta">
                        <span class="game-year"><?= htmlspecialchars($game['release_year']) ?></span>
                        <span class="game-genre"><?= htmlspecialchars($game['genre']) ?></span>
                    </p>
                    <p class="game-description"><?= htmlspecialchars($game['description']) ?></p>
                    <div class="game-footer">
                        <div class="price">$<?= number_format($game['price'], 2) ?></div>
                        <button class="add-to-cart" data-id="<?= $game['id'] ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>