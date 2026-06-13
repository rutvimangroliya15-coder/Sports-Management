<?php
include 'api/connection.php';
$con = connection();

$sql = "SELECT * FROM new_event ORDER BY id DESC";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo '<table class="table table-bordered table-striped">';
    echo '<thead><tr>
            <th>ID</th>
            <th>Event Name</th>
            <th>Type</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date/Time</th>
            <th>Gender</th>
            <th>Participation</th>
            <th>Group Members</th>
        </tr></thead><tbody>';

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['event_name']}</td>
                <td>{$row['event_type']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['user_email']}</td>
                <td>{$row['user_phone']}</td>
                <td>{$row['date_time']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['participant']}</td>
                <td>{$row['group_members']}</td>
              </tr>";
    }

    echo '</tbody></table>';
} else {
    echo '<div class="alert alert-info">No event registrations found.</div>';
}

$con->close();
?>
