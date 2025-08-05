<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lawyer Sign-Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="signup.css">
</head>

<body>

    <?php include('navbar.php') ?>

    <div class="form-wrapper">

        <form class="signup-form" action="lawyer-signup.php" method="POST" enctype="multipart/form-data">
            <h2>Lawyer Sign-Up</h2>

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" placeholder="Full Name" required name="fullname">
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" placeholder="Email" required name="email">
            </div>

            <div class="custom-dropdown">
                <div class="dropdown-header" onclick="toggleDropdown(this)">
                    <span>Select Gender</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <ul class="dropdown-list">
                    <li onclick="selectOption(this)">Male</li>
                    <li onclick="selectOption(this)">Female</li>
                    <li onclick="selectOption(this)">Other</li>
                </ul>
                <input type="hidden" name="gender" required>
            </div>

            <div class="input-group">
                <i class="fas fa-location-dot"></i>
                <input type="text" placeholder="City" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Password" required name="pass">
            </div>

            <div class="custom-dropdown">
                <div class="dropdown-header" onclick="toggleDropdown(this)">
                    <span>Select Speciality</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <ul class="dropdown-list">
                    <li onclick="selectOption(this)">Criminal Law</li>
                    <li onclick="selectOption(this)">Civil Law</li>
                    <li onclick="selectOption(this)">Family Law</li>
                    <li onclick="selectOption(this)">Corporate Law</li>
                    <li onclick="selectOption(this)">Tax Law</li>
                </ul>
                <input type="hidden" name="speciality" required>
            </div>

            <!-- Experience -->
            <div class="input-group">
                <i class="fas fa-briefcase"></i>
                <input type="number" placeholder="Years of Experience" required name="experience" min="0">
            </div>


            <!-- Profile Picture Upload -->
            <div class="input-group image-upload-wrapper">
                <i class="fas fa-image"></i>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png" required>
            </div>


            <button type="submit" class="submit-btn" name="submit">Sign Up</button>

            <p style="text-align: center; margin-top: 20px; font-size: 14px;">
                Already have an account?
                <a href="lawyer-login.php" style="color: #27548A; text-decoration: none; font-weight: 500;">
                    Login
                </a>
            </p>
        </form>


    </div>

    <?php include('footer.php') ?>

    <script>
        function toggleDropdown(header) {
            const list = header.nextElementSibling;
            const icon = header.querySelector("i");
            list.style.display = list.style.display === "block" ? "none" : "block";
            icon.style.transform = list.style.display === "block" ? "rotate(180deg)" : "rotate(0)";
        }

        function selectOption(li) {
            const dropdown = li.closest(".custom-dropdown");
            const header = dropdown.querySelector(".dropdown-header span");
            const hiddenInput = dropdown.querySelector("input[type='hidden']");
            header.textContent = li.textContent;
            hiddenInput.value = li.textContent;
            dropdown.querySelector(".dropdown-list").style.display = "none";
            dropdown.querySelector("i").style.transform = "rotate(0)";
        }

        // Close dropdown if clicked outside
        document.addEventListener('click', function(e) {
            document.querySelectorAll('.custom-dropdown').forEach(dropdown => {
                if (!dropdown.contains(e.target)) {
                    dropdown.querySelector('.dropdown-list').style.display = 'none';
                    dropdown.querySelector('i').style.transform = 'rotate(0)';
                }
            });
        });

        document.getElementById('photoUpload').addEventListener('change', function() {
            const file = this.files[0];
            document.getElementById('file-name').textContent = file ? file.name : 'No file chosen';
        });
    </script>
</body>

</html>


<?php
include 'dbconnect.php';

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];
    $pass = $_POST['pass'];
    $speciality = $_POST['speciality'];
    $experience = $_POST['experience'];
    $bio = $_POST['bio'];

    // Upload image handling
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    $imgName = $_FILES['photo']['name'];
    $imgTmp = $_FILES['photo']['tmp_name'];
    $imgType = $_FILES['photo']['type'];

    // Check file type
    if (!in_array($imgType, $allowedTypes)) {
        echo "<script>alert('Only JPG, JPEG, and PNG files are allowed.');</script>";
        exit();
    }

    // Prevent file name collision
    $uniqueName = uniqid() . "_" . basename($imgName);
    $targetDir = "uploads/";
    $targetFile = $targetDir . $uniqueName;

    // Move the uploaded file
    if (!move_uploaded_file($imgTmp, $targetFile)) {
        echo "<script>alert('Image upload failed.');</script>";
        exit();
    }

    // Store data in database
    $query = "INSERT INTO lawyers (name, email, gender, city, password, speciality, experience, bio, photo)
              VALUES ('$fullname', '$email', '$gender', '$city', '$pass', '$speciality', '$experience', '$bio', '$uniqueName')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Sign-up successful!'); window.location.href = 'lawyer-login.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}
?>
