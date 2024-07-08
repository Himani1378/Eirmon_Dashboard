<?php
include("connection.php");

if (isset($_POST['submit'])) {
    $inventory_type_ids = $_POST['inventory_type_id'];
    $inventory_name_ids = $_POST['inventory_name_id'];
    $quantities = $_POST['quantity'];
    $descriptions = $_POST['description'];

    foreach ($inventory_type_ids as $key => $inventory_type_id) {
        $inventory_type_id = mysqli_real_escape_string($conn, $inventory_type_id);
        $inventory_name_id = mysqli_real_escape_string($conn, $inventory_name_ids[$key]);
        $quantity = mysqli_real_escape_string($conn, $quantities[$key]);
        $description = mysqli_real_escape_string($conn, $descriptions[$key]);

        // Insert data into the database
        $sql = "INSERT INTO office_inventory (inventory_type_id, inventory_name_id, quantity, description) 
                VALUES ('$inventory_type_id', '$inventory_name_id', '$quantity', '$description')";
        $result = mysqli_query($conn, $sql) or die("Query failed for row $key.");
    }

    // Redirect after all data is saved
    header("Location: view-inventory.php");
    exit();
}


if ($_POST['type'] == "") {

  $sql = "SELECT * FROM inventory_item_type_table";

  $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
  $str = "<option value='' disabled selected>Item Type</option>";
  while ($row = mysqli_fetch_assoc($query)) {
    $str .= "<option value = '{$row['item_type_id']}'>{$row['item_type']}</option>";
  }
}
if ($_POST['type'] == "item_name_data" && isset($_POST['id'])) {
  $type_id = $_POST['id'];

  $sql = "SELECT * FROM inventory_item_name_table WHERE type_id = '$type_id'";

  $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

  $str = "";
  while ($row = mysqli_fetch_assoc($query)) {
    $str .= "<option value = '{$row['item_name_id']}'>{$row['item_name']}</option>";
  }
}

echo $str;
mysqli_close($conn);
?>