# PHP & PDO Quick Reference for Small Web Apps

A practical, copy-pasteable cheat sheet covering the core pieces of a small PHP web application: folder layout, forms, superglobals, PDO database operations, sessions, and essential security rules.

---

## 1. Minimal Project Structure

Keep your database connection and helper functions separate from your pages so you don't repeat yourself.

```text
my-app/
├── db.php          # Single PDO connection file
├── index.php       # Home / list items
├── create.php      # Form + logic to add an item
├── edit.php        # Form + logic to update an item
└── delete.php      # Script to delete an item
```

---

## 2. Database Connection (`db.php`)

Create the `$pdo` object once and `require` it at the top of any page that needs the database.

```php
<?php
$host    = 'localhost';
$db      = 'my_app';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw clear errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

$pdo = new PDO($dsn, $user, $pass, $options);
```

---

## 3. Handling HTML Forms (`GET` vs. `POST`)

* Use **`GET`** for reading/filtering data (e.g., search bars, pagination, `?id=5`). Data appears in the URL.
* Use **`POST`** for changing data (e.g., creating, updating, deleting records, logins).

### Basic Form Setup
```html
<form action="create.php" method="POST">
    <label>
        Name:
        <input type="text" name="username" required>
    </label>

    <!-- Use [] on the name attribute to receive multiple values as an array -->
    <label><input type="checkbox" name="hobbies[]" value="reading"> Reading</label>
    <label><input type="checkbox" name="hobbies[]" value="coding"> Coding</label>

    <button type="submit">Save</button>
</form>
```

> **Tip on `enctype`:** Only add `enctype="multipart/form-data"` to `<form>` when uploading files (`<input type="file">`).

### Processing a Form Submission (Post/Redirect/Get Pattern)
Always redirect after a successful `POST` so refreshing the browser doesn't resubmit the form.

```php
<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $hobbies  = $_POST['hobbies'] ?? []; // Array of checked values (or empty array)

    if ($username !== '') {
        // Save to database here...

        // Redirect after POST
        header('Location: index.php');
        exit;
    }
}
```

---

## 4. PDO CRUD Cheat Sheet

Always follow the 2-step rule: **`prepare()`** with `:placeholders`, then **`execute()`** with an array of values.

### Create (`INSERT`)
```php
$stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (:username, :email)");
$stmt->execute([
    'username' => $username,
    'email'    => $email,
]);

// Optional: get the auto-increment ID of the newly created row
$newId = $pdo->lastInsertId();
```

### Read One Row (`SELECT` + `fetch`)
```php
$stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = :id");
$stmt->execute(['id' => $_GET['id'] ?? 0]);

$user = $stmt->fetch(); // Returns associative array, or false if not found

if (!$user) {
    exit('User not found.');
}
```

### Read Multiple Rows (`SELECT` + `fetchAll`)
```php
$stmt = $pdo->query("SELECT id, username, email FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(); // Returns an array of rows (empty array if none)
```

### Update (`UPDATE`)
```php
$stmt = $pdo->prepare("UPDATE users SET username = :username WHERE id = :id");
$stmt->execute([
    'username' => $newUsername,
    'id'       => $userId,
]);
```

### Delete (`DELETE`)
```php
$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute(['id' => $userId]);
```

---

## 5. Rendering Data Safely in HTML

Always escape user-supplied data with `htmlspecialchars()` when echoing it into HTML to prevent Cross-Site Scripting (XSS).

```php
<?php
// Small helper function you can put in db.php or helpers.php
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<ul>
    <?php foreach ($users as $user): ?>
        <li><?= e($user['username']) ?> (<?= e($user['email']) ?>)</li>
    <?php endforeach; ?>
</ul>
```

---

## 6. Sessions & Flash Messages

Call `session_start()` at the very top of your PHP file (before any HTML output) whenever you need to remember data across pages (such as login state or a one-time status message).

```php
<?php
session_start();

// Set a one-time "flash" message before redirecting
$_SESSION['flash'] = 'User saved successfully!';
header('Location: index.php');
exit;
```

```php
<?php
// On index.php: display and immediately clear the flash message
session_start();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<?php if ($flash): ?>
    <p><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
```

---

## 7. Quick Security & Debugging Checklist

* **SQL Injection:** Never concatenate variables into SQL strings (`"... WHERE id = $id"`). Always use `prepare()` and `execute()`.
* **XSS:** Always wrap echoed user data in `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
* **Passwords:** Never store plain-text passwords. Use `password_hash($pass, PASSWORD_DEFAULT)` when saving and `password_verify($pass, $hash)` when logging in.
* **Quick Variable Inspection:** When debugging, inspect any variable or array cleanly with:
  ```php
  echo '<pre>';
  var_dump($variable);
  echo '</pre>';
  exit;
  ```
