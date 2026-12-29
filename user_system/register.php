<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account</title>

    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="register-page">

    <main class="register-container">

        <h2 class="form-title">Create Account</h2>

        <form action="register.php" method="POST"
              enctype="multipart/form-data" class="register-form">

            <div class="form-grid">

                <div class="form-group">
                    <label for="first_name">First name</label>
                    <input type="text" id="first_name" name="first_name">
                </div>

                <div class="form-group">
                    <label for="last_name">Last name</label>
                    <input type="text" id="last_name" name="last_name">
                </div>

                <div class="form-group full-width">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password"
                           name="confirm_password">
                </div>

                <div class="form-group">
                    <label>Gender</label>

                    <div class="choice-group">
                        <label>
                            <input type="radio" name="gender" value="Male">
                            Male
                        </label>

                        <label>
                            <input type="radio" name="gender" value="Female">
                            Female
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Hobbies</label>

                    <div class="choice-group">
                        <label>
                            <input type="checkbox" name="hobbies[]" value="Music">
                            Music
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Sports">
                            Sports
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Travel">
                            Travel
                        </label>

                        <label>
                            <input type="checkbox" name="hobbies[]" value="Movies">
                            Movies
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="employment">Employment Status</label>

                    <select id="employment" name="employment">
                        <option value="">Select status</option>
                        <option value="Employed">Employed</option>
                        <option value="Unemployed">Unemployed</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="income">Income</label>

                    <input type="range" id="income" name="income"
                           min="0" max="1000000" step="1000" value="0">
                </div>

                <div class="form-group">
                    <label for="profile_picture">Upload Profile Picture</label>

                    <input type="file" id="profile_picture"
                           name="profile_picture" accept="image/*">
                </div>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age">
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
