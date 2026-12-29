
<?php

session_start();

require_once "database.php";

// Check whether student is logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

// Retrieve logged-in student information
$sql = "SELECT * FROM students WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $_SESSION["student_id"]
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether student still exists
if (!$student) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background: #12345a;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 40px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
        }

        .main {
            flex: 1;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #12345a;
        }

        .profile {
            background: white;
            padding: 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .profile img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-placeholder {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #dbeafe;
            display: grid;
            place-items: center;
            font-size: 35px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .card h3 {
            color: #64748b;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .card p {
            color: #12345a;
            font-size: 20px;
            font-weight: bold;
        }

        .details {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .details h2 {
            margin-bottom: 20px;
            color: #12345a;
        }

        .details p {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .logout {
            background: #dc2626;
            margin-top: 35px;
            text-align: center;
        }

        .logout:hover {
            background: #b91c1c !important;
        }

        @media (max-width: 650px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <h2>Student Portal</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="edit_profile.php">Edit Profile</a>

        <a href="#profile">My Profile</a>
        <a href="#academic">Academic Details</a>
        <a href="logout.php" class="logout">Logout</a>

    </aside>

    <main class="main">

        <header class="header">
            <h1>Dashboard</h1>

            <p>
                Welcome,
                <?= htmlspecialchars($student["name"]) ?>
            </p>
        </header>

        <section class="profile" id="profile">

            <?php if (!empty($student["photo"])): ?>

                <img
                    src="uploads/<?= htmlspecialchars($student["photo"]) ?>"
                    alt="Student photo"
                >

            <?php else: ?>

                <div class="profile-placeholder">👤</div>

            <?php endif; ?>

            <div>
                <h2>
                    <?= htmlspecialchars($student["name"]) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($student["email"]) ?>
                </p>

                <p>
                    Student ID: <?= (int)$student["id"] ?>
                </p>
            </div>

        </section>

        <section class="cards" id="academic">

            <div class="card">
                <h3>Department</h3>
                <p>
                    <?= htmlspecialchars($student["department"]) ?>
                </p>
            </div>

            <div class="card">
                <h3>Academic Year</h3>
                <p>
                    <?= htmlspecialchars($student["academic_year"] ?? "N/A") ?>
                </p>
            </div>

            <div class="card">
                <h3>Phone Number</h3>
                <p>
                    <?= htmlspecialchars($student["phone"] ?? "N/A") ?>
                </p>
            </div>

        </section>

        <section class="details">

            <h2>Personal Information</h2>

            <p>
                <strong>Full Name:</strong>
                <?= htmlspecialchars($student["name"]) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= htmlspecialchars($student["email"]) ?>
            </p>

            <p>
                <strong>Phone:</strong>
                <?= htmlspecialchars($student["phone"] ?? "N/A") ?>
            </p>

            <p>
                <strong>Age:</strong>
                <?= htmlspecialchars((string)($student["age"] ?? "N/A")) ?>
            </p>

            <p>
                <strong>Gender:</strong>
                <?= htmlspecialchars($student["gender"] ?? "N/A") ?>
            </p>

            <p>
                <strong>Address:</strong>
                <?= htmlspecialchars($student["address"] ?? "N/A") ?>
            </p>

        </section>

    </main>

</body>
</html>
