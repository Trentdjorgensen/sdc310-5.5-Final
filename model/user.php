<?php

class User
{
    private $conn;

    // Connect to the database
    public function __construct()
    {
        $hostname = "localhost";
        $username = "ecpi_user";
        $password = "Password1";
        $dbname = "sdc310_midterm"; //Using the same database as midterm

        $this->conn = mysqli_connect(
            $hostname,
            $username,
            $password,
            $dbname
        );

        if (!$this->conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }
    }

    // Get all users
    public function getUsers()
    {
        $query = "SELECT * FROM userinfo";
        return mysqli_query($this->conn, $query);
    }

    // Get one user by AddressNo
    public function getUser($addressNo)
    {
        $query = "SELECT * FROM userinfo 
                  WHERE AddressNo = '$addressNo'";

        $result = mysqli_query($this->conn, $query);

        return mysqli_fetch_assoc($result);
    }

    // Add a new user
    public function addUser(
        $firstName,
        $lastName,
        $street,
        $city,
        $state,
        $zip
    ) {
        $query = "INSERT INTO userinfo
                  (FirstName, LastName, Street, City, State, Zip)
                  VALUES
                  ('$firstName', '$lastName', '$street', '$city', '$state', '$zip')";

        return mysqli_query($this->conn, $query);
    }

    // Update an existing user
    public function updateUser(
        $addressNo,
        $firstName,
        $lastName,
        $street,
        $city,
        $state,
        $zip
    ) {
        $query = "UPDATE userinfo SET
                  FirstName='$firstName',
                  LastName='$lastName',
                  Street='$street',
                  City='$city',
                  State='$state',
                  Zip='$zip'
                  WHERE AddressNo='$addressNo'";

        return mysqli_query($this->conn, $query);
    }

    // Delete a user
    public function deleteUser($addressNo)
    {
        $query = "DELETE FROM userinfo
                  WHERE AddressNo='$addressNo'";

        return mysqli_query($this->conn, $query);
    }
}

?>