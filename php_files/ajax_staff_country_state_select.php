<?php
include("connection.php");

if ($_POST['country_or_state'] == "") {

    $sql = "SELECT c_id,countryName FROM countries";
    $result = mysqli_query($conn, $sql) or die('query not run');
    $output = "";
    while ($row = mysqli_fetch_array($result)) {

        $output .= "<option value='{$row['c_id']}'>{$row['countryName']}</option>";
    }

    echo $output;
} else if ($_POST['country_or_state'] == "state") {
    $c_id = $_POST['id'];

    $sql = "SELECT s_id,s_name FROM countries_state WHERE c_id = '$c_id' ";
    $result = mysqli_query($conn, $sql) or die('query not run');
    $output = "<option value='' disabled selected>State</option>";
    while ($row = mysqli_fetch_array($result)) {

        $output .= "<option value='{$row['s_id']}'>{$row['s_name']}</option>";
    }

    echo $output;
}
