<?php
include 'db.php';

// Fetch pets with types, breeds, and adoption info
$sql = "SELECT p.id AS pet_id, 
               p.name AS pet_name, 
               t.name AS pet_type, 
               b.name AS pet_breed, 
               p.license_fee, 
               DATE_FORMAT(p.arrival_date, '%M %d, %Y') AS arrival_date, 
               CONCAT(IFNULL(pa.owner_first_name, ''), ' ', IFNULL(pa.owner_last_name, ''), ' ', IFNULL(pa.owner_middle_name, '')) AS owner_full_name, 
               DATE_FORMAT(pa.adoption_date, '%M %d, %Y') AS adoption_date 
        FROM pets p 
        INNER JOIN pet_types t ON t.id = p.type 
        INNER JOIN pet_breeds b ON b.id = p.breed 
        LEFT JOIN pet_adoptions pa ON pa.pet_id = p.id 
        ORDER BY t.name, b.name, p.name";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pet Adoption Center</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 200px;
            background-color: #333;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin: 10px 0;
            padding: 8px;
            background-color: #444;
        }
        .sidebar a:hover {
            background-color: #666;
        }
        .main {
            margin-left: 220px;
            padding: 20px;
            width: calc(100% - 220px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #444;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        td, th {
            padding: 10px;
            border: 1px solid #ccc;
        }
        .footer {
            margin-top: 40px;
            font-size: 14px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Navigation</h2>
    <a href="index.php">Home</a>
    <a href="manage_pets.php">Manage Pets</a>
</div>

<div class="main">
    <h1>Pet Adoption Center</h1>

    <table>
        <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Breed</th>
            <th>License Fee</th>
            <th>Arrival Date</th>
            <th>Owner</th>
            <th>Adoption Date</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['pet_name']) ?></td>
                    <td><?= htmlspecialchars($row['pet_type']) ?></td>
                    <td><?= htmlspecialchars($row['pet_breed']) ?></td>
                    <td>$<?= number_format($row['license_fee'], 2) ?></td>
                    <td><?= $row['arrival_date'] ?></td>
                    <td><?= htmlspecialchars(trim($row['owner_full_name'])) ?></td>
                    <td><?= $row['adoption_date'] ?? '—' ?></td>
                    <td><a href="edit_pet.php?id=<?= $row['pet_id'] ?>">Edit</a></td>
                    <td><a href="delete_pet.php?id=<?= $row['pet_id'] ?>" onclick="return confirm('Are you sure you want to delete this pet?')">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9">No pets found.</td></tr>
        <?php endif; ?>
    </table>

    <div class="footer">
        Shahmeer Razi - shahmeer@example.com
    </div>
</div>

</body>
</html>
