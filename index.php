<?php
include 'db.php';


if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM books WHERE book_id = $delete_id";
    mysqli_query($conn, $sql);
    header('Location: index.php');
    exit();
}


$search_category = isset($_GET['category']) ? $_GET['category'] : '';


if($search_category != ''){
    $sql = "SELECT * FROM books WHERE category = '".$search_category."'";
} else {
    $sql = "SELECT * FROM books";
}
$result = mysqli_query($conn, $sql);


$categories_query = "SELECT DISTINCT category FROM books ORDER BY category";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while($row = mysqli_fetch_assoc($categories_result)){
    $categories[] = $row['category'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
</head>
<body>
    <h1>Library Management System</h1>
    
    <h2>Add New Book</h2>
    <?php include 'index.html' ?>
    
    <h2>Search Books by Category</h2>
    <form method="get" action="index.php">
        <label>Category: 
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($search_category == $cat) ? 'selected' : ''; ?>>
                        <?php echo $cat; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Search</button>
        <?php if($search_category != ''): ?>
            <a href="index.php">Clear Filter</a>
        <?php endif; ?>
    </form>
    
    <h2>Books List</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php 
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['book_id']."</td>";
                echo "<td>".$row['title']."</td>";
                echo "<td>".$row['author']."</td>";
                echo "<td>".$row['category']."</td>";
                echo "<td>".$row['quantity']."</td>";
                echo "<td><a href='index.php?delete_id=".$row['book_id']."' onclick='return confirm(\"Are you sure you want to delete this book?\")'>Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No books found</td></tr>";
        }
        ?>
    </table>
</body>
</html>

