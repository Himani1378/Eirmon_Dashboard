<?php
include('connection.php');

// if (isset($_POST['meeting_filter_id'])) {
//     if ($_POST['meeting_filter_id'] == "") {
//         $sql = "SELECT * FROM meeting_data_table";
//         $result = mysqli_query($conn, $sql);

//         $event_array = array();
//         if (mysqli_num_rows($result) > 0) {
//             while ($row = mysqli_fetch_assoc($result)) {
//                 $event_array[] = $row;
//             }

//             echo json_encode($event_array);
//         }
//     } else {
//         $meeting_filter_id = $_POST['meeting_filter_id'];
//         $sql = "SELECT * FROM meeting_data_table WHERE meeting_type_id = '$meeting_filter_id'";
//         $result = mysqli_query($conn, $sql);

//         $event_array = array();
//         if (mysqli_num_rows($result) > 0) {
//             while ($row = mysqli_fetch_assoc($result)) {
//                 $event_array[] = $row;
//             }

//             echo json_encode($event_array);
//         }
//     }
// }



if (isset($_POST['meeting_filter_ids'])) {
    $meeting_filter_ids = $_POST['meeting_filter_ids'];

    if (!empty($meeting_filter_ids)) {
        $placeholders = implode(',', array_fill(0, count($meeting_filter_ids), '?'));
        $sql = "SELECT * FROM meeting_data_table WHERE meeting_type_id IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(str_repeat('i', count($meeting_filter_ids)), ...$meeting_filter_ids);
        $stmt->execute();
        $result = $stmt->get_result();

        $event_array = array();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $event_array[] = $row;
            }
        }
        echo json_encode($event_array);
    } else {
        //--------------------------- No filter ids provided, return all events -----------------------
        $sql = "SELECT * FROM meeting_data_table";
        $result = mysqli_query($conn, $sql);

        $event_array = array();
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $event_array[] = $row;
            }

            echo json_encode($event_array);
        }
    }
} else {
    //------------------------- No post data, return all events ---------------------------------
    $sql = "SELECT * FROM meeting_data_table";
    $result = mysqli_query($conn, $sql);

    $event_array = array();
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $event_array[] = $row;
        }

        echo json_encode($event_array);
    }
}
