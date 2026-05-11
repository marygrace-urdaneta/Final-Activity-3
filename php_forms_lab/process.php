<?php

$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$age = htmlspecialchars(trim($_POST['age']));
$gender = htmlspecialchars($_POST['gender'] ?? "");
$course = htmlspecialchars($_POST['course'] ?? "");
$message = htmlspecialchars(trim($_POST['message']));

$hobbies = $_POST['hobbies'] ?? [];

$errors = [];

if(empty($name)) {
    $errors[] = "Name is required";
}

if(empty($email)) {
    $errors[] = "Email is required";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if(empty($age)) {
    $errors[] = "Age is required";
}
elseif(!is_numeric($age) || $age < 1 || $age > 120) {
    $errors[] = "Invalid age";
}

if(empty($gender)) {
    $errors[] = "Gender is required";
}

if(empty($course)) {
    $errors[] = "Course is required";
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Form Result</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<?php

if(count($errors) > 0){

    echo "<h2>Errors</h2>";

    foreach($errors as $error){
        echo "<div class='error-box'>$error</div>";
    }

    echo "<a href='index.php' class='back-btn'>Go Back</a>";

}else{

    echo "<h2>Registration Successful</h2>";

    echo "Name: $name <br><br>";
    echo "Email: $email <br><br>";
    echo "Age: $age <br><br>";
    echo "Gender: $gender <br><br>";
    echo "Course: $course <br><br>";

    echo "Hobbies: ";

    if(!empty($hobbies)){
        echo implode(", ", $hobbies);
    }

    echo "<br><br>";

    echo "Message: $message";
    echo "<br><br>";
    echo "<a href='index.php' class='back-btn'>Register Again</a>";
}

?>

</div>

</body>
</html>