<?php
    include_once 'function.php';
    $updateData = new DB_con();
    if (isset($_POST['update'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $phonenumber = $_POST['phonenumber'];
        $address = $_POST['address'];
        $userId = $_GET['id'];

        $sql = $updateData->update($firstname, $lastname, $email, $phonenumber, $address, $userId);

        if ($sql) {
            echo "<script>alert('Data Updated Successfully');</script>";
            echo "<script>window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Something went wrong');</script>";
            echo "<script>window.location.href='update.php';</script>";

        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container">
    <h1 class="mt-5">Update Page</h1>
    <hr>

    <?php
        include_once 'function.php';
        $user_id = $_GET['id'];
        $updateuser = new DB_con();
        $sql = $updateuser->fetchonerecord($user_id);

        while($row = mysqli_fetch_array($sql)) {
            $firstname = $row['firstname'];
            $lastname = $row['lastname'];
            $email = $row['email'];
            $phonenumber = $row['phonenumber'];
            $address = $row['address'];
        
    ?>

    <form action="" method="post">

        <div class="mb-3">
            <label class="form-label">Firstname</label>
            <input type="text" class="form-control" name="firstname" 
            value="<?php echo $row['firstname']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lastname</label>
            <input type="text" class="form-control" name="lastname" value="<?php echo $row['lastname']; ?>"required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="text" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" class="form-control" name="phonenumber" value="<?php echo $row['phonenumber']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="5"  required><?php echo $row['address']; ?></textarea>
        </div>
        <?php } ?>

        <button type="submit" name="update" class="btn btn-success">update</button>

</div>
</body>
</html>