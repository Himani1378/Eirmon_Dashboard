$(document).ready(function () {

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


   // ----------------------------------- load profile activity log-------------------------------------------
   $(document).ready(function() {
    let profile_staff_login_id = $("#logged_in_user_id").val();
    load_profile_activity_log(profile_staff_login_id);
});

function load_profile_activity_log(profile_staff_login_id) {
    $.ajax({
        url: "ajax_data.php?type=load_profile_activity_log",
        type: "POST",
        data: { profile_staff_login_id: profile_staff_login_id },
        success: function (data) {
            $("#profile_activity_log_view_id").html(data);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: ", status, error);
        }
    });
}

  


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

// ---------------------------------------- using ajax for lead adding -----------------------
$(document).ready(function () {
  $('#lead_project_lead_status_id').change(function () {
      if ($(this).val() == '3') {
          $('#lead_followup_date').prop('disabled', true);
          $('#lead_notes').prop('disabled', true);
      } else {
          $('#lead_followup_date').prop('disabled', false);
          $('#lead_notes').prop('disabled', false);
      }
  });

  $('#add_lead_form_id').submit(function (e) {
      e.preventDefault();

      // Temporarily enable the fields if they are diabled 
      if ($('#lead_followup_date').prop('disabled') && $('#lead_notes').prop('disabled')) {
          $('#lead_followup_date').prop('disabled', false);
          $('#lead_notes').prop('disabled', false);
      }

      $.ajax({
          url: "ajax_data.php",
          type: "POST",
          data: $(this).serialize(),
          success: function (data) {
              if (data == 1) {
                  $("#add_lead_form_id").trigger("reset");
                  alert("Records saved.");
              } else if (data == 2) {
                  alert("Records saved.");
                  $("#add_lead_form_id").trigger("reset");
                  window.location.href = "view-project.php";
              } else {
                  alert("Cannot save records: " + data); // Display detailed error message
              }
          }
      });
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


// .............................viewing invoice modal..................................
$(".invoice_details_data_table_id").on("click", function () {
 let invoice_id = $(this).data('invoice_details_data_table_id');

 $.ajax({
   url: "ajax_data.php?type=invoice_id",
   type: "POST",
   data: { invoice_id: invoice_id },
   success: function (data) {
     $("#invoice_details_modal_id").html(data);
   }
 });
});


//............................for addiing expense source type ......................................
$(document).ready(function () {
 $("#add_exp_source_type_btn").on("click", function (add_exp_source_type_btn) {
   add_exp_source_type_btn.preventDefault();
   let source_names = $('#source_names').val();
   if (source_names.trim() !== '') {
     $.ajax({
       url: "ajax_data.php",
       type: "POST",
       data: $('#add_exp_source_type_form_id').serialize(),
       success: function (data) {
         if (data == 1) {
           alert('data added successfully');
           $('#add_exp_source_type_form_id').trigger('reset');
           load_expense_source_type_table();


         } else {
           alert("can't save records.");
         }

       }
     });
   } else {
     alert("Pls add data.");
   }
 });

 function load_expense_source_type_table() {
   $.ajax({
     url: "ajax_data.php?type=source_type_table",
     type: "POST",
     success: function (data) {
       $("#exp_source_type_table_id").html(data);
     }
   });
 }

 load_expense_source_type_table();
// ....................................for editing expense source type table ..........................................

$('#exp_source_type_table_id').on("click", "#update_exp_source_type_btn", function() {
  $('#add_exp_source_type_form_id').hide();
  $('#update_exp_source_type_form_id').show();

 
  let exp_source_type_id = $(this).data('exp_source_type_id'); 
  let source_names = $(this).closest('tr').find('td:first').text().trim(); 

  
  $('#update_exp_source_type_id').val(exp_source_type_id);
  $('#update_source_names').val(source_names);
});

$('#update_exp_source_type_btn').on("click", function(event) {
  event.preventDefault();
  let exp_source_type_id = $('#update_exp_source_type_id').val();
  let source_names = $('#update_source_names').val().trim();

  if (source_names !== '') {
      $.ajax({
          url: "edit-exp-source-type.php",
          type: "POST",
          data: {
            exp_source_type_id: exp_source_type_id,
            source_names: source_names
          },
          success: function(data) {
              if (data == 1) {
                  alert('expense source type updated successfully');
                  $('#update_exp_source_type_form_id').hide();
                  $('#add_exp_source_type_form_id').show();
                  $('#add_exp_source_type_form_id').trigger('reset');
                  load_expense_source_type_table();
              } else {
                  alert("Failed to update source type.");
              }
          }
      });
  } else {
      alert("Please provide source type name.");
  }
});

 
   



//....................................expense source type delete...................................
$('#exp_source_type_table_id').on('click', '.source_type_delete_btn', function () {
 var exp_source_type_id = $(this).data('exp_source_type_id');
 if (confirm("Are you sure you want to delete this expense source type?")) {
     // Send AJAX request to delete expense mode
     $.ajax({
         url: 'delete-expense-source-type.php',
         type: 'POST',
         data: { exp_source_type_id: exp_source_type_id },
         success: function (response) {
             if (response == 1) {
                 // Refresh expense mode table after successful deletion
                 load_expense_source_type_table();
                 alert('Expense source type deleted successfully.');
             } else {
                 alert("Failed to delete expense source type.");
             }
         }
     });
 }
});
});


 
    


});



//...............................for adding ref source.....................................
$(document).ready(function () {
 $("#add_ref_source_btn").on("click", function (add_ref_source_btn) {
   add_ref_source_btn.preventDefault();
   let source_type_id = $('#source_type_id').val();
   let ref_source_names = $('#ref_source_names').val();
   if (source_type_id.trim() !== '' && ref_source_names.trim() !== '') {
     $.ajax({
       url: "ajax_data.php",
       type: "POST",
       data: $('#add_ref_source_form_id').serialize(),
       success: function (data) {
         if (data == 1) {
           alert('data added successfully');
           $('#add_ref_source_form_id').trigger('reset');
           load_ref_source_table();


         } else {
           alert("can't save records.");
         }

       }
     });
   } else {
     alert("Pls add data.");
   }
 });

 function load_ref_source_table() {
   $.ajax({
     url: "ajax_data.php?type=ref_source_table",
     type: "POST",
     success: function (data) {
       $("#ref_source_table_id").html(data);
     }
   });
 }

 load_ref_source_table();
 // ....................................for editing ref source table ..........................................
     
 $('#ref_source_table_id').on("click", ".ref_source_update_btn", function() {
  $('#add_ref_source_form_id').hide();
  $('#update_ref_source_form_id').show();

  let exp_ref_source_id = $(this).data('exp_ref_source_id');
  // AJAX request to fetch branch details
  $.ajax({
      url: "get-ref-source-details.php",
      type: "POST",
      data: { exp_ref_source_id: exp_ref_source_id },
      success: function(response) {
          let refsourceDetails = JSON.parse(response);
          $('#update_ref_source_id').val(refsourceDetails.exp_ref_source_id);
          $('#update_source_type_id').val(refsourceDetails.source_type_id);
          $('#update_ref_source_names').val(refsourceDetails.ref_source_names);
      }
  });
});

$('#update_ref_source_form_id').on("submit", function(event) {
  event.preventDefault();
  let exp_ref_source_id = $('#update_ref_source_id').val();
  let source_type_id = $('#update_source_type_id').val().trim();
  let ref_source_names = $('#update_ref_source_names').val().trim();

  if (source_type_id !== '' && ref_source_names !== '') {
      $.ajax({
          url: "edit-ref-source.php",
          type: "POST",
          data: {
              exp_ref_source_id: exp_ref_source_id,
              source_type_id: source_type_id,
              ref_source_names: ref_source_names
          },
          success: function(data) {
              if (data == 1) {
                  alert('Ref Source updated successfully');
                  $('#update_ref_source_form_id').hide();
                  $('#add_ref_source_form_id').show();
                  $('#add_ref_source_form_id').trigger('reset');
                  load_ref_source_table();
              } else {
                  alert("Failed to update ref source.");
              }
          }
      });
  } else {
      alert("Please provide ref source details.");
  }
});
});
// ------------------------------------------ deleting ref source -----------------------------------------
$(document).on("click", ".ref_source_delete_btn", function () {

 if (confirm('sure to delete .?')) {
   let ref_source_update_id = $(this).data('ref_source_update_id');
   let this_id = this;

   $.ajax({
     url: "ajax_data.php",
     type: "POST",
     data: {
       ref_source_update_id: ref_source_update_id,
     },
     success: function (data) {
       if (data == 1) {
         $(this_id).closest('tr').fadeOut();
         

       } else {
         alert("can't delete record.");
       }
     }
   });
 }

});

// .............................viewing contact modal..................................
$(".contact_details_data_table_id").on("click", function () {
  let client_id = $(this).data('contact_details_data_table_id');
 
  $.ajax({
    url: "ajax_data.php?type=client_id",
    type: "POST",
    data: { client_id: client_id },
    success: function (data) {
      $("#contact_details_modal_id").html(data);
    }
  });
  
  
 });



 
