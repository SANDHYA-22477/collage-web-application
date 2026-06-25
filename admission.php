<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="home.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Additional CSS style for the layout */
        .image-container {
            position: relative;
            text-align: center;
            margin-bottom: 20px; /* Add some spacing below the image */
        }

        .image-container img {
            width: 100%;
            height: auto;
        }

        .side-content {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            padding: 0px;
            color: white;
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
        }

        .left-content {
            left: 0;
        }

        .right-content {
            right: 0;
        }
    </style>
</head>
<body>

 

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <!-- Just an image -->
        <img src="logo.jpg" style="width: 50px; height: 50px;margin-left: 0px; margin-right: 5px;  padding: 0;" alt="">
         
        <span class="company-name" style="margin-right: 200px; color: white;">NBC Engineering College</span>

        <div class="collapse navbar-collapse"  id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item ">
                    <a class="nav-link" href="home.php"><strong> Home </strong> </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="Events.php"><strong>Events </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admission.php"><strong> Admission </strong></a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="aboutus.php"><strong> About Us </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php"><strong>contact</strong></a>
                </li>   
                
                <li class="nav-item">
                    <a class="nav-link" href="Enquiry.php"><strong>Enquiry</strong></a>
                </li>   

                

            </ul>
        </div>
    </nav>
</header>
 
</div>





<?php include 'admin/database.php'; ?>
     
<?php 
    $query = "SELECT * FROM admission_content";
    $query_res = mysqli_query($conn, $query);

    if ($query_res) {
        if (mysqli_num_rows($query_res) > 0) {
            while ($row = mysqli_fetch_assoc($query_res)) {
                $imageData = base64_encode($row['image']);
                $imageFormat = 'jpeg';
            }
        }
    }
?>

<?php include 'admin/database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Display</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .image-container {
            position: relative;
            text-align: center;
            color: white;
        }
        .side-content {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }
        .left-content {
            left: 10px;
        }
        .right-content {
            right: 10px;
        }
    </style>
</head>
<body>

<div class="image-container">
    <img src="data:image/<?php echo $imageFormat; ?>;base64,<?php echo $imageData; ?>" alt="Background Image" class="img-fluid">
    <div class="side-content left-content">
        <!-- Content for the left side if needed -->
    </div>
    <div class="side-content right-content">
        <!-- Content for the right side if needed -->
    </div>
</div>

<div class="container mt-4 text-center">
    <h2>Apply Now</h2>
    <div class="row">
        <?php 
            $query = "SELECT * FROM admission_courses";
            $query_res = mysqli_query($conn, $query);

            if ($query_res && mysqli_num_rows($query_res) > 0) {
                // Fetch Bachelor's courses
                $bachelors_courses = [];
                $masters_courses = [];
                while ($row = mysqli_fetch_assoc($query_res)) {
                    if (strpos(strtolower($row['title']), 'bachelor') !== false) {
                        $bachelors_courses[] = $row['description'];
                    } elseif (strpos(strtolower($row['title']), 'master') !== false) {
                        $masters_courses[] = $row['description'];
                    }
                }

                echo '<div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Bachelor of Engineering</h5>';
                                foreach ($bachelors_courses as $course) {
                                    echo '<p>' . $course . '</p>';
                                }
                echo ' 
                <a href="enquiry.php">Apply now </a>   </div>
                        </div>
                    </div>';

                echo '<div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Master\'s of Engineering</h5>';
                                foreach ($masters_courses as $course) {
                                    echo '<p>' . $course . '</p>';
                                }
                echo ' 
                <a href="enquiry.php">Apply now </a>  </div>
                        </div>
                    </div>';
            } else {
                echo '<p>No courses available.</p>';
            }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

