<?php
    include 'db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $title = $_POST['title'];
        $author = $_POST['author'];
        $category = $_POST['category'];
        $quantity = $_POST['quantity'];

        $sql = "INSERT INTO books (title, author, category, quantity)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $title, $author, $category, $quantity);

        if (mysqli_stmt_execute($stmt)) {
            echo "Book added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }
?>
