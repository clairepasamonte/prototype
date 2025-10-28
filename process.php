<?php
include 'connect.php';

//login process
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $emaill = $_POST['email'];
    $password = $_POST['password'];

    header(header: 'Location: try.php');

     $query = "INSERT INTO prototype (username) VALUES ('$username')";
     $result = mysqli_query($connect, $query);

     $query = "INSERT INTO prototype (email) VALUES ('$email')";
     $result = mysqli_query($connect, $query);

     $query = "INSERT INTO prototype (password) VALUES ('$password')";
     $result = mysqli_query($connect, $query);

     header("Location: index.php");
     exit();
}
?>

// if (isset($_POST['update'])) {
//     $existing_full_name = ($_POST['existing_full_name']);
//     $new_full_name = ($_POST['full_name']);

//     $query = "UPDATE example_table SET full_name='$new_full_name' WHERE full_name='$existing_full_name'";
//     $result = mysqli_query($conn, $query);

//     header("Location: index.php");
//     exit();
// }

// if (isset($_POST['delete'])) {
//     $full_name = ($_POST['full_name']);

//     $query = "DELETE FROM example_table WHERE full_name='$full_name'";
//     $result = mysqli_query($conn, $query);

//     header("Location: index.php");
//     exit();
// }
