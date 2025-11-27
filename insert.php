<?php
    include_once 'function.php';

    $insertData = new DB_con();
    if (isset($_POST['insert'])) {
        $fname = $_POST['firstname'];
        $lname = $_POST['lastname'];
        $email = $_POST['email'];
        $phone = $_POST['phonenumber'];
        $address = $_POST['address'];

        $sql = $insertData->insert($fname, $lname, $email, $phone, $address);

        if ($sql) {
            echo "<script>alert('Data Inserted Successfully');</script>";
            echo "<script>window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Something went wrong');</script>";
            echo "<script>window.location.href='index.php';</script>";

        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <a href="index.php" class="btn btn-primary mt-3">Go back</a></a>    <hr>
<h1 class="mt-5">Insert Page</h1>
    
    <hr>

    <!-- ฟอร์มที่ถูกต้อง -->
    <form action="" method="post">

        <div class="mb-3">
            <label class="form-label">Firstname</label>
            <input type="text" class="form-control" name="firstname" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lastname</label>
            <input type="text" class="form-control" name="lastname" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="text" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" class="form-control" name="phonenumber" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" name="insert" class="btn btn-success">Submit</button>

    </form>
</div>

</body>
</html>
