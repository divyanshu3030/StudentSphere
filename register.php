<?php
$conn = mysqli_connect("sql308.infinityfree.com", "if0_41733062", "a621H7njKViS", "if0_41733062_student_sphere");

if (!$conn) {
    die("Connection failed");
}
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name,email, phone, password)
        VALUES ('$name','$email', '$phone', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registered Successfully 🎉'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
