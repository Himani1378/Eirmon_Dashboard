// Menu Toggle
const toggle = document.querySelector("#toggleIcon");
const navigation = document.querySelector(".sidebar");
const main = document.querySelector(".main");
const toggleButton = document.querySelector(".navbar-toggler");

toggle.onclick = function () {
  navigation.classList.toggle("active");
  main.classList.toggle("active");

  // Check the current icon class
  const isIconToLeft = toggle.classList.contains('uil-arrow-circle-left');

  // Toggle the icon class
  if (isIconToLeft) {
    toggle.classList.remove('uil-arrow-circle-left');
    toggle.classList.add('uil-arrow-circle-right');
  } else {
    toggle.classList.remove('uil-arrow-circle-right');
    toggle.classList.add('uil-arrow-circle-left');
  }
};

// Remove active class from sidebar and main when toggle button is clicked
toggleButton.addEventListener("click", function () {
  navigation.classList.remove("active");
  main.classList.remove("active");
});

// pie chart js

window.onload = function () {

  var chart = new CanvasJS.Chart("piechart", {
    animationEnabled: true,
    data: [{
      type: "doughnut",
      innerRadius: "80%", // Set the inner radius to 32%
      startAngle: 90, // Adjust the start angle if needed
      dataPoints: [
        { y: 10000, name: "Social Media", color: "#FF5733" }, // Change color
        { y: 2000, name: "Meeting", color: "#3498DB" }, // Change color
        { y: 8000, name: "Bidding", color: "#27AE60" }, // Change color
        { y: 3000, name: "Calls", color: "#F39C12" } // Change color
      ]
    }],
    options: {
      dataLabels: {
        enabled: true,
        fontFamily: "Arial, sans-serif",
        fontStyle: "normal",
        fontColor: "#333", // Set the font color
        fontSize: 14, // Set the font size
        formatter: function (e) {
          return e.dataPoint.name; // Show the name as data label
        }
      }
    }
  });

  chart.render();


  // Total incom js

  var lineChart = new CanvasJS.Chart("totalincome", {
    animationEnabled: true,
    theme: "light2",
    axisX: {
      interval: 1,
      intervalType: "month",
      labelAngle: -50, // Adjust the label angle for better visibility
      valueFormatString: "MMM" // Format the x-values as abbreviated month names
    },
    axisY: {
      // title: "Price (in Rupee)",
      includeZero: true,
      valueFormatString: "₹# k",
      minimum: 0, // Set the minimum value of the y-axis
      maximum: 1000 // Set the maximum value of the y-axis to accommodate larger values
    },
    data: [{
      type: "line",
      indexLabelFontSize: 16,
      dataPoints: [
        { x: new Date(2024, 0), y: 450 }, // January
        { x: new Date(2024, 1), y: 550 }, // February
        { x: new Date(2024, 2), y: 320 }, // March
        { x: new Date(2024, 3), y: 660 }, // April
        { x: new Date(2024, 4), y: 250 }, // May
        { x: new Date(2024, 5), y: 600 }, // June
        { x: new Date(2024, 6), y: 180 }, // July
        { x: new Date(2024, 7), y: 580 }, // August
        { x: new Date(2024, 8), y: 210 }, // September
        { x: new Date(2024, 9), y: 600 }, // October
        { x: new Date(2024, 10), y: 480 }, // November
        { x: new Date(2024, 11), y: 610 } // December
      ]
    }]
  });

  lineChart.render();


}




$(document).ready(function () {

  // --------------------------------------- load staff type table ------------------------------------------------
  function load_staff_type_table() {
    $.ajax({
      url: "ajax.php?type=staff_type_table",
      type: "POST",
      success: function (data) {
        $("#staff_type_table_id").html(data);
      }
    });
  }

  // --------------------------------------- load Branch table ------------------------------------------------
  function load_branch_table() {
    $.ajax({
      url: "ajax.php?type=branch_table",
      type: "POST",
      success: function (data) {
        $("#branch_table_id").html(data);
      }
    });
  }

  // --------------------------------------- calling function -----------------------------------------------------
  load_staff_type_table();
  load_branch_table();

  //--------------------------------------- for adding staff --------------------------------------------------------------------
  $("#add_new_staff_btn").on("click", function (add_new_staff_btn) {
    add_new_staff_btn.preventDefault();
    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $('#add_new_staff_form_id').serialize(),
      success: function (data) {
        if (data == 1) {
          alert('data added successfully');
          $('#add_new_staff_form_id').trigger('reset');
        } else if (data == 2) {
          alert("Email already available");
        }
        else {
          alert("can't save records.");
        }


      }
    });
  });


  // ----------------------------- Meetings type selector and Meetings for selector data fatch by ajax --------------------------------------------
  function meeting_type_load(meeting_type_name, meeting_type_table_id) {
    $.ajax({
      url: "ajax_meeting_type_select.php",
      type: "POST",
      data: {
        meeting_type_name: meeting_type_name,
        meeting_type_table_id: meeting_type_table_id
      },
      success: function (data) {
        if (meeting_type_name == 'meeting_type_data') {
          $("#meeting_type_dependent_select_id").html(data);
        } else {
          $("#meeting_type_select_id").append(data);
        }
      }
    });

  }

  meeting_type_load();

  $("#meeting_type_select_id").on("change", function () {
    let meeting_type_select_id = $("#meeting_type_select_id").val();
    meeting_type_load("meeting_type_data", meeting_type_select_id);
  })


  //------------------------------------------ for adding meeting  --------------------------------------------------------------------
  $("#add_meeting_btn").on("click", function (add_meeting_data) {
    add_meeting_data.preventDefault();
    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $('#eventForm').serialize(),
      success: function (data) {
        if (data == 1) {
          alert('data added successfully');
          $('#eventForm').trigger('reset');
          $("#offcanvasRight").removeClass("show");
          $(".offcanvas-backdrop").removeClass("show");
          location.reload();


        } else {
          alert("can't save records.");
        }

      }
    });
  });



  //----------------------------------------- for adding staff type  --------------------------------------------------------------------
  $("#add_staff_type_btn").on("click", function (add_staff_type_btn) {
    add_staff_type_btn.preventDefault();
    let staff_type_name = $('#staff_type_name').val();
    if (staff_type_name.trim() !== '') {
      $.ajax({
        url: "ajax.php",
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


  //------------------------------------------ for adding Branch  --------------------------------------------------------------------
  $("#branch_add_btn").on("click", function (branch_add_btn) {
    branch_add_btn.preventDefault();
    let branch_name = $('#branch_name').val();
    let branch_description = $('#branch_description').val();
    if (branch_name.trim() !== '' && branch_description.trim() !== '') {
      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: $('#branch_add_form_id').serialize(),
        success: function (data) {
          if (data == 1) {
            alert('data added successfully');
            $('#branch_add_form_id').trigger('reset');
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


  //----------------------------------------- for adding Staff To Team  --------------------------------------------------------------------
  $("#team_add_btn").on("click", function (team_add_btn) {
    team_add_btn.preventDefault();
    let team_staff_member_login_id = $('#team_staff_member_login_id').val();
    let team_staff_branch_id = $('#team_staff_branch_id').val();
    let team_staff_type_id = $('#team_staff_type_id').val();
    if (team_staff_member_login_id.trim() !== '' && team_staff_branch_id.trim() !== '' && team_staff_type_id.trim() !== '') {
      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: $('#team_form_id').serialize(),
        success: function (data) {
          if (data == 1) {
            alert('data added successfully');
            $('#team_form_id').trigger('reset');

          } else if (data == 2) {
            alert('already available at this profile and branch this staff');
          } else {
            alert("can't save records.");
          }

        }
      });
    } else {
      alert("Pls add data.");
    }
  });



  //----------------------------------------- for view staff details  --------------------------------------------------------------------
  $(".staff_details_data_table_id").on("click", function () {
    let staff_details_login_id = $(this).data('staff_details_data_table_id');

    $.ajax({
      url: "ajax.php?type=staff_details_login_id",
      type: "POST",
      data: { staff_details_login_id: staff_details_login_id },
      success: function (data) {
        $("#staff_details_modal_id").html(data);
      }
    });
  });


  // ---------------------------------------- using ajax for lead adding -----------------------
  $('#add_lead_btn').on("click", function (add_lead) {
    add_lead.preventDefault();

    $.ajax({
      url: "ajax_data.php",
      type: "POST",
      data: $('#add_lead_form_id').serialize(),

      success: function (data) {
        if (data == 1) {
          $("#add_lead_form_id").trigger("reset");
          alert("save records.");
        } else if (data == 2) {
          alert("save records.");
          $("#add_lead_form_id").trigger("reset");
          window.location.href = "view-project.php";
        } else {
          alert("cant save records.");
        }

      }
    });
  });


  // ----------------------------------------- deleting staff type ------------------------------
  $(document).on("click", ".staff_type_delete_btn", function () {

    if (confirm('sure to delete .?')) {
      let staff_type_id = $(this).data('staff_type_id');
      let this_id = this;

      $.ajax({
        url: "ajax.php",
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
        url: "ajax.php",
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


  // ----------------------------------------- Collaborator selector data fatch by ajax -----------------------------------------------
  function collaborator_load(collaborator_type_name, collaborator_id) {
    $.ajax({
      url: "ajax_coll_selector.php",
      type: "POST",
      data: {
        collaborator_type_name: collaborator_type_name,
        collaborator_id: collaborator_id
      },
      success: function (data) {
        if (collaborator_type_name == 'collaborator_type_name_data') {
          $("#collaborator_select_id").html(data);
        } else {
          $("#collaborator_type_select_id").append(data);
        }
      }
    });

  }

  collaborator_load();

  $("#collaborator_type_select_id").on("change", function () {
    let collaborator_type_select_id = $("#collaborator_type_select_id").val();
    collaborator_load("collaborator_type_name_data", collaborator_type_select_id);
  })



  // -------------------------------------------- adding task assignee ---------------------------------------------------------

  $("#task_assignee_add_btn").on("click", function (event) {
    event.preventDefault();

    var formData = new FormData($('#task_assignee_form_id')[0]);

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (data) {
        if (data == 1) {
          $("#task_assignee_form_id").trigger("reset");
          alert('Task add successfully');

        } else {
          alert("can't Add.");
        }
      }
    });
  });


  //--------------------------------------------- for view Task Assignee details  --------------------------------------------------------------------
  $(".task_assignee_table_id").on("click", function () {
    let task_assignee_table_id = $(this).data('task_assignee_table_id');

    $.ajax({
      url: "ajax.php?type=task_assignee_table_id",
      type: "POST",
      data: { task_assignee_table_id: task_assignee_table_id },
      success: function (data) {
        $("#task_assignee_details_modal_id").html(data);
      }
    });
  });



  //---------------------------------------------- for view Task Comments --------------------------------------------------------------------

  $(".task_assignee_table_id_comment").on("click", function () {
    let task_assignee_table_id_comment = $(this).data('task_assignee_table_id_comment');
    load_comment_table(task_assignee_table_id_comment);
  });



  // ---------------------------------------- comment modal load function ------------------------------------------------------------

  function load_comment_table(task_table_id_variable) {
    $.ajax({
      url: "ajax.php?type=task_assignee_table_id_comment",
      type: "POST",
      data: { task_assignee_table_id_comment: task_table_id_variable },
      success: function (data) {
        $("#task_assignee_comment_modal_id").html(data);
      }
    });

  }

  // ---------------------------------------------- adding comment --------------------------------------------------------------------

  $("#task_comment_send_btn").on("click", function (event) {
    event.preventDefault();

    let task_assignee_table_id_comment = $('#task_assignee_table_id_comment').val();
    let comment_user_id = $('#comment_user_id').val();
    let task_comment = $('#task_comment').val();


    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
        task_assignee_table_id_comment: task_assignee_table_id_comment,
        comment_user_id: comment_user_id,
        task_comment: task_comment,
      },
      success: function (data) {
        if (data == 1) {
          $("#task_comment_form_id").trigger("reset");
          alert('Task comment successfully');
          load_comment_table(task_assignee_table_id_comment);

        } else {
          alert("can't add comment.");
        }

      }
    });
  });


  $("#task_comment_cancel_btn").on("click", function (event) {
    event.preventDefault();
    $("#task_comment_form_id").trigger("reset");
  });



































});