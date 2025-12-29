<?php
include 'db.php';
$category = $_GET['category'];
$result = mysqli_query($conn,"SELECT * FROM books WHERE category='$category'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Search Results</h2>
<table>
<tr>
<th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Quantity</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['book_id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['quantity']; ?></td>
</tr>
<?php } ?>
</table>
<a href="index.html">Back</a>
</body>
</html>