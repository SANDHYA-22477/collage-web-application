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
        $query = "SELECT * FROM program_content";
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
        <img class="program_contact" src="data:image/<?php echo $imageFormat; ?>;base64,<?php echo $imageData; ?>" alt="Abouts Banner">
        <div class="side-content left-content">
            <!-- Content for the left side if needed -->
        </div>
        <div class="side-content right-content">
            <!-- Content for the right side if needed -->
        </div>
    </div>

<!-- Add Custom CSS -->
<?php 
$query = "SELECT * FROM program_events";
$query_res = mysqli_query($conn, $query);

if ($query_res) { 
    if (mysqli_num_rows($query_res) > 0) {
        echo '<div class="container mt-5">
                <h2 class="text-left">Event\'s</h2>
                <div class="row">';

        while ($row = mysqli_fetch_assoc($query_res)) {
            // Assuming your database has columns 'image', 'title', and 'description'
            $imageData = base64_encode($row['image']); // Ensure image data is stored correctly
            $imageFormat = 'jpeg'; // Adjust if necessary based on your image format
            $title = htmlspecialchars($row['title']);
            $description = htmlspecialchars($row['description']);

            echo '<div class="col-md-4">
                    <div class="card">
                        <img src="data:image/' . $imageFormat . ';base64,' . $imageData . '" class="card-img-top" alt="' . $title . '">
                        <div class="card-body">
                            <h5 class="card-title">' . $title . '</h5>
                            <p class="card-text">' . $description . '</p>
                        </div>
                    </div>
                  </div>';
        }

        echo '  </div>
              </div>';
    }
}
?>



<!-- Add Custom CSS -->
<?php 
$query = "SELECT * FROM program_faculty";
$query_res = mysqli_query($conn, $query);

if ($query_res) { 
    if (mysqli_num_rows($query_res) > 0) {
        echo '<div class="container mt-5">
                <h2 class="text-left">Our Faculty</h2>
                <div class="row">';

        while ($row = mysqli_fetch_assoc($query_res)) {
            // Assuming your database has columns 'image', 'title', and 'description'
            $imageData = base64_encode($row['image']); // Ensure image data is stored correctly
            $imageFormat = 'jpeg'; // Adjust if necessary based on your image format
            $title = htmlspecialchars($row['title']);
            $description = htmlspecialchars($row['description']);

            echo '<div class="col-md-4">
                    <div class="card">
                        <img src="data:image/' . $imageFormat . ';base64,' . $imageData . '" class="card-img-top" alt="' . $title . '">
                        <div class="card-body">
                            <h5 class="card-title">' . $title . '</h5>
                            <p class="card-text">' . $description . '</p>
                        </div>
                    </div>
                  </div>';
        }

        echo '  </div>
              </div>';
    }
}
?>

<?php include 'footer.php'; ?>
</body>
</html>














