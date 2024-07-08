$(document).ready(function () {

   //----------------------------------------- for adding staff type  --------------------------------------------------------------------
   $(document).ready(function () {
    $("#add_staff_type_btn").on("click", function (add_staff_type_btn) {
      add_staff_type_btn.preventDefault();
      let staff_type_name = $('#staff_type_name').val();
      if (staff_type_name.trim() !== '') {
        $.ajax({
          url: "ajax_data.php",
          type: "POST",
          data: $('#add_staff_type_form_id').serialize(),
          success: function (data) {
            if (data == 1) {
              alert('data added successfully');
              $('#add_staff_type_form_id').trigger('reset');
              load_staff_type_table();
  
  
            } else {
              alert("can't save records.");
            }
  
          }
        });
      } else {
        alert("Pls add data.");
      }
    });
  
    function load_staff_type_table() {
      $.ajax({
        url: "ajax_data.php?type=staff_type_table",
        type: "POST",
        success: function (data) {
          $("#staff_type_table_id").html(data);
        }
      });
    }
  
    load_staff_type_table();
  // ....................................for editing staff type table ..........................................
    
    $('#staff_type_table_id').on("click", "#staff_type_update_btn", function() {
      $('#add_staff_type_form_id').hide();
      $('#update_staff_type_form_id').show();
  
     
      let staff_type_id = $(this).data('staff_type_id'); 
      let staff_type_name = $(this).closest('tr').find('td:first').text().trim(); 
  
      
      $('#update_staff_type_id').val(staff_type_id);
      $('#update_staff_type_name').val(staff_type_name);
  });
   
    $('#update_staff_type_btn').on("click", function(event) {
      event.preventDefault();
      let staff_type_id = $('#update_staff_type_id').val();
      let staff_type_name = $('#update_staff_type_name').val().trim();
  
      if (staff_type_name !== '') {
          $.ajax({
              url: "edit-staff-type.php",
              type: "POST",
              data: {
                staff_type_id: staff_type_id,
                staff_type_name: staff_type_name
              },
              success: function(data) {
                  if (data == 1) {
                      alert('Staff type updated successfully');
                      $('#update_staff_type_form_id').hide();
                      $('#add_staff_type_form_id').show();
                      $('#add_staff_type_form_id').trigger('reset');
                      load_staff_type_table();
                  } else {
                      alert("Failed to update staff type.");
                  }
              }
          });
      } else {
          alert("Please provide staff type name.");
      }
    });
  });
  
  
  
    //------------------------------------------ for adding Branch  --------------------------------------------------------------------
    $(document).ready(function () {
      $("#add_branch_btn").on("click", function (add_branch_btn) {
        add_branch_btn.preventDefault();
        let branch_name = $('#branch_name').val();
        let branch_description = $('#branch_description').val();
        if (branch_name.trim() !== '' && branch_description.trim() !== '') {
          $.ajax({
            url: "ajax_data.php",
            type: "POST",
            data: $('#add_branch_form_id').serialize(),
            success: function (data) {
              if (data == 1) {
                alert('data added successfully');
                $('#add_branch_form_id').trigger('reset');
                load_branch_table();
    
    
              } else {
                alert("can't save records.");
              }
    
            }
          });
        } else {
          alert("Pls add data.");
        }
      });
    
      function load_branch_table() {
        $.ajax({
          url: "ajax_data.php?type=branch_table",
          type: "POST",
          success: function (data) {
            $("#branch_table_id").html(data);
          }
        });
      }
    
      load_branch_table();
    // ....................................for editing branch table ..........................................
      
    $('#branch_table_id').on("click", ".branch_update_btn", function() {
      $('#add_branch_form_id').hide();
      $('#update_branch_form_id').show();
  
      let branch_id = $(this).data('branch_id');
      // AJAX request to fetch branch details
      $.ajax({
          url: "get-branch-details.php", // PHP script to fetch branch details
          type: "POST",
          data: { branch_id: branch_id },
          success: function(response) {
              // Update form fields with fetched branch details
              let branchDetails = JSON.parse(response);
              $('#update_branch_id').val(branchDetails.branch_id);
              $('#update_branch_name').val(branchDetails.branch_name);
              $('#update_branch_description').val(branchDetails.branch_description);
          }
      });
  });
     
      $('#update_branch_btn').on("click", function(event) {
        event.preventDefault();
        let branch_id = $('#update_branch_id').val();
        let branch_name = $('#update_branch_name').val().trim();
        let branch_description = $('#update_branch_description').val().trim();
    
        if (branch_name !== '' && branch_description !== '') {
            $.ajax({
                url: "edit-branch.php",
                type: "POST",
                data: {
                  branch_id: branch_id,
                  branch_name: branch_name,
                  branch_description: branch_description
                },
                success: function(data) {
                    if (data == 1) {
                        alert('Branch updated successfully');
                        $('#update_branch_form_id').hide();
                        $('#add_branch_form_id').show();
                        $('#add_branch_form_id').trigger('reset');
                        load_branch_table();
                    } else {
                        alert("Failed to update branch.");
                    }
                }
            });
        } else {
            alert("Please provide branch details.");
        }
      });
    });


     // ----------------------------------------- deleting staff type ------------------------------
  $(document).on("click", ".staff_type_delete_btn", function () {

    if (confirm('sure to delete .?')) {
      let staff_type_id = $(this).data('staff_type_id');
      let this_id = this;

      $.ajax({
        url: "ajax_data.php",
        type: "POST",
        data: {
          staff_type_delete_id: staff_type_id,
        },
        success: function (data) {
          if (data == 1) {
            $(this_id).closest('tr').fadeOut();
            // load_staff_type_table();

          } else {
            alert("can't delete record.");
          }
        }
      });
    }

  });


  // ------------------------------------------ deleting Branch -----------------------------------------
  $(document).on("click", ".branch_delete_btn", function () {

    if (confirm('sure to delete .?')) {
      let branch_update_id = $(this).data('branch_update_id');
      let this_id = this;

      $.ajax({
        url: "ajax_data.php",
        type: "POST",
        data: {
          branch_update_id: branch_update_id,
        },
        success: function (data) {
          if (data == 1) {
            $(this_id).closest('tr').fadeOut();
            // load_staff_type_table();

          } else {
            alert("can't delete record.");
          }
        }
      });
    }

  });


  //..............................expense mode..........................
  $(document).ready(function() {
    // Event listener for adding new expense mode
    $("#add_exp_mode_btn").on("click", function(event) {
        event.preventDefault();
        let exp_mode_names = $('#exp_mode_names').val().trim();
        if (exp_mode_names !== '') {
            $.ajax({
                url: "ajax-exp-mode.php",
                type: "POST",
                data: $('#add_exp_mode_form_id').serialize(),
                success: function(data) {
                    if (data == 1) {
                        alert('Expense mode added successfully');
                        $('#add_exp_mode_form_id').trigger('reset');
                        load_exp_mode_table();
                    } else {
                        alert("Failed to add expense mode.");
                    }
                }
            });
        } else {
            alert("Please add expense mode.");
        }
    });

    // Function to load expense mode table
    function load_exp_mode_table() {
        $.ajax({
            url: "ajax-exp-mode.php?type=exp_mode_table",
            type: "POST",
            success: function(data) {
                $("#exp_mode_table_id").html(data);
            }
        });
    }

    // Initial load of expense mode table
    load_exp_mode_table();

    // Event listener for editing expense mode
    $('#exp_mode_table_id').on("click", "#exp_mode_update_btn", function() {
      $('#add_exp_mode_form_id').hide();
      $('#update_exp_mode_form_id').show();
  
      // Extract data from the row
      let exp_mode_id = $(this).data('exp_mode_id'); // Assuming you set data-exp_mode_id attribute in the HTML
      let exp_mode_names = $(this).closest('tr').find('td:first').text().trim(); // Assuming the first column contains the mode names
  
      // Populate the update form fields
      $('#update_exp_mode_id').val(exp_mode_id);
      $('#update_exp_mode_names').val(exp_mode_names);
  });
    // Event listener for updating expense mode
    $('#update_exp_mode_btn').on("click", function(event) {
      event.preventDefault();
      let exp_mode_id = $('#update_exp_mode_id').val();
      let exp_mode_names = $('#update_exp_mode_names').val().trim();
  
      if (exp_mode_names !== '') {
          $.ajax({
              url: "edit-expense-mode.php",
              type: "POST",
              data: {
                  exp_mode_id: exp_mode_id,
                  exp_mode_names: exp_mode_names
              },
              success: function(data) {
                  if (data == 1) {
                      alert('Expense mode updated successfully');
                      $('#update_exp_mode_form_id').hide();
                      $('#add_exp_mode_form_id').show();
                      $('#add_exp_mode_form_id').trigger('reset');
                      load_exp_mode_table();
                  } else {
                      alert("Failed to update expense mode.");
                  }
              }
          });
      } else {
          alert("Please provide expense mode name.");
      }
    });


  // .......................................expense mode delete .........................................
  $('#exp_mode_table_id').on('click', '.exp_mode_delete_btn', function () {
    var exp_mode_id = $(this).data('exp_mode_id');
    if (confirm("Are you sure you want to delete this expense mode?")) {
        // Send AJAX request to delete expense mode
        $.ajax({
            url: 'delete-expense-mode.php',
            type: 'POST',
            data: { exp_mode_id: exp_mode_id },
            success: function (response) {
                if (response == 1) {
                    // Refresh expense mode table after successful deletion
                    load_exp_mode_table();
                    alert('Expense mode deleted successfully.');
                } else {
                    alert("Failed to delete expense mode.");
                }
            }
        });
    }
});

});

// .....................................expense type...........................
$(document).ready(function () {
  // Event handler for adding expense mode
  $("#add_exp_type_btn").on("click", function (add_exp_type_btn) {
    add_exp_type_btn.preventDefault();
    let exp_type_names = $('#exp_type_names').val();
    if (exp_type_names.trim() !== '') {
      $.ajax({
        url: "ajax-func-exp-type.php",
        type: "POST",
        data: $('#add_exp_type_form_id').serialize(),
        success: function (data) {
          if (data == 1) {
            alert('data added successfully');
            $('#add_exp_type_form_id').trigger('reset');
            load_exp_type_table();


          } else {
            alert("can't save records.");
          }

        }
      });
    } else {
      alert("Pls add data.");
    }
  });


  // Function to load expense mode table
  function load_exp_type_table() {
      $.ajax({
          url: "ajax-func-exp-type.php?type=exp_type_table",
          type: "POST",
          success: function (data) {
              $("#exp_type_table_id").html(data);
          }
      });
  }

  // Initial load of expense mode table
  load_exp_type_table();

  // Event delegation for edit and delete buttons
  $('#exp_type_table_id').on("click", "#exp_type_update_btn", function() {
    $('#add_exp_type_form_id').hide();
    $('#update_exp_type_form_id').show();

    // Extract data from the row
    let exp_type_id = $(this).data('exp_type_id'); // Assuming you set data-exp_mode_id attribute in the HTML
    let exp_type_names = $(this).closest('tr').find('td:first').text().trim(); // Assuming the first column contains the mode names

    // Populate the update form fields
    $('#update_exp_type_id').val(exp_type_id);
    $('#update_exp_type_names').val(exp_type_names);
});
  // Event listener for updating expense mode
  $('#update_exp_type_btn').on("click", function(event) {
    event.preventDefault();
    let exp_type_id = $('#update_exp_type_id').val();
    let exp_type_names = $('#update_exp_type_names').val().trim();

    if (exp_type_names !== '') {
        $.ajax({
            url: "edit-expense-type.php",
            type: "POST",
            data: {
                exp_type_id: exp_type_id,
                exp_type_names: exp_type_names
            },
            success: function(data) {
                if (data == 1) {
                    alert('Expense type updated successfully');
                    $('#update_exp_type_form_id').hide();
                    $('#add_exp_type_form_id').show();
                    $('#add_exp_type_form_id').trigger('reset');
                    load_exp_type_table();
                } else {
                    alert("Failed to update expense type.");
                }
            }
        });
    } else {
        alert("Please provide expense type name.");
    }
  });


// .......................................expense mode delete .........................................
$('#exp_type_table_id').on('click', '.exp_type_delete_btn', function () {
  var exp_type_id = $(this).data('exp_type_id');
  if (confirm("Are you sure you want to delete this expense type?")) {
      // Send AJAX request to delete expense mode
      $.ajax({
          url: 'delete-expense-type.php',
          type: 'POST',
          data: { exp_type_id: exp_type_id },
          success: function (response) {
              if (response == 1) {
                  // Refresh expense mode table after successful deletion
                  load_exp_type_table();
                  alert('Expense type deleted successfully.');
              } else {
                  alert("Failed to delete expense type.");
              }
          }
      });
  }
});
});

  
     


});