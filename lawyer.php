<?php
include 'dbconnect.php';

$query = $search = $_GET['search'] ?? '';
$specialty = $_GET['specialty'] ?? '';
$location = $_GET['location'] ?? '';

$query = "SELECT * FROM lawyers WHERE 1=1";

if (!empty($search)) {
    $query .= " AND name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}
if (!empty($specialty)) {
    $query .= " AND specialty = '" . mysqli_real_escape_string($conn, $specialty) . "'";
}
if (!empty($location)) {
    $query .= " AND city LIKE '%" . mysqli_real_escape_string($conn, $location) . "%'";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Our Lawyers</title>
    <link rel="stylesheet" href="lawyer.css"> <!-- your main theme CSS -->
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="signup.css">
</head>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        padding-top: 60px;
        /* Adjust based on your navbar height */
    }
</style>

<body>

    <?php include 'navbar.php'; ?>

    <div class="heading-divider page-content">
        <h2>Our Lawyers</h2>
    </div>

    <form method="GET" class="filter-form" style="
    max-width: 900px;
    margin: 40px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
">



        <!-- Search by Name -->
        <div class="input-group" style="width: 250px;">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search by name..." value="<?= $_GET['search'] ?? '' ?>">
        </div>

        <!-- Specialty Dropdown -->
        <div class="input-group" style="width: 220px;">
            <i class="fas fa-scale-balanced"></i>
            <select name="specialty" style="border: none; outline: none; font-family: inherit; font-size: 1rem; width: 100%;">
                <option value="">All Specialties</option>
                <option value="Criminal Law" <?= ($_GET['specialty'] ?? '') == 'Criminal Law' ? 'selected' : '' ?>>Criminal Law</option>
                <option value="Civil Law" <?= ($_GET['specialty'] ?? '') == 'Civil Law' ? 'selected' : '' ?>>Civil Law</option>
                <option value="Family Law" <?= ($_GET['specialty'] ?? '') == 'Family Law' ? 'selected' : '' ?>>Family Law</option>
                <option value="Corporate Law" <?= ($_GET['specialty'] ?? '') == 'Corporate Law' ? 'selected' : '' ?>>Corporate Law</option>
                <option value="Tax Law" <?= ($_GET['specialty'] ?? '') == 'Tax Law' ? 'selected' : '' ?>>Tax Law</option>
            </select>
        </div>

        <!-- City Input -->
        <div class="input-group" style="width: 220px;">
            <i class="fas fa-location-dot"></i>
            <input type="text" name="location" placeholder="City..." value="<?= $_GET['location'] ?? '' ?>">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn" style="height: 45px; padding: 0 25px; width: 200px;">
            Search
        </button>



    </form>



    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="lawyer-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="lawyer-card">
                    <img src="<?= htmlspecialchars($row['photo']) ?>" alt="Lawyer Photo">
                    <div class="lawyer-info">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p><strong>Specialty:</strong> <?= htmlspecialchars($row['specialty']) ?></p>
                        <p><strong>Experience:</strong> <?= (int)$row['experience'] ?> years</p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($row['city']) ?></p>
                        <a href="lawyer-profile.php?id=<?= (int)$row['id'] ?>" class="lawyer-btn">Show Profile</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center; margin-top: 60px; font-size: 1.1rem;">No lawyers have signed up yet. Please check back later.</p>
    <?php endif; ?>

</body>

</html>