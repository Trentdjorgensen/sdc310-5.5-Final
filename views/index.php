<!DOCTYPE html>

<html>

<head>

    <title>Trent Jorgensen 5.5 Final</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <h1>Trent Jorgensen 5.5 Final</h1>

    <h2>List of Users:</h2>

    <table>

        <tr style="font-size:large;">

            <th>AddressNo</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th>Street</th>
            <th>City</th>
            <th>State</th>
            <th>Zip</th>
            <th>Edit</th>
            <th>Delete</th>

        </tr>

        <?php while ($row = mysqli_fetch_array($result)): ?>

        <tr>

            <td>
                <?php echo $row["AddressNo"]; ?>
            </td>

            <td>
                <?php echo $row["FirstName"]; ?>
            </td>

            <td>
                <?php echo $row["LastName"]; ?>
            </td>

            <td>
                <?php echo $row["Street"]; ?>
            </td>

            <td>
                <?php echo $row["City"]; ?>
            </td>

            <td>
                <?php echo $row["State"]; ?>
            </td>

            <td>
                <?php echo $row["Zip"]; ?>
            </td>

            <td>

                <form method="POST">

                    <input type="submit"
                           value="Edit"
                           name="edit">

                    <input type="hidden"
                           value="<?php echo $row["AddressNo"]; ?>"
                           name="selected_name">

                </form>

            </td>

            <td>

                <form method="POST">

                    <input type="submit"
                           value="Delete"
                           name="delete">

                    <input type="hidden"
                           value="<?php echo $row["AddressNo"]; ?>"
                           name="selected_name">

                </form>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>


    <form method="POST">

        <input type="hidden"
               value="<?php echo $addressNo; ?>"
               name="selected_name">


        <h3>

            Enter your first name:

            <input type="text"
                   name="firstName"
                   value="<?php echo $firstName; ?>">

        </h3>


        <h3>

            Enter your last name:

            <input type="text"
                   name="lastName"
                   value="<?php echo $lastName; ?>">

        </h3>


        <h3>

            Enter your street:

            <input type="text"
                   name="street"
                   value="<?php echo $street; ?>">

        </h3>


        <h3>

            Enter your city:

            <input type="text"
                   name="city"
                   value="<?php echo $city; ?>">

        </h3>


        <h3>

            Enter your state:

            <input type="text"
                   name="state"
                   value="<?php echo $state; ?>">

        </h3>


        <h3>

            Enter your zip code:

            <input type="text"
                   name="zip"
                   value="<?php echo $zip; ?>">

        </h3>


        <?php if (!$edit): ?>

            <input type="submit"
                   value="Add User"
                   name="add">

        <?php else: ?>

            <input type="submit"
                   value="Update User"
                   name="update">

        <?php endif; ?>

    </form>

</body>

</html>