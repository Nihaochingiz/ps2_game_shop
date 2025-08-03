<?php include 'includes/header.php'; ?>
<?php include 'config.php'; ?>

<div class="container">
    <h1>PS2 Game Shop</h1>
    
    <div class="games-list">
        <?php
        $stmt = $pdo->query("SELECT * FROM games ORDER BY title");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<div class="game-card">';
            echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['title']) . '">';
            echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
            echo '<p>' . htmlspecialchars($row['description']) . '</p>';
            echo '<p>Year: ' . htmlspecialchars($row['release_year']) . '</p>';
            echo '<p class="price">$' . number_format($row['price'], 2) . '</p>';
            echo '<button class="add-to-cart" data-id="' . $row['id'] . '">Add to Cart</button>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>