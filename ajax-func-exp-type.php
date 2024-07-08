<?php
include("connection.php");


if (isset($_POST['exp_type_names'])) {
  $exp_type_names = $_POST['exp_type_names'];

  $sql = "INSERT INTO expense_type_data_table (exp_type_names) VALUES ('$exp_type_names')";
  if (mysqli_query($conn, $sql)) {
      echo 1;
  } else {
      echo 0;
  }
}

if (!empty($_GET['type']) && $_GET['type'] == 'exp_type_table') {
    $sql = "SELECT * FROM expense_type_data_table";
    $result = mysqli_query($conn, $sql) or die("Query failed");

    $output = "";
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $type_user_status = $row['type_user_status'] == 1 ? 'Active' : 'Disable';

            $output .= "
                <tr>
                    <td>
                        <div class='d-flex align-items-center'>
                            <div class='ms-3'>
                                <p class='fw-bold mb-1'>{$row['exp_type_names']}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class='badge badge-success rounded-pill d-inline'>{$type_user_status}</span>
                    </td>
                    <td>
                        <div class='dropdown'>
                        <button class='profile-edit-btn' id='exp_type_update_btn' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false' data-exp_type_id='{$row['exp_type_id']}'>
                        <i class='uil uil-pen'></i> 
                    </button>           
                    <button class='exp_type_delete_btn profile-edit-btn' data-exp_type_id='{$row['exp_type_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    <i class='uil uil-trash-alt'></i> 
                </button>
                        </div>
                    </td>
                </tr>";
        }
    }

    echo $output;
}
?>
