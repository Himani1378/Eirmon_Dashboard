<?php
include("connection.php");

if (isset($_POST['savebtn'])) {

  $exp_mode_id = $_POST['exp_mode_id'];
  $exp_type_id = $_POST['exp_type_id'];
  $exp_source_type_id = $_POST['exp_source_type_id'];
  $exp_ref_source_id = $_POST['exp_ref_source_id'];
  $exp_amount = $_POST['exp_amount'];
  $exp_paid_amount = $_POST['exp_paid_amount'];
  $exp_pending_amount = $_POST['exp_pending_amount'];
  $exp_date = $_POST['exp_date'];
  $exp_pay_type = $_POST['exp_pay_type'];
  $exp_narration = $_POST['exp_narration'];

  $sql = "INSERT INTO  expense_details_data_table(exp_mode_id,exp_type_id,exp_source_type_id,exp_ref_source_id,exp_amount,exp_paid_amount,exp_pending_amount,exp_date,exp_pay_type,exp_narration) VALUES ('$exp_mode_id','$exp_type_id','$exp_source_type_id','$exp_ref_source_id','$exp_amount','$exp_paid_amount','$exp_pending_amount','$exp_date','$exp_pay_type','$exp_narration')";
  $result = mysqli_query($conn, $sql) or die("query failed" . mysqli_error($conn));


  header("Location: view-expense.php");
}
if (isset($_POST["savebutton"])) {
  $exp_details_id = $_POST['exp_details_id'];
  $exp_mode_id = $_POST['exp_mode_id'];
  $exp_type_id = $_POST['exp_type_id'];
  $exp_source_type_id = $_POST['exp_source_type_id'];
  $exp_ref_source_id = $_POST['exp_ref_source_id'];
  $exp_amount = $_POST['exp_amount'];
  $exp_paid_amount = $_POST['exp_paid_amount'];
  $exp_pending_amount = $_POST['exp_pending_amount'];
  $exp_date = $_POST['exp_date'];
  $exp_pay_type = $_POST['exp_pay_type'];
  $exp_narration = $_POST['exp_narration'];


  
  $sql = "UPDATE   expense_details_data_table SET exp_mode_id = '$exp_mode_id', exp_type_id = '$exp_type_id',exp_source_type_id ='$exp_source_type_id',exp_ref_source_id ='$exp_ref_source_id',exp_amount ='$exp_amount',exp_paid_amount ='$exp_paid_amount',exp_pending_amount ='$exp_pending_amount',exp_date ='$exp_date',exp_pay_type ='$exp_pay_type',exp_narration ='$exp_narration' WHERE exp_details_id = '$exp_details_id' ";

  $result3 = mysqli_query($conn, $sql) or die("query failed");

  header("Location: view-expense.php");
}

if ($_POST['type'] == "") {

  $sql = "SELECT * FROM exp_source_type_data_table";

  $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

  $str = "";
  while ($row = mysqli_fetch_assoc($query)) {
    $str .= "<option value = '{$row['exp_source_type_id']}'>{$row['source_names']}</option>";
  }
}
if ($_POST['type'] == "ref_source_data" && isset($_POST['id'])) {
  $type_id = $_POST['id'];

  $sql = "SELECT * FROM expense_ref_source_data_table WHERE source_type_id = '$type_id'";

  $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

  $str = "";
  while ($row = mysqli_fetch_assoc($query)) {
    $str .= "<option value = '{$row['exp_ref_source_id']}'>{$row['ref_source_names']}</option>";
  }
}

echo $str;
mysqli_close($conn);
?>