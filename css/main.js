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


 


$(document).ready(function () {
  // --------------------------------------- hide ------------------------------------------------------
  $("#task_comment_reply_form_id").hide();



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


  // ------------------------------------- load project total task ------------------------------------------------
  function load_project_total_task(project_id_total_task) {
    $.ajax({
      url: "ajax.php?type=load_project_total_task",
      type: "POST",
      data: { project_id_total_task: project_id_total_task },
      success: function (data) {
        $("#project_total_task_id").html(data);
        // $("#project_total_task_id_for_progress_bar").html(data);
      }
    });
  }

  // ------------------------------------- load project completed task ------------------------------------------------
  function load_project_total_completed_task(project_id_total_completed_task) {
    $.ajax({
      url: "ajax.php?type=load_project_total_completed_task",
      type: "POST",
      data: { project_id_total_completed_task: project_id_total_completed_task },
      success: function (data) {
        $("#project_total_completed_task_id").html(data);
        // $("#project_total_completed_task_id_for_progress_bar").html(data);
      }
    });
  }

  // ------------------------------------- load project Progress Bar And Percentage  ------------------------------------------------


  // function load_project_progress_percentage_bar(project_id_progress_percentage_bar) {
  //   $.ajax({
  //     url: "ajax.php?type=load_project_progress_percentage_bar",
  //     type: "POST",
  //     data: { project_id_progress_percentage_bar: project_id_progress_percentage_bar },
  //     success: function (data) {
  //       $("#project_progress_percentage_bar").html(data);
  //       new_completed = $("#project_total_completed_task_id").val();
  //       new_pending = $("#panding_task_id").val();
  //       function task_chart_fun(new_pending, new_completed) {

  //         var pending = new_pending;
  //         var completed = new_completed;

  //       }
  //       task_chart_fun(pending, completed);
  //     }
  //   });
  // }

  function load_project_progress_percentage_bar(project_id_progress_percentage_bar) {
    $.ajax({
      url: "ajax.php?type=load_project_progress_percentage_bar",
      type: "POST",
      data: { project_id_progress_percentage_bar: project_id_progress_percentage_bar },
      success: function (data) {
        $("#project_progress_percentage_bar").html(data);
        const new_completed = parseInt($("#project_total_completed_task_id").val());
        const new_pending = parseInt($("#panding_task_id").val());

        updateChart(new_pending, new_completed);
      }
    });
  }

  function updateChart(new_pending, new_completed) {
    projectProgressChart.data.datasets[0].data = [new_pending, new_completed];
    projectProgressChart.update();
  }




  // --------------------------------------- calling function -----------------------------------------------------
  load_staff_type_table();
  load_branch_table();
  let task_assignee_project_id = $("#task_assignee_project_id").val();
  load_task_list_table(task_assignee_project_id);
  load_project_total_task(task_assignee_project_id);
  load_project_total_completed_task(task_assignee_project_id);
  load_project_progress_percentage_bar(task_assignee_project_id);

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

  // -------------------------------------- load staff state and country ----------------------------------------------------------
  function load_staff_country_state(country_or_state, id) {
    $.ajax({
      url: "ajax_staff_country_state_select.php",
      type: "POST",
      data: {
        country_or_state: country_or_state,
        id: id
      },
      success: function (data) {
        if (country_or_state == 'state') {
          $("#staff_details_state").html(data);
        } else {
          $("#staff_details_country").append(data);
        }
      }
    });
  }

  load_staff_country_state();

  $("#staff_details_country").on("change", function () {
    let id = $("#staff_details_country").val();
    load_staff_country_state("state", id);
  })


  // ----------------------------- Meetings type selector and Meetings for selector data fatch by ajax --------------------------------------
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
          $(document)("#meeting_type_dependent_select_id").html(data);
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


  // ----------------------------- for Meetings selector data fatch by ajax (view all meeting edit meeting) --------------------------------------
  function edit_meeting_type_load(meeting_type_id, meeting_with_id) {
    $.ajax({
      url: "ajax.php?type=edit_meeting_type_load",
      type: "POST",
      data: {
        meeting_type_id: meeting_type_id,
        meeting_with_id: meeting_with_id
      },
      success: function (data1) {
        $("#meeting_type_dependent_select_id_update").html(data1);

      }
    });

  }

  $(document).on("change", "#meeting_type_select_id_update", function () {

    let meeting_type_id_update = $(this).val();
    let meeting_with_id_update = "";

    edit_meeting_type_load(meeting_type_id_update, meeting_with_id_update);
  })


  //------------------------------------------ for adding meeting  --------------------------------------------------------------------
  // $("#add_meeting_btn").on("click", function (add_meeting_data) {
  //   add_meeting_data.preventDefault();
  //   $.ajax({
  //     url: "ajax.php",
  //     type: "POST",
  //     data: $('#eventForm').serialize(),
  //     success: function (data) {
  //       if (data == 1) {
  //         alert('data added successfully');
  //         $('#eventForm').trigger('reset');
  //         location.reload();


  //       } else {
  //         alert("can't save records.");
  //       }

  //     }
  //   });
  // });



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

  // ------------------------------------------ Staff Type Status Change -----------------------------------------
  $(document).on("click", ".staff_type_status_btn", function () {
    let staff_type_status_id = $(this).data('staff_type_status_id');

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
        staff_type_status_id: staff_type_status_id,
      },
      success: function (data) {
        if (data == 1) {
          load_staff_type_table();
        } else {
          alert("can't change record status.");
        }
      }
    });


  });

  // ------------------------------------------ Staff Type Update Form View -----------------------------------------
  $(document).on("click", ".staff_type_update_btn", function (event) {
    event.preventDefault();

    let staff_type_update_id = $(this).data('staff_type_update_id');

    $.ajax({
      url: "ajax.php?type=staff_type_update_id",
      type: "POST",
      data: {
        staff_type_update_id: staff_type_update_id,
      },
      success: function (data) {
        $("#add_staff_type_form_id").hide();
        $("#update_staff_type_form_id").show();
        $("#update_staff_type_form_id").html(data);
      }
    });

  });

  // ------------------------------------------ Staff Type Update data -----------------------------------------
  $(document).on("click", "#update_staff_type_btn", function (event) {
    event.preventDefault();

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $("#update_staff_type_form_id").serialize(),
      success: function (data) {
        if (data == 1) {

          $("#add_staff_type_form_id").show();
          $("#update_staff_type_form_id").hide();
          load_staff_type_table();
        } else {
          alert("can't Update record.");
        }

      }
    });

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

  //------------------------------------------ for adding Branch  --------------------------------------------------------------------
  $("#branch_add_btn").on("click", function (branch_add_btn) {
    branch_add_btn.preventDefault();
    let branch_name = $('#branch_name').val();
    if (branch_name.trim() !== '') {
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


  // ------------------------------------------ Branch Status Change -----------------------------------------
  $(document).on("click", ".branch_status_update_btn", function () {

    if (confirm('sure to Change Status...?')) {
      let branch_status_update_id = $(this).data('branch_status_update_id');

      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: {
          branch_status_update_id: branch_status_update_id,
        },
        success: function (data) {
          if (data == 1) {
            load_branch_table();
          } else {
            alert("can't change record status.");
          }
        }
      });
    }

  });

  // ------------------------------------------ Branch Update Form View -----------------------------------------
  $(document).on("click", ".branch_update_btn", function () {

    let branch_update_id = $(this).data('branch_update_id');

    $.ajax({
      url: "ajax.php?type=branch_update_id",
      type: "POST",
      data: {
        branch_update_id: branch_update_id,
      },
      success: function (data) {
        $("#branch_add_form_id").hide();
        $("#branch_update_form_id").show();
        $("#branch_update_form_id").html(data);
      }
    });

  });

  // ------------------------------------------ Branch Update data -----------------------------------------
  $(document).on("click", "#branch_Update_btn", function (event) {
    event.preventDefault();

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $("#branch_update_form_id").serialize(),
      success: function (data) {
        if (data == 1) {
          $("#branch_add_form_id").show();
          $("#branch_update_form_id").hide();
          load_branch_table();
        } else {
          alert("can't Update record.");
        }

      }
    });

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



  // --------------------------------------- load Task List table (In Project View) ------------------------------------------------
  function load_task_list_table(task_assignee_project_id) {
    $.ajax({
      url: "ajax.php?type=task_list_table",
      type: "POST",
      data: { task_assignee_project_id: task_assignee_project_id },
      success: function (data) {
        $("#task_list_table_id").html(data);
      }
    });
  }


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

          let task_assignee_project_id = $("#task_assignee_project_id").val();

          load_task_list_table(task_assignee_project_id);
          load_project_team_staff_table(task_assignee_project_id);
          load_project_total_task(task_assignee_project_id);
          load_project_progress_percentage_bar(task_assignee_project_id);
          load_project_activity_log(task_assignee_project_id);

          $("#task_assignee_form_id").trigger("reset");
          // $("#offcanvasRight").removeClass('show');
          // $(".offcanvas-backdrop").removeClass('show');
          $("#add_task_close_btn_id").click();
          alert('Task add successfully');

        } else {
          alert("can't Add.");
        }
      }
    });





  });


  //--------------------------------------------- for view Task Assignee details  --------------------------------------------------------------------
  $(document).on("click", ".task_assignee_table_id", function () {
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

  $(document).on("click", ".task_assignee_table_id_comment", function () {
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


    if (task_comment.trim() !== '') {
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
    } else {
      alert("Pls Add A Comment...");
    }
  });


  $("#task_comment_cancel_btn").on("click", function (event) {
    event.preventDefault();
    $("#task_comment_form_id").trigger("reset");
  });


  // --------------------------------------------- adding task comment reply ---------------------------------------------------------------

  $(document).on("click", ".task_comment_reply_btn_id", function (event) {
    event.preventDefault();
    $("#task_comment_form_id").hide();
    $("#task_comment_reply_form_id").show();

    let reply_to_name = $(this).data("reply_to_name");
    $("#reply_to_name").val('@' + reply_to_name);

    let reply_task_comment_table_id = $(this).val();
    $("#reply_task_comment_table_id").val(reply_task_comment_table_id);


  });


  $("#task_comment_reply_add_btn").on("click", function (event) {
    event.preventDefault();

    let task_comment_reply = $("#task_comment_reply").val();
    let reply_task_comment_table_id = $("#reply_task_comment_table_id").val();
    let task_comment_reply_to_staff_login_id = $("#reply_to_name").val();

    let task_assignee_table_id_comment = $('#task_assignee_table_id_comment').val();
    if (task_comment_reply.trim() !== '') {
      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: {
          reply_task_comment_table_id: reply_task_comment_table_id,
          task_comment_reply: task_comment_reply,
          task_comment_reply_to_staff_login_id: task_comment_reply_to_staff_login_id,

          task_assignee_table_id_comment: task_assignee_table_id_comment,
        },
        success: function (data) {
          if (data == 1) {

            $("#task_comment_reply_form_id").trigger("reset");
            $("#task_comment_form_id").show();
            $("#task_comment_reply_form_id").hide();
            alert('Task comment successfully');
            load_comment_table(task_assignee_table_id_comment);

          } else {
            alert("can't add comment.");
          }

        }
      });
    } else {
      alert("Pls Add A Comment...");
    }


  });



  $("#task_comment_reply_cancel_btn").on("click", function (event) {
    event.preventDefault();
    $("#task_comment_reply_form_id").trigger("reset");
    $("#task_comment_form_id").show();
    $("#task_comment_reply_form_id").hide();
  });


  //--------------------------------------------- for Update view Task Assignee details Form  --------------------------------------------------------------------
  $(document).on("click", ".task_assignee_table_id_update", function (event) {
    event.preventDefault();
    let task_assignee_table_id_update = $(this).data('task_assignee_table_id_update');

    $.ajax({
      url: "ajax.php?type=task_assignee_table_id_update",
      type: "POST",
      data: { task_assignee_table_id_update: task_assignee_table_id_update },
      success: function (data) {
        $("#task_assignee_update_form_id").html(data);
        // $("#collaborator_select_id_update").select2({});

      }

    });


  });

  //--------------------------------------------- for Update Task Assignee details Form  --------------------------------------------------------------------
  $(document).on("click", "#task_assignee_update_btn", function (event) {
    event.preventDefault();

    var formData = new FormData($('#task_assignee_update_form_id')[0]);

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (data) {
        if (data == 1) {
          let task_assignee_project_id = $("#task_assignee_project_id").val();
          load_task_list_table(task_assignee_project_id);
          load_project_team_staff_table(task_assignee_project_id);
          load_project_activity_log(task_assignee_project_id);

          $("#edit_task_close_btn").click();
          alert('Task Update successfully');

        } else {
          alert("can't Update.");
        }
      }
    });

  });


  // -------------------------------------------- task mark done/undone update -----------------------------------------------------------------------------------  
  $(document).on("click", "#task_assignee_status_id", function () {
    let task_assignee_table_id = $(this).val();

    $.ajax({
      url: "ajax.php?type=task_assignee_status_update",
      type: "POST",
      data: { task_assignee_table_id: task_assignee_table_id },
      success: function (data) {
        if (data == 1) {
          let task_assignee_project_id = $("#task_assignee_project_id").val();
          load_task_list_table(task_assignee_project_id);
          load_project_total_completed_task(task_assignee_project_id);
          load_project_progress_percentage_bar(task_assignee_project_id);

          load_project_activity_log(task_assignee_project_id);

        } else {
          alert("can't done... try again.");
        }

      }
    });

  });



  //------------------------------------------ for adding Collaborator --------------------------------------------------------------------

  $("#collaborators_add_btn_id").on("click", function (event) {
    event.preventDefault();

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $('#collaborators_form_id').serialize(),
      success: function (data) {
        if (data == 1) {
          $('#collaborators_form_id').trigger('reset');
          $project_id = $("#project_collaborator_lp_table_id").val();
          load_collaborators_table(project_id);
          alert('Collaborator added successfully');
        } else if (data == 2) {
          alert("Collaborator Already Added.");
        } else {
          alert("can't add Collaborator.");
        }

      }
    });

  });


  // --------------------------------------- load Collaborators table ------------------------------------------------
  function load_collaborators_table(project_id) {
    $.ajax({
      url: "ajax.php?type=collaborators_table",
      type: "POST",
      data: { project_id: project_id },
      success: function (data) {
        $("#collaborators_table_id").html(data);
      }
    });
  }

  // Load collaborators table on page load
  var project_id = $("#project_collaborator_lp_table_id").val();
  load_collaborators_table(project_id);


  // -------------------------------------- remove collaborator -----------------------------------------------------

  $(document).on("click", "#remove_collaborator_btn_class", function (event) {
    event.preventDefault();
    var remove_collaborator_btn_id = $(this).data("remove_collaborator_btn_id");

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: { remove_collaborator_btn_id: remove_collaborator_btn_id },
      success: function (data) {
        if (data == 1) {
          $project_id = $("#project_collaborator_lp_table_id").val();
          load_collaborators_table(project_id);

        } else {
          alert("can't remove Collaborator.");
        }

      }
    });

  });


  // -------------------------------------------- adding Project Attachments ---------------------------------------------------------
  $("#upload_project_attachments_btn").on("click", function (event) {
    event.preventDefault();

    // Get the input element for file upload
    var fileInput = $('#upload_project_attachments_form_id input[type="file"]');

    // Check if any file is selected
    if (!fileInput.get(0).files.length) {
      alert("Please select a file to upload.");
      return;
    }

    var formData = new FormData($('#upload_project_attachments_form_id')[0]);
    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (data) {
        if (data == 1) {
          $("#upload_project_attachments_form_id").trigger("reset");
          let project_attachments_lead_project_table_id = $("#project_attachments_lead_project_table_id").val();
          load_project_attachments_table(project_attachments_lead_project_table_id);
          load_project_activity_log(project_attachments_lead_project_table_id);
          alert('Attachments added successfully');
        } else {
          alert("Can't add Attachments.");
        }
      }
    });
  });

  // --------------------------------------- load Project Attachments table ------------------------------------------------

  function load_project_attachments_table(project_attachments_lead_project_table_id) {
    $.ajax({
      url: "ajax.php?type=load_project_attachments_table",
      type: "POST",
      data: { project_attachments_lead_project_table_id: project_attachments_lead_project_table_id },
      success: function (data) {
        $("#project_attachments_table_id").html(data);
      }
    });
  }

  let project_attachments_lead_project_table_id = $("#project_attachments_lead_project_table_id").val();
  load_project_attachments_table(project_attachments_lead_project_table_id);


  // --------------------------------------- load Project Team Members table ------------------------------------------------

  function load_project_team_staff_table(team_member_project_id) {
    $.ajax({
      url: "ajax.php?type=load_project_team_staff_table",
      type: "POST",
      data: { team_member_project_id: team_member_project_id },
      success: function (data) {
        $("#task_staff_table_id").html(data);
      }
    });
  }

  let team_member_project_id = $("#task_assignee_project_id").val();
  load_project_team_staff_table(team_member_project_id);


  // --------------------------------------- View staff details Update modal ------------------------------------------------
  $(".staff_details_data_table_id_update").on("click", function () {

    let staff_details_data_table_id_update = $(this).data('staff_details_data_table_id_update');

    $.ajax({
      url: "ajax.php?type=staff_details_data_table_id_update",
      type: "POST",
      data: { staff_details_data_table_id_update: staff_details_data_table_id_update },
      success: function (data) {
        $("#update_staff_details_form_id").html(data);
      }
    });

  });

  // -------------------------------------- update staff details -----------------------------------------------------------
  $(document).on("click", "#update_staff_btn", function () {

    $.ajax({

      url: "ajax.php",
      type: "POST",
      data: $("#update_staff_details_form_id").serialize(),
      success: function (data) {
        if (data == 1) {
          $("#close_update_staff_details_form_btn").click();
          location.reload();
          alert('Updated successfully...');
        } else {
          alert("Can't Updated...");
        }

      }

    });

  });


  // -------------------------------------- Disable staff -----------------------------------------------------------
  $(document).on("click", ".staff_details_data_table_id_disable", function () {
    let staff_details_data_table_id_disable = $(this).data("staff_details_data_table_id_disable");

    $.ajax({

      url: "ajax.php",
      type: "POST",
      data: { staff_details_data_table_id_disable: staff_details_data_table_id_disable },
      success: function (data) {
        if (data == 1) {
          location.reload();
          alert('Updated successfully...');
        } else {
          alert("Can't Updated...");
        }

      }

    });

  });


  // -------------------------------------- view disable staff ----------------------------------------------------
  $(document).on("click", "#archive_btn_id", function () {
    $("#active_staff_table_id").toggle();
    $("#disable_staff_table_id").toggle();
  });



  //----------------------------------------- for Edit(add) Staff To Team  --------------------------------------------------------------------
  $("#update_team_btn").on("click", function (update_team_btn) {
    update_team_btn.preventDefault();

    let update_team_staff_member_login_id = $('#update_team_staff_member_login_id').val();

    if (update_team_staff_member_login_id.trim() !== '') {

      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: $('#update_team_form_id').serialize(),
        success: function (data) {
          if (data == 1) {
            alert('data added successfully');
            $('#update_team_form_id').trigger('reset');

            let team_staff_branch_id = $("#branch_id_secure_decode").val();
            let team_staff_type_id = $("#staff_type_id_secure_decode").val();
            load_team_member_table(team_staff_branch_id, team_staff_type_id);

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


  // --------------------------------------- load Team Members table List ------------------------------------------------

  function load_team_member_table(team_staff_branch_id, team_staff_type_id) {
    $.ajax({
      url: "ajax.php?type=load_team_member_table",
      type: "POST",
      data: {
        team_staff_branch_id: team_staff_branch_id,
        team_staff_type_id: team_staff_type_id
      },
      success: function (data) {
        $("#team_member_table_id").html(data);
      }
    });
  }

  let team_staff_branch_id = $("#branch_id_secure_decode").val();
  let team_staff_type_id = $("#staff_type_id_secure_decode").val();
  load_team_member_table(team_staff_branch_id, team_staff_type_id);


  // -------------------------------------- Delete Team Member -----------------------------------------------------------
  $(document).on("click", ".team_data_table_delete_id", function () {
    let delete_team_data_table_id = $(this).data("team_data_table_delete_id");

    if (confirm('sure to delete.?')) {

      $.ajax({

        url: "ajax.php",
        type: "POST",
        data: { delete_team_data_table_id: delete_team_data_table_id },
        success: function (data) {
          if (data == 1) {

            let team_staff_branch_id = $("#branch_id_secure_decode").val();
            let team_staff_type_id = $("#staff_type_id_secure_decode").val();
            load_team_member_table(team_staff_branch_id, team_staff_type_id);

          } else {
            alert("Can't Deleted...");
          }

        }

      });
    }

  });


  // ------------------------------------- add project comment -------------------------------------------------------------
  $("#project_comment_add_btn_id").on("click", function () {

    let formdata = new FormData($("#project_comment_add_form_id")[0]);

    let project_comment = $('#project_comment').val();
    if (project_comment.trim() !== '') {

      $.ajax({

        url: "ajax.php",
        type: "POST",
        data: formdata,
        processData: false,
        contentType: false,
        success: function (data) {
          if (data == 1) {
            $("#project_comment_add_form_id").trigger("reset");
            let comment_project_id = $("#task_assignee_project_id").val();
            load_project_comment(comment_project_id);

          } else {
            alert("Can't Add comment");
          }

        }

      });
    } else {
      alert("comment if empty...")
    }

  });


  // --------------------------------------- load Project Comments ------------------------------------------------
  function load_project_comment(comment_project_id) {
    $.ajax({
      url: "ajax.php?type=load_project_comment",
      type: "POST",
      data: { comment_project_id: comment_project_id },
      success: function (data) {
        $("#project_comment_box_id").html(data);

        // Scroll to the bottom of the div after loading new comments
        $("#project_comment_box_id").scrollTop($("#project_comment_box_id")[0].scrollHeight);

      }
    });

  }

  let comment_project_id = $("#task_assignee_project_id").val();
  load_project_comment(comment_project_id);


  // --------------------------------------- project main comment reply form view ---------------------------------------------
  $(document).on("click", "#project_main_comment_reply_id", function (event) {
    event.preventDefault();
    let project_comment_table_id = $(this).data('project_comment_table_id');
    let project_comment_staff_login_id_reply = $(this).data('project_main_comment_reply_to_login_id');
    let project_main_comment_reply_to_name = $(this).data('project_main_comment_reply_to_name');

    $("#project_main_comment_reply_to_name").html(project_main_comment_reply_to_name);
    $("#project_comment_table_id_reply").val(project_comment_table_id);
    $("#project_comment_staff_login_id_reply").val(project_comment_staff_login_id_reply);
    $("#project_comment_reply_add_form_id").show();
    $("#project_comment_add_form_id").hide();

  });


  // --------------------------------------- project comment reply to reply form view ---------------------------------------------
  $(document).on("click", "#project_comment_reply_to_reply_id", function (event) {
    event.preventDefault();

    let reply_project_comment_table_id = $(this).data('reply_project_comment_table_id');
    let project_comment_reply_staff_login_id = $(this).data('project_comment_reply_staff_login_id');

    let project_comment_reply_to_reply_name = $(this).data('project_comment_reply_to_reply_name');
    $("#project_main_comment_reply_to_name").html(project_comment_reply_to_reply_name);

    $("#project_comment_table_id_reply").val(reply_project_comment_table_id);
    $("#project_comment_staff_login_id_reply").val(project_comment_reply_staff_login_id);

    $("#project_comment_reply_add_form_id").show();
    $("#project_comment_add_form_id").hide();

  });


  // --------------------------------------- project main comment reply form hide ---------------------------------------------
  $("#project_comment_reply_cancel_btn").on("click", function (event) {
    event.preventDefault();
    $("#project_comment_reply_add_form_id").trigger("reset");
    $("#project_comment_reply_add_form_id").hide();
    $("#project_comment_add_form_id").show();

  });


  // --------------------------------------- project main comment reply add ---------------------------------------------
  $("#project_comment_add_reply_btn_id").on("click", function (event) {
    event.preventDefault();

    let formdata = new FormData($("#project_comment_reply_add_form_id")[0]);

    let project_comment_reply = $('#project_comment_reply').val();
    if (project_comment_reply.trim() !== '') {

      $.ajax({

        url: "ajax.php",
        type: "POST",
        data: formdata,
        processData: false,
        contentType: false,
        success: function (data) {
          if (data == 1) {
            $("#project_comment_reply_add_form_id").trigger("reset");
            $("#project_comment_reply_add_form_id").hide();
            $("#project_comment_add_form_id").show();

            let comment_project_id = $("#task_assignee_project_id").val();
            load_project_comment(comment_project_id);

          } else {
            alert("Can't Add comment");
          }

        }

      });
    } else {
      alert("comment if empty...")
    }

  });


  // -------------------------------------- Delete project comment -----------------------------------------------------------
  $(document).on("click", ".delete_project_comment_btn", function (event) {
    event.preventDefault();
    let delete_project_comment_table_id = $(this).data("delete_project_comment_table_id");

    if (confirm('sure to delete.?')) {

      $.ajax({

        url: "ajax.php",
        type: "POST",
        data: { delete_project_comment_table_id: delete_project_comment_table_id },
        success: function (data) {
          if (data == 1) {
            let comment_project_id = $("#task_assignee_project_id").val();
            load_project_comment(comment_project_id);
          } else {
            alert("Can't Deleted...");
          }

        }

      });
    }

  });


  // -------------------------------------- Delete project comment Reply -----------------------------------------------------------
  $(document).on("click", ".delete_project_comment_reply_btn", function (event) {
    event.preventDefault();
    let delete_project_comment_reply_table_id = $(this).data("delete_project_comment_reply_table_id");

    if (confirm('sure to delete.?')) {

      $.ajax({

        url: "ajax.php",
        type: "POST",
        data: { delete_project_comment_reply_table_id: delete_project_comment_reply_table_id },
        success: function (data) {
          if (data == 1) {
            let comment_project_id = $("#task_assignee_project_id").val();
            load_project_comment(comment_project_id);
          } else {
            alert("Can't Deleted...");
          }

        }

      });
    }

  });


  // -------------------------------------- load project activity log ----------------------------------------------
  function load_project_activity_log(project_activity_project_id) {
    $.ajax({
      url: "ajax.php?type=load_project_activity_log",
      type: "POST",
      data: { project_activity_project_id: project_activity_project_id },
      success: function (data) {
        $("#project_activity_log_view_id").html(data);
      }
    });
  }

  let project_activity_project_id = $("#task_assignee_project_id").val();
  load_project_activity_log(project_activity_project_id);


  //--------------------------------------------- for view Project Meeting details  --------------------------------------------------------------------
  $(".meeting_data_table_id_class_btn").on("click", function () {
    let meeting_data_table_id = $(this).data('meeting_data_table_id');

    $.ajax({
      url: "ajax.php?type=project_meeting_data_view",
      type: "POST",
      data: { meeting_data_table_id: meeting_data_table_id },
      success: function (data) {
        $("#project_meeting_data_model_id").html(data);
      }
    });
  });


  //--------------------------------------------- for Meeting view --------------------------------------------------------------------
  $(".meeting_data_view_btn").on("click", function () {

    let meeting_data_view_id = $(this).data('meeting_data_view_id');

    $.ajax({
      url: "ajax.php?type=meeting_data_view",
      type: "POST",
      data: {
        meeting_data_view_id: meeting_data_view_id
      },
      success: function (data) {
        $("#meeting_view_modal_id").html(data);
      }
    });

  });

  //--------------------------------------------- for Meeting Delete --------------------------------------------------------------------
  $(".meeting_data_delete_btn").on("click", function () {

    let meeting_data_delete_id = $(this).data('meeting_data_delete_id');
    let this_id = $(this);

    if (confirm('sure to delete .?')) {
      $.ajax({
        url: "ajax.php",
        type: "POST",
        data: {
          meeting_data_delete_id: meeting_data_delete_id
        },
        success: function (data) {
          if (data == 1) {
            $(this_id).closest('tr').fadeOut();
          } else {
            alert("meeting can't delete");
          }

        }
      });
    }

  });

  //--------------------------------------------- for Meeting Edit(view) --------------------------------------------------------------------
  $(".meeting_data_edit_btn").on("click", function () {

    let meeting_data_edit_id = $(this).data('meeting_data_edit_id');
    let meeting_type_id = $(this).data('meeting_type_id');
    let meeting_with_id = $(this).data('meeting_with_id');

    $.ajax({
      url: "ajax.php?type=meeting_data_edit_form",
      type: "POST",
      data: {
        meeting_data_edit_id: meeting_data_edit_id,
        meeting_type_id: meeting_type_id,
        meeting_with_id: meeting_with_id
      },
      success: function (data) {
        $("#update_eventForm_id").html(data);
        edit_meeting_type_load(meeting_type_id, meeting_with_id);

      }
    });

  });


  // ------------------------------------------- for meeting data update ---------------------------------------------------------
  $(document).on("click", "#update_meeting_btn", function (event) {
    event.preventDefault();

    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: $("#update_eventForm_id").serialize(),
      success: function (data) {
        if (data == 1) {
          $("#update_event_form_close_btn_id").click();
          alert("data Updated Success...");
          location.reload();
        } else {
          alert("can't Update data... try again");
        }

      }

    });

  });

  // ------------------------------------------- disable/Active project ----------------------------------------------------------
  $(".project_disable_btn").on("click", function () {

    let project_disable_table_id = $(this).data('project_disable_table_id');


    $.ajax({
      url: "ajax.php",
      type: "POST",
      data: { project_disable_table_id: project_disable_table_id },
      success: function (data) {

        if (data == 1) {
          alert("Status updated");
          location.reload();
        } else {
          alert("can't updated");
        }

      }

    });

  });

  // -------------------------------------- view disable Project ----------------------------------------------------
  $(document).on("click", "#project_archive_btn_id", function () {
    $("#active_project_table_id").toggle();
    $("#disable_project_table_id").toggle();
    $("#active_project_list_heading").toggle();
    $("#disable_project_list_heading").toggle();

  });


  // --------------------------------------- announcement add ----------------------------------------------------------
  $(document).on("click", "#announcement_send_btn", function (event) {
    event.preventDefault();

    $.ajax({

      url: "ajax.php",
      type: "POST",
      data: $("#announcement_form_id").serialize(),
      success: function (data) {

        if (data == 1) {
          $('#announcement_form_id').trigger('reset');
          load_all_announcement();
          load_dashboard_announcement();
          alert("announcement added successfully");
        } else {
          alert("announcement can't add");
        }
      }

    });

  });


  // ----------------------------------------- load all announcement view ----------------------------------------------
  function load_all_announcement() {
    $.ajax({
      url: "ajax.php?type=load_all_announcement",
      type: "POST",
      success: function (data) {
        $("#view_all_announcement_div").html(data);
      }
    });
  }
  load_all_announcement();
















  // ------------------------------------ himani -----------------------------------------
  //..............................function
  // Event handler for adding expense mode
  $("#add_exp_mode_btn").on("click", function (add_exp_mode_btn) {
    add_exp_mode_btn.preventDefault();
    let exp_mode_names = $('#exp_mode_names').val();
    if (exp_mode_names.trim() !== '') {
      $.ajax({
        url: "ajax-exp-mode.php",
        type: "POST",
        data: $('#add_exp_mode_form_id').serialize(),
        success: function (data) {
          if (data == 1) {
            alert('data added successfully');
            $('#add_exp_mode_form_id').











              load_exp_mode_table();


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
  function load_exp_mode_table() {
    $.ajax({
      url: "ajax-exp-mode.php?type=exp_mode_table",
      type: "POST",
      success: function (data) {
        $("#exp_mode_table_id").html(data);
      }
    });
  }

  // Initial load of expense mode table
  load_exp_mode_table();

  // Event delegation for edit and delete buttons
  $('#exp_mode_table_id').on('click', '.exp_mode_delete_btn', function () {
    var exp_mode_id = $(this).data('exp_mode_id');
    // Handle delete operation here
  });

  $('#exp_mode_table_id').on('click', '#exp_mode_update_btn', function () {
    // Handle update operation here
  });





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
  $('#exp_type_table_id').on('click', '.exp_type_delete_btn', function () {
    var exp_type_id = $(this).data('exp_type_id');
    // Handle delete operation here
  });

  $('#exp_type_table_id').on('click', '#exp_type_update_btn', function () {
    // Handle update operation here
  });
  // ------------------------------------ himani -----------------------------------------






});







