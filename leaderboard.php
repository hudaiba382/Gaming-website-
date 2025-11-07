<?php
include 'db/db.php';

$result = $conn->query("SELECT * FROM leaderboard ORDER BY kills DESC, rank ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Free Fire Leaderboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at center, #1c1c1c, #0d0d0d);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        h2 {
            margin-top: 30px;
            font-size: 36px;
            color: #00ffd5;
            text-shadow: 0 0 10px #00ffd5, 0 0 20px #00ffd5;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background-color: #1f1f1f;
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background-color: #00ffd5;
            color: #000;
        }

        thead th {
            padding: 15px;
            font-size: 18px;
            text-transform: uppercase;
        }

        tbody tr {
            transition: background 0.3s;
        }

        tbody tr:hover {
            background-color: rgba(0, 255, 213, 0.1);
        }

        td {
            padding: 15px;
            text-align: center;
            font-size: 16px;
            border-bottom: 1px solid #333;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tbody tr {
                margin-bottom: 20px;
                border: 1px solid #333;
                border-radius: 10px;
                padding: 10px;
            }

            td {
                text-align: left;
                padding: 10px 20px;
                font-size: 14px;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                font-weight: bold;
                color: #00ffd5;
                text-transform: uppercase;
            }
        }
    </style>
</head>
<body>

    <h2><i class="fas fa-trophy"></i> Free Fire Leaderboard</h2>

    <table>
        <thead>
            <tr>
                <th>Player</th>
                <th>Kills</th>
                <th>Level</th>
                <th>Region</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td data-label="Player"><?= htmlspecialchars($row['player_name']) ?></td>
                <td data-label="Kills"><?= htmlspecialchars($row['kills']) ?></td>
                <td data-label="Level"><?= htmlspecialchars($row['level']) ?></td>
                <td data-label="Region"><?= htmlspecialchars($row['region']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
