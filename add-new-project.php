


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add New Project</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <!--============= Icon Link========= -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <!--============= Icon Link========= -->

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
</head>

<body>

    <!--==================Sidebar Import Start=======================-->


    <?php

    include('sidebar.php')


    ?>




    <!--==================Sidebar Import End=======================-->


    <main id="main" class="main">


        <!--==================Header-topbar Import Start=======================-->

        <?php

        include('header-topbar.php')


        ?>
        <!--==================Header-topbar Import End=======================-->


        <div class="pagetitle">
            <h1>Create New Project</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Add New Project</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->

        <section class="project-new-area">
            <form class="row g-3 needs-validation" novalidate>
                <div class="col-md-12">
                    <label class="form-label">Project Title</label>
                    <input type="text" class="form-control" placeholder="e.g. Dashboard Design" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Project Description</label>
                    <textarea class="form-control" rows="4"></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Client Name</label>
                    <input type="text" class="form-control" placeholder="e.g. Dashboard Design" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Budget</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-0"> $ </span>
                        <input type="text" class="form-control" placeholder="e.g. $ 1,200.00" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Project Starting Date</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-0"> <i class="uil uil-calender"></i></span>
                        <input type="date" class="form-control" placeholder="e.g. $ 1,200.00" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Project Deadline</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-0"> <i class="uil uil-calender"></i> </span>
                        <input type="date" class="form-control" placeholder="e.g. $ 1,200.00" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label"> Team</label>
                        <select class="form-select" aria-label="Default select example">
                            <option value="Vishal Thakur">Vishal Thakur</option>
                            <option value="Yoginder Singh">Yoginder Singh</option>
                            <option value="Himani">Himani</option>
                            <option value="Lokesh">Lokesh</option>
                        </select>
                        <div class="member-list">
                            <div class="member-list-box">
                                <img src="images/connection-img.png" alt="">
                                Vishal Thakur
                                <button class="close" type="button"><i class="uil uil-multiply"></i></button>
                            </div>

                            <div class="member-list-box">
                                <img src="images/connection-img.png" alt="">
                                Yoginder Singh
                                <button class="close" type="button"><i class="uil uil-multiply"></i></button>
                            </div>

                            <div class="member-list-box">
                                <img src="images/connection-img.png" alt="">
                                Himani
                                <button class="close" type="button"><i class="uil uil-multiply"></i></button>
                            </div>

                            <div class="member-list-box">
                                <img src="images/connection-img.png" alt="">
                                Lokesh
                                <button class="close" type="button"><i class="uil uil-multiply"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Project Preview Image</label>
                    <div class="file-upload ">
                        <img src="images/download.png" class="preview-image" alt="Uploaded Image">
                        <span class="text-muted"> Drop Files Here Or
                            <span class="text-muted-2">Click To Upload</span>
                        </span>
                        <input type="file" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Attached Files</label>
                    <div class="file-upload ">
                        <img src="images/download.png" class="preview-image" alt="">
                        <span class="text-muted"> Drop Files Here Or
                            <span class="text-muted-2">Click To Upload</span>
                        </span>
                        <input type="file" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="main-btn-primary ">Submit Project</button>
                </div>
            </form>
        </section>















    </main>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

</body>

</html>