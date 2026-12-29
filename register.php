
<?php

require_once "database.php";
// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request method.");
}

// Receive personal information
$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$phone = trim($_POST["phone"] ?? "");
$age = $_POST["age"] ?? null;
$dob = $_POST["dob"] ?? null;
$gender = $_POST["gender"] ?? null;

// Receive academic information
$department = $_POST["department"] ?? "";
$year = $_POST["year"] ?? null;
$skills = $_POST["skills"] ?? [];

// Receive additional information
$address = trim($_POST["address"] ?? "");
$website = trim($_POST["website"] ?? "");
$color = $_POST["color"] ?? null;
$time = $_POST["time"] ?? null;
$month = $_POST["month"] ?? null;
$week = $_POST["week"] ?? null;
$skillLevel = $_POST["skill_level"] ?? null;
$search = trim($_POST["search"] ?? "");
$formType = $_POST["form_type"] ?? "";

// Check required fields
if (
    $fullname === "" ||
    $email === "" ||
    $password === "" ||
    $phone === "" ||
    $department === "" ||
    !isset($_POST["terms"])
) {
    exit("Please complete all required fields.");
}

// Hash password
$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Convert skills array into JSON
$skillsData = json_encode($skills);

// Handle photograph upload
$photoName = null;

if (
    isset($_FILES["photo"]) &&
    $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
        exit("Photo upload failed.");
    }

    if ($_FILES["photo"]["size"] > 2 * 1024 * 1024) {
        exit("Photo must not exceed 2 MB.");
    }

    // Check actual image type
    $imageInfo = getimagesize($_FILES["photo"]["tmp_name"]);

    if ($imageInfo === false) {
        exit("Please upload a valid image.");
    }

    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $mimeType = $imageInfo["mime"];

    if (!isset($allowedTypes[$mimeType])) {
        exit("Only JPG, PNG and WEBP images are allowed.");
    }

    $photoName = bin2hex(random_bytes(16))
        . "." . $allowedTypes[$mimeType];

    $destination = __DIR__ . "/uploads/" . $photoName;

    if (!move_uploaded_file(
        $_FILES["photo"]["tmp_name"],
        $destination
    )) {
        exit("Unable to save photograph.");
    }
}

// Insert information into MySQL
try {

    $sql = "INSERT INTO students (
        name,
        email,
        password,
        phone,
        department,
        age,
        dob,
        gender,
        academic_year,
        skills,
        address,
        photo,
        website,
        favorite_color,
        preferred_time,
        registration_month,
        registration_week,
        skill_level,
        search_term,
        form_type,
        terms_accepted
    ) VALUES (
        :name,
        :email,
        :password,
        :phone,
        :department,
        :age,
        :dob,
        :gender,
        :academic_year,
        :skills,
        :address,
        :photo,
        :website,
        :favorite_color,
        :preferred_time,
        :registration_month,
        :registration_week,
        :skill_level,
        :search_term,
        :form_type,
        :terms_accepted
    )";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $fullname,
        ":email" => $email,
        ":password" => $hashedPassword,
        ":phone" => $phone,
        ":department" => $department,
        ":age" => $age !== "" ? $age : null,
        ":dob" => $dob !== "" ? $dob : null,
        ":gender" => $gender,
        ":academic_year" => $year,
        ":skills" => $skillsData,
        ":address" => $address,
        ":photo" => $photoName,
        ":website" => $website,
        ":favorite_color" => $color,
        ":preferred_time" => $time !== "" ? $time : null,
        ":registration_month" => $month,
        ":registration_week" => $week,
        ":skill_level" => $skillLevel !== "" ? $skillLevel : null,
        ":search_term" => $search,
        ":form_type" => $formType,
        ":terms_accepted" => 1
    ]);

    echo "<h1>Registration Successful!</h1>";

    echo "<p>Welcome, "
        . htmlspecialchars($fullname, ENT_QUOTES, "UTF-8")
        . "</p>";

    echo '<a href="index.html">Register another student</a>';

} catch (PDOException $e) {

    if ($photoName !== null) {
        $file = __DIR__ . "/uploads/" . $photoName;

        if (file_exists($file)) {
            unlink($file);
        }
    }

    error_log($e->getMessage());

    echo "Registration failed. Please check your database configuration.";

}

?>
