<?php
session_start();
include 'db/db.php';

// Fetch all characters
$sql = "SELECT * FROM characters";
$result = $conn->query($sql);

// Store all results in array for JS filtering
$characters = [];
while ($row = $result->fetch_assoc()) {
    $characters[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Characters - Free Fire Fan Site</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at center, #1c1c1c, #0d0d0d);
            color: #fff;
       font-family: 'Orbitron', sans-serif;
            margin: 0;
            padding: 0;
       
        }

        h2 {
                 color: #00ffd5;
            text-shadow: 0 0 10px #00ffd5, 0 0 20px #00ffd5;
       
        }

        .search-box {
            max-width: 400px;
            margin: 30px auto 50px;
            position: relative;
        }

        .search-box input {
            padding: 10px 20px 10px 45px;
            border-radius: 50px;
            border: none;
            width: 100%;
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.3);
            outline: none;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #ffc107;
            font-size: 18px;
        }

        .character-card {
            border: 2px solid transparent;
            transition: transform 0.3s ease, border 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
             box-shadow: 0 0 20px rgba(0, 255, 213, 0.2);
                 }

        .character-card:hover {
            transform: translateY(-10px);
            border: 2px solid #00ffd5;
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.2);
        }

        .character-card img {
            height: 220px;
            object-fit: cover;
             box-shadow: 0 0 20px rgba(0, 255, 213, 0.2);
        }

        .character-card .card-body {
            padding: 1rem;
            background: linear-gradient(135deg, #ffffff, #eaeaea);
            color: #212529;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .card-text {
            font-size: 0.95rem;
        }

        footer {
            background-color: #2c2c2c;
        }

        .no-result {
            text-align: center;
            margin-top: 50px;
            font-size: 18px;
            color: #bbb;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="container text-center mt-5">
    <h2>🎮 Free Fire Characters</h2>

    <!-- Search -->
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search by name or ability..." onkeyup="filterCards()">
    </div>
</div>

<!-- Characters Grid -->
<div class="container">
    <div class="row" id="characterGrid">
        <?php foreach ($characters as $char): ?>
            <div class="col-md-4 col-lg-3 mb-4 character-item" data-name="<?= strtolower($char['name']) ?>" data-ability="<?= strtolower($char['ability']) ?>">
                <div class="card character-card">
                    <img src="assets/images/<?= htmlspecialchars($char['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($char['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($char['name']) ?></h5>
                        <p class="card-text"><strong>Ability:</strong> <?= htmlspecialchars($char['ability']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- No result message -->
    <div class="no-result d-none" id="noResultMsg">No matching character found.</div>
</div>

<!-- Footer -->
<footer class="text-white text-center py-3 mt-5">
    &copy; <?= date("Y") ?> Free Fire Fan Website. All rights reserved.
</footer>

<!-- FontAwesome & JS -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script>
function filterCards() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('.character-item');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        const ability = card.getAttribute('data-ability');
        if (name.includes(input) || ability.includes(input)) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('noResultMsg').classList.toggle('d-none', visibleCount > 0);
}
</script>

</body>
</html>
