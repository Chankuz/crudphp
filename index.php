<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Information Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1 class="mt-5">Information Page</h1>
    <a href="insert.php" class="btn btn-success">Go to Insert</a></a><hr>
    <table id="mytable" class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Address</th>
                <th>Posting Date</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody>
            <?php 
                include_once 'function.php';
                $fetchData = new DB_con();
                $sql = $fetchData->fetchData();

                while($row = mysqli_fetch_array($sql)) {
            ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['firstname']; ?></td>
                <td><?= $row['lastname']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['phonenumber']; ?></td>
                <td><?= $row['address']; ?></td>
                <td><?= $row['postingdate']; ?></td>
                <td><a href="update.php?id=<?= $row['id'];?>" class="btn btn-primary">Edit</a></td>
                <td><a href="delete.php?id=<?= $row['id'];?>" class="btn btn-danger">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
