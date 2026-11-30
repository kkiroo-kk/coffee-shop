<?php
// الصفحة دي بتستقبل الفورم بس، لو حد فتحها مباشرة نرجّعه للموقع
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html#book");
    exit;
}

$errors = [];

// 1) قراءة البيانات
$name   = trim($_POST["name"] ?? "");
$email  = trim($_POST["email"] ?? "");
$number = trim($_POST["number"] ?? "");

// 2) التحقق
if (empty($name)) {
    $errors[] = "Name is required";
} elseif (mb_strlen($name) > 100) {
    $errors[] = "Name is too long";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email is not valid";
}

if (empty($number)) {
    $errors[] = "Phone number is required";
} elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $number)) {
    $errors[] = "Phone number is not valid";
}

// 3) التخزين في قاعدة البيانات
if (empty($errors)) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        // إعدادات XAMPP الافتراضية: المستخدم root وبدون باسورد
        $conn = new mysqli("localhost", "root", "", "coffee_shop");
        $conn->set_charset("utf8mb4");

        $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $number);
        $stmt->execute();

        $stmt->close();
        $conn->close();

        header("Location: index.html?success=1#book");
        exit;
    } catch (mysqli_sql_exception $e) {
        // للتجربة: شيل التعليق من السطر اللي تحت عشان تشوف سبب الخطأ
        // $errors[] = $e->getMessage();
        $errors[] = "Something went wrong, please try again later";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>booking error | coffee</title>
</head>

<body>
    <section style="text-align:center; padding-top:12rem; color:var(--main-color);">
        <h2 style="font-size:3rem; margin-bottom:2rem;">please fix the following</h2>
        <ul style="font-size:1.8rem; line-height:2.2;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="index.html#book" class="btn" style="margin-top:3rem;">go back</a>
    </section>
</body>

</html>