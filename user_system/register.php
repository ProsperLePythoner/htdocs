<?php

// ========================================
// 1. DATABASE CONNECTION
// ========================================

require_once __DIR__ . "/db/database.php";

$errors = [];
$success = "";


// ========================================
// 2. PROCESS FORM SUBMISSION
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve submitted information

    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $gender = $_POST["gender"] ?? "";
    $ageInput = $_POST["age"] ?? "";

    $employment = $_POST["employment"] ?? "";
    $incomeInput = $_POST["income"] ?? "";

    $bio = trim($_POST["bio"] ?? "");


    // ========================================
    // 3. SERVER-SIDE VALIDATION
    // ========================================

    // Check full name
    if ($firstName === "" || $lastName === "") {
        $errors[] = "Please enter your full name.";
    }

    // Check email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Check password
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    // Check password confirmation
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    // Check gender
    $allowedGenders = ["Male", "Female"];

    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = "Please select a valid gender.";
    }

    // Check age
    $age = filter_var(
        $ageInput,
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1,
                "max_range" => 120
            ]
        ]
    );

    if ($age === false) {
        $errors[] = "Please enter a valid age.";
    }

    // Check employment status
    $allowedEmployment = ["", "Employed", "Unemployed"];

    if (!in_array($employment, $allowedEmployment, true)) {
        $errors[] = "Invalid employment status.";
    }

    // Check income
    if (
        !is_numeric($incomeInput) ||
        $incomeInput < 0 ||
        $incomeInput > 1000000000
    ) {
        $errors[] = "Please enter a valid income.";
    }

    $income = (float) $incomeInput;


    // ========================================
    // 4. PROCESS HOBBIES
    // ========================================

    $allowedHobbies = [
        "Music",
        "Sports",
        "Travel",
        "Movies"
    ];

    $submittedHobbies = $_POST["hobbies"] ?? [];

    if (!is_array($submittedHobbies)) {
        $submittedHobbies = [];
    }

    $hobbies = array_values(
        array_intersect($submittedHobbies, $allowedHobbies)
    );


    // ========================================
    // 5. PROCESS PROFILE PICTURE
    // ========================================

    $profilePicture = null;
    $savedFilePath = null;

    if (
        isset($_FILES["profile_picture"]) &&
        $_FILES["profile_picture"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES["profile_picture"];

        if ($file["error"] !== UPLOAD_ERR_OK) {

            $errors[] = "Profile picture upload failed.";

        } elseif ($file["size"] > 2 * 1024 * 1024) {

            $errors[] = "Profile picture must not exceed 2 MB.";

        } else {

            // Detect actual file type

            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);

            $mimeType = finfo_file(
                $fileInfo,
                $file["tmp_name"]
            );

            finfo_close($fileInfo);


            // Only allow these image formats

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];


            if (!isset($allowedTypes[$mimeType])) {

                $errors[] = "Only JPG, PNG and WebP images are allowed.";

            } else {

                // Generate a unique filename

                $newFileName = bin2hex(random_bytes(16))
                    . "."
                    . $allowedTypes[$mimeType];

                $uploadDirectory = __DIR__ . "/uploads/";

                $destination = $uploadDirectory . $newFileName;


                if (!is_dir($uploadDirectory)) {

                    $errors[] = "Upload directory is unavailable.";

                } elseif (
                    !move_uploaded_file(
                        $file["tmp_name"],
                        $destination
                    )
                ) {

                    $errors[] = "Could not save the profile picture.";

                } else {

                    $profilePicture = "uploads/" . $newFileName;

                    $savedFilePath = $destination;

                }

            }

        }

    }


    // ========================================
    // 6. SAVE INFORMATION TO MYSQL
    // ========================================

    if (empty($errors)) {

        // Hash the password

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        // Convert hobbies array into JSON

        $hobbiesData = json_encode($hobbies);


        try {

            // Prepare SQL statement

            $sql = "INSERT INTO register (
                first_name,
                last_name,
                email,
                password,
                gender,
                hobbies,
                employment,
                income,
                profile_picture,
                age,
                bio
            ) VALUES (
                :first_name,
                :last_name,
                :email,
                :password,
                :gender,
                :hobbies,
                :employment,
                :income,
                :profile_picture,
                :age,
                :bio
            )";


            $stmt = $pdo->prepare($sql);


            // Execute statement with submitted values

            $stmt->execute([

                ":first_name" => $firstName,
                ":last_name" => $lastName,
                ":email" => $email,
                ":password" => $hashedPassword,
                ":gender" => $gender,
                ":hobbies" => $hobbiesData,
                ":employment" => $employment ?: null,
                ":income" => $income,
                ":profile_picture" => $profilePicture,
                ":age" => $age,
                ":bio" => $bio

            ]);


            $success = "Account created successfully!";


        } catch (PDOException $e) {

            // Remove uploaded file if database insertion failed

            if ($savedFilePath !== null && file_exists($savedFilePath)) {
                unlink($savedFilePath);
            }


            if ($e->getCode() === "23000") {

                $errors[] = "This email address is already registered.";

            } else {

                $errors[] = "Registration failed. Please try again.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account</title>

    <link rel="stylesheet" href="css/styles.css">
    <script src="js/validation.js" defer></script>
</head>

<body class="register-page">

    <main class="register-container">

        <h2 class="form-title">Create Account</h2>

        <!-- PHP Script -->
        <?php if (!empty($errors)): ?>

            <div class="form-message error-message">

                <ul>
                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php echo htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </li>

                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>


        <?php if ($success !== ""): ?>

            <div class="form-message success-message">

                <?php echo htmlspecialchars(
                    $success,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>

            </div>

        <?php endif; ?>


        <form action="register.php" method="POST" enctype="multipart/form-data" class="register-form" novalidate>

            <div class="form-grid">

                <div class="form-group">
                    <label for="first_name">First name</label>
                    <input type="text" id="first_name" name="first_name" novalidate>
                </div>

                <div class="form-group">
                    <label for="last_name">Last name</label>
                    <input type="text" id="last_name" name="last_name" novalidate>
                </div>

                <div class="form-group full-width">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" novalidate>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" novalidate>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" novalidate>
                </div>

                <div class="form-group">
                    <label>Gender</label>

                    <div class="choice-group">
                        <label>
                            <input type="radio" name="gender" value="Male" novalidate>
                            Male
                        </label>

                        <label>
                            <input type="radio" name="gender" value="Female" novalidate>
                            Female
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Hobbies</label>

                    <div class="choice-group">
                        <label>
                            <input type="checkbox" name="hobbies[]" value="Music" novalidate>
                            Music
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Sports" novalidate>
                            Sports
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Travel" novalidate>
                            Travel
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Movies" novalidate>
                            Movies
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="employment">Employment Status</label>

                    <select id="employment" name="employment" novalidate>
                        <option value="Employed">Employed</option>
                        <option value="Unemployed">Unemployed</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="income">Income</label>

                    <input type="range" id="income" name="income" min="0" 
                        max="1000000" step="1000" value="0" novalidate>
                </div>

                <div class="form-group">
                    <label for="profile_picture">Upload Profile Picture</label>

                    <input type="file" id="profile_picture"
                           name="profile_picture" accept="image/*" novalidate>
                </div>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" novalidate>
                </div>

                <div class="form-group full-width">
                    <label for="bio">Bio</label>

                    <textarea id="bio" name="bio" rows="4"></textarea>
                </div>

            </div>

            <button type="submit" class="register-button">
                Create Account
            </button>

        </form>

        <p class="form-footer">
            Already have an account?
            <a href="login.php">Sign in</a>
        </p>

    </main>

</body>
</html>
