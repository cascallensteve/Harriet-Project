<?php
require '../includes/db.php'; // Your PDO connection

$query = "SELECT unit_id, unit_code, unit_name, lecturer_name, semester FROM on_offer_units ORDER BY unit_id DESC";
$stmt = $conn->query($query);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>MAWEGO TEACHER TRAINING COLEDGE - Units on Offer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f9f9f9;
            color: #333;
            position: relative;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #004080;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
            color: #004080;
        }
        .header p {
            margin: 5px 0;
            font-size: 16px;
            color: #555;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0, 0, 0, 0.1);
            z-index: -1;
            pointer-events: none;
        }
        h2 {
            text-align: center;
            color: #004080;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #004080;
        }
        th, td {
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #cce6ff;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <!-- Watermark -->
    <div class="watermark">MAWEGO</div>
    
    <!-- School Header -->
    <div class="header">
        <h1>MAWEGO TEACHER TRAINING COLEDGE</h1>
        <p>Address: BOX 289-40222 OYUGIS</p>
        <p>Contact: To Serve the Community</p>
    </div>
    
    <!-- Units Table -->
    <h2>Units on Offer</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Unit Code</th>
                <th>Unit Name</th>
                <th>Lecturer</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($units as $unit): ?>
            <tr>
                <td><?= htmlspecialchars($unit['unit_id']) ?></td>
                <td><?= htmlspecialchars($unit['unit_code']) ?></td>
                <td><?= htmlspecialchars($unit['unit_name']) ?></td>
                <td><?= htmlspecialchars($unit['lecturer_name']) ?></td>
                <td><?= htmlspecialchars($unit['semester']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- Footer -->
    <div class="footer">
        <p>&copy; <?= date("Y") ?> MAWEGO TEACHER TRAINING COLEDGE. All rights reserved.</p>
        <p>Designed for excellence in education.</p>
    </div>
</body>
</html>
