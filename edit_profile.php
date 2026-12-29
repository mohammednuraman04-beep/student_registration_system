
<?php

session_start();

require_once "database.php";

// Check whether the student is logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION["student_id"];

$message = "";
$error = "";

// Get current student information
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = :id"
);

$stmt->execute([":id" => $id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Update student information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = $_POST["age"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $department = trim($_POST["department"] ?? "");
    $academicYear = $_POST["academic_year"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $website = trim($_POST["website"] ?? "");

    if (
        $name === "" ||
        $email === "" ||
        $department === ""
    ) {
        $error = "Please complete all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Check whether another student uses this email
        $check = $conn->prepare(
            "SELECT id FROM students
             WHERE email = :email AND id != :id"
        );

        $check->execute([
            ":email" => $email,
            ":id" => $id
        ]);

        if ($check->fetch()) {

            $error = "This email is already registered.";

        } else {

            $sql = "UPDATE students SET
                name = :name,
                email = :email,
                phone = :phone,
                age = :age,
                dob = :dob,
                gender = :gender,
                department = :department,
                academic_year = :academic_year,
                address = :address,
                website = :website
                WHERE id = :id";

            $update = $conn->prepare($sql);

            $update->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone,
                ":age" => $age !== "" ? $age : null,
                ":dob" => $dob !== "" ? $dob : null,
                ":gender" => $gender,
                ":department" => $department,
                ":academic_year" => $academicYear,
                ":address" => $address,
                ":website" => $website,
                ":id" => $id
            ]);

            header("Location: edit_profile.php?success=1");
            exit();
        }
    }
}

// Show success message after redirect
if (isset($_GET["success"])) {
    $message = "Profile updated successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student Profile</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #12345a;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        textarea {
            resize: vertical;
        }

        button {
            margin-top: 25px;
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #12345a;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Edit My Profile</h1>

    <?php if ($message !== ""): ?>
        <p class="success">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($student["name"]) ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($student["email"]) ?>"
            required
        >

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($student["phone"] ?? "") ?>"
        >

        <label>Age</label>
        <input
            type="number"
            name="age"
            value="<?= htmlspecialchars((string)($student["age"] ?? "")) ?>"
        >

        <label>Date of Birth</label>
        <input
            type="date"
            name="dob"
            value="<?= htmlspecialchars($student["dob"] ?? "") ?>"
        >

        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>

            <option value="Male"
                <?= ($student["gender"] ?? "") === "Male" ? "selected" : "" ?>>
                Male
            </option>

            <option value="Female"
                <?= ($student["gender"] ?? "") === "Female" ? "selected" : "" ?>>
                Female
            </option>
        </select>

        <label>Department</label>
        <input
            type="text"
            name="department"
            value="<?= htmlspecialchars($student["department"]) ?>"
            required
        >

        <label>Academic Year</label>
        <input
            type="text"
            name="academic_year"
            value="<?= htmlspecialchars($student["academic_year"] ?? "") ?>"
        >

        <label>Address</label>
        <textarea name="address" rows="3"><?= htmlspecialchars($student["address"] ?? "") ?></textarea>

        <label>Website</label>
        <input
            type="url"
            name="website"
            value="<?= htmlspecialchars($student["website"] ?? "") ?>"
        >

        <button type="submit">Save Changes</button>

    </form>

    <a class="back" href="dashboard.php">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
