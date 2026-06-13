<?php
include 'api/connection.php';  // Include the connection file
$con = connection();           // Get the database connection
session_start();  // Start the session
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ground List</title>
    <style>
        table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #444;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        form {
            display: inline-block;
            margin: 2px;
        }

        button {
            padding: 8px 16px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button[type="submit"]:first-child {
            background-color: #28a745;
            color: white;
        }

        button[type="submit"]:first-child:hover {
            background-color: #218838;
        }

        button[type="submit"]:last-child {
            background-color: #dc3545;
            color: white;
        }

        button[type="submit"]:last-child:hover {
            background-color: #c82333;
        }

        .message {
            width: 90%;
            margin: 20px auto;
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            text-align: center;
            font-size: 16px;
        }
    </style>
</head>
<body>

<?php
// Show success message if set
if (isset($_SESSION['success'])) {
    echo "<div class='message'>" . $_SESSION['success'] . "</div>";
    unset($_SESSION['success']);  // Unset the session message after displaying it
}
?>

<?php
// Fetch and display data from the 'ground' table
$sql = "SELECT ground_id, ground_name, ground_location, ground_type FROM ground";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>
            <tr>
                <th>Ground ID</th>
                <th>Ground Name</th>
                <th>Ground Location</th>
                <th>Ground Type</th>
                <th>Action</th>
            </tr>";

    // Output each row of data
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row["ground_id"] . "</td>
                <td>" . $row["ground_name"] . "</td>
                <td>" . $row["ground_location"] . "</td>
                <td>" . $row["ground_type"] . "</td>
                <td>
                    <form action='add_event.php' method='post'>
                        <input type='hidden' name='ground_id' value='" . $row["ground_id"] . "' />
                        <button type='submit'>Add</button>
                    </form>

                    <form action='home.php' method='get'>
                        <input type='hidden' name='ground_id' value='" . $row["ground_id"] . "' />
                        <button type='submit'>Cancel</button>
                    </form>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p style='text-align: center;'>0 results found</p>";
}

mysqli_close($con);
?>

</body>
</html>
