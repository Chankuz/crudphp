<?php
define("DB_SERVER", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "crud_oop");

class DB_con {

    public $dbcon;

    public function __construct() {
        $this->dbcon = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

        if (!$this->dbcon) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }

    public function insert($firstname, $lastname, $email, $phonenumber, $address){
        $sql = "INSERT INTO tblusers (firstname, lastname, email, phonenumber, address)
                VALUES ('$firstname', '$lastname', '$email', '$phonenumber', '$address')";

        $result = mysqli_query($this->dbcon, $sql);

        return $result;
    }

    public function fetchData(){
        $sql = "SELECT * FROM tblusers";
        $result = mysqli_query($this->dbcon, $sql)
            or die("Fetch Error: " . mysqli_error($this->dbcon));

        return $result;
    }


    public function fetchonerecord($userId){
        $result = mysqli_query($this->dbcon, "SELECT * FROM tblusers WHERE id = '$userId'");

        return $result;
    }
    public function update($firstname, $lastname, $email, $phonenumber, $address, $userId){
        $result = mysqli_query($this->dbcon, "UPDATE tblusers SET firstname = '$firstname',
            lastname = '$lastname', 
            email = '$email', 
            phonenumber = '$phonenumber', 
            address = '$address'
            WHERE id = '$userId'");

        return $result;
    }

    public function delete($userId){
        $deleterecord = mysqli_query($this->dbcon, "DELETE FROM tblusers WHERE id = '$userId'");

        return $deleterecord;
    }
}
