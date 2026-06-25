<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBC Engineering College</title>
    <!-- Add Bootstrap CSS Link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- CSS Files -->
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/abouts/about-1/assets/css/about-1.css" />
    <!-- Link to home.css -->
    <link rel="stylesheet" type="text/css" href="home.css">
    <!-- Custom CSS -->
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

        /* Custom CSS for image */
        .abouts-banner {
            width: 100%; /* Set the desired width */
            height: 900px; /* Maintain aspect ratio */
            margin: 0; /* Remove top margin */
            padding: 0; /* Remove padding */
        }

        /* Remove margin between navigation bar and banner */
        .navbar + .image-container {
            margin-top: 0;
        }

        /* Centering text */
        .text-left {
            text-align: left;
        }

        /* Adding padding to sections */
        .py-3 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
        
        .py-md-5 {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        .align-items-lg-center {
            align-items: center;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <?php include 'admin/database.php'; ?>
    <?php 
        $query = "SELECT * FROM aboutus_content";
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
    <div class="image-container">
        <img class="abouts-banner" src="data:image/<?php echo $imageFormat; ?>;base64,<?php echo $imageData; ?>" alt="Abouts Banner">
        <div class="side-content left-content">
            <!-- Content for the left side if needed -->
        </div>
        <div class="side-content right-content">
            <!-- Content for the right side if needed -->
        </div>
    </div>


 <?php include 'admin/database.php'; ?>
<?php
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch Chairman's message from the database
$query_chairman = "SELECT title1, image1, description1 FROM aboutus_image WHERE sno = 1";
$result_chairman = mysqli_query($conn, $query_chairman);

if ($result_chairman && mysqli_num_rows($result_chairman) > 0) {
    $row = mysqli_fetch_assoc($result_chairman);
    $title = $row['title1'];
    $imageData = base64_encode($row['image1']);
    $description = $row['description1'];
    $chairmanName = "Dr. Gopall Krishna"; // You might want to fetch this from the database if it's stored there.
} else {
    // Default values if no data found
    $title = "Chairman";
    $imageData = ""; // Placeholder if no image is found
    $description = "NBC has a distinctive mission and history that set us apart from other institutions when we started Bangalore Educational Trust almost two decades ago. We envisioned a new kind of academic institution-one that could put it, 'serve the times and the nation's needs.' Our efforts for innovating curriculum, percolating research culture, supporting our innovative student teams, and upgrading our infrastructure with a vision and commitment to move further on the pathways of excellence perhaps is what made NBC to climb to be a top-class institution in the region.";
    $chairmanName = "Dr. Gopall Krishna"; // Default name
}
?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Chairman and Principal Messages</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">

        <?php
        
         
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch Chairman's message
        $query_chairman = "SELECT title1, image1, description1 FROM aboutus_image WHERE sno = 1";
        $result_chairman = $conn->query($query_chairman);

        if ($result_chairman->num_rows > 0) {
            $row_chairman = $result_chairman->fetch_assoc();
            $chairmanTitle = $row_chairman['title1'];
            $chairmanImage = 'data:image/jpeg;base64,' . base64_encode($row_chairman['image1']);
            $chairmanDescription = $row_chairman['description1'];
        } else {
            $chairmanTitle = "Chairman";
            $chairmanImage = "a.jpg"; // default image if not found
            $chairmanDescription = "Chairman's message not available.";
        }

        // Fetch Principal's message
        $query_principal = "SELECT title2, image2, description2 FROM aboutus_image WHERE sno = 1";
        $result_principal = $conn->query($query_principal);

        if ($result_principal->num_rows > 0) {
            $row_principal = $result_principal->fetch_assoc();
            $principalTitle = $row_principal['title2'];
            $principalImage = 'data:image/jpeg;base64,' . base64_encode($row_principal['image2']);
            $principalDescription = $row_principal['description2'];
        } else {
            $principalTitle = "Principal";
            $principalImage = "b.jpg"; // default image if not found
            $principalDescription = "Principal's message not available.";
        }

        $conn->close();
        ?>

        <!-- Chairman's Message Section -->
        <section class="py-3 py-md-5">
            <div class="container">
                <div class="row gy-3 gy-md-4 gy-lg-0 align-items-lg-center">
                    <div class="col-12 col-lg-6 col-xl-5">
                        <h2 class="text-left"><?php echo $chairmanTitle; ?></h2>
                        <img class="img-fluid rounded" loading="lazy" src="<?php echo $chairmanImage; ?>" alt="Chairman">
                    </div>
                    <div class="col-12 col-lg-6 col-xl-7">
                        <div class="row justify-content-xl-center">
                            <div class="col-12 col-xl-11">
                                <p><?php echo $chairmanDescription; ?></p>
                                <p>Dr. Gopall Krishna</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Chairman's Message Section -->

        <!-- Principal's Message Section -->
        <section class="py-3 py-md-5">
            <div class="container">
                <div class="row gy-3 gy-md-4 gy-lg-0 align-items-lg-center">
                    <div class="col-12 col-lg-6 col-xl-5">
                        <h2 class="text-left"><?php echo $principalTitle; ?></h2>
                        <img class="img-fluid rounded" loading="lazy" src="<?php echo $principalImage; ?>" alt="Principal">
                    </div>
                    <div class="col-12 col-lg-6 col-xl-7">
                        <div class="row justify-content-xl-center">
                            <div class="col-12 col-xl-11">
                                <p><?php echo $principalDescription; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Principal's Message Section -->
    </div>
</body>
</html>
<?php include 'footer.php'; ?>
</body>
</html>