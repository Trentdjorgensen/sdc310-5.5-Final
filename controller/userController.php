<?php

// Include the Model
require_once "../model/user.php";

// Create a User object
$userModel = new User();

// Establish variables used by the View
$addressNo = "";
$firstName = "";
$lastName = "";
$street = "";
$city = "";
$state = "";
$zip = "";

$edit = false;

// Determine which operation the user selected

// ADD USER
if (isset($_POST['add'])) {

    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];

    $userModel->addUser(
        $firstName,
        $lastName,
        $street,
        $city,
        $state,
        $zip
    );

    // Clear the fields
    $firstName = "";
    $lastName = "";
    $street = "";
    $city = "";
    $state = "";
    $zip = "";
}


// EDIT USER
elseif (isset($_POST['edit'])) {

    $selected_name = $_POST['selected_name'];

    // Get the selected user's information
    $row = $userModel->getUser($selected_name);

    if ($row) {
        $addressNo = $row["AddressNo"];
        $firstName = $row["FirstName"];
        $lastName = $row["LastName"];
        $street = $row["Street"];
        $city = $row["City"];
        $state = $row["State"];
        $zip = $row["Zip"];

        // Tell the View to display Update User
        $edit = true;
    }
}


// UPDATE USER
elseif (isset($_POST['update'])) {

    $selected_name = $_POST['selected_name'];

    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];

    $userModel->updateUser(
        $selected_name,
        $firstName,
        $lastName,
        $street,
        $city,
        $state,
        $zip
    );

    // Clear the fields
    $addressNo = "";
    $firstName = "";
    $lastName = "";
    $street = "";
    $city = "";
    $state = "";
    $zip = "";
}


// DELETE USER
elseif (isset($_POST['delete'])) {

    $selected_name = $_POST['selected_name'];

    $userModel->deleteUser($selected_name);
}


// Get all users for the View
$result = $userModel->getUsers();

// Load the View
require_once "../views/index.php";

?>