<?php
include 'dbconnect.php';

if (!isset($_GET['id'])) {
    echo "No lawyer selected.";
    exit();
}

$lawyerId = intval($_GET['id']);
$query = "SELECT * FROM lawyers WHERE id = $lawyerId";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    echo "Lawyer not found.";
    exit();
}

$lawyer = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $lawyer['fullname'] ?> - Lawyer Profile</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 60px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 40px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .profile-container img {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #ccc;
        }

        .profile-details {
            flex: 1;
        }

        .profile-details h2 {
            margin-top: 0;
            color: #27548A;
        }

        .profile-details p {
            margin: 8px 0;
            font-size: 16px;
        }

        .bio {
            margin-top: 20px;
            font-size: 15px;
            line-height: 1.6;
            color: #444;
        }

        .hire-btn {
            margin-top: 25px;
            padding: 12px 25px;
            background-color: #27548A;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .hire-btn:hover {
            background-color: #1e3d6d;
        }
    </style>
</head>

<body>

    <?php include('navbar.php') ?>
    

    <div class="profile-container">
        <?php
        $photo = !empty($lawyer['photo']) ? $lawyer['photo'] : 'default.jpg';
        ?>
        <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="Lawyer Photo">

        <div class="profile-details">
            <h2><?= htmlspecialchars($lawyer['name']) ?></h2>
            <p><strong>Email:</strong> <?= htmlspecialchars($lawyer['email']) ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($lawyer['gender']) ?></p>
            <p><strong>City:</strong> <?= htmlspecialchars($lawyer['city']) ?></p>
            <p><strong>Speciality:</strong> <?= htmlspecialchars($lawyer['specialty']) ?></p>
            <p><strong>Experience:</strong> <?= htmlspecialchars($lawyer['experience']) ?> years</p>

            <div class="bio">
                <strong>Bio:</strong>
                <p><?= nl2br(htmlspecialchars($lawyer['bio'])) ?></p>
            </div>

            <button class="hire-btn">Hire Lawyer</button>
        </div>
    </div>

    <?php include('footer.php') ?>

</body>

</html>