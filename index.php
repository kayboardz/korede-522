<?php
include "db.php";

$sql = "SELECT * FROM books_set";
$result = $db->query($sql);
$books = $result->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Information Retrieval System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Book Information Retrieval System</h1>

        <p class="welcome">
            Welcome! Browse through the available books in our database.
        </p>

        <table>

            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Copies</th>
            </tr>

            <?php foreach ($books as $book) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($book['Title']); ?></td>

                    <td><?php echo htmlspecialchars($book['Author']); ?></td>

                    <td><?php echo htmlspecialchars($book['Category']); ?></td>

                    <td><?php echo htmlspecialchars($book['Copies']); ?></td>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>
