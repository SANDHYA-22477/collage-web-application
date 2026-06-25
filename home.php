
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBC  Enginnering College</title>
    <!-- Add Bootstrap CSS Link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <!-- Link to home.css -->
    <link rel="stylesheet" type="text/css" href="home.css">
    <link rel="stylesheet" href="style.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .content {
            min-height: calc(100% - (headerHeight + footerHeight)); /* Adjust for header and footer height */
        }
        </style>

</head>

<body>
     <!-- Navigation Bar -->
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <!-- Just an image -->
        <img src="logo.jpg" style="width: 50px; height: 50px;margin-left: 0px; margin-right: 10px; padding: 5;" alt="">
        <span class="company-name" style="margin-right: 100px; color: white;">NBC Engineering College</span>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item ">
                    <a class="nav-link" href="home.php"><strong>Home</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Events.php"><strong>Events</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admission.php"><strong>Admission</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="aboutus.php"><strong>About Us</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php "><strong>contact</strong></a>
                </li>
            </ul>

            <!-- Login and Signup Buttons -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="login.php"><strong>Login</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="reg.php"><strong>Registration</strong></a>
                </li>
            </ul>
        </div>
    </nav>
</header>

    </nav>
</header>
<div class="content">
    <h1>Welcome to NBC Engineering College </h1>
    <style>

    .collage img {
        width: 1000px; /* Adjust the width as needed */
        height: 500px; /* Adjust the height as needed */
    }

    .images-container img {
            width: 300px;
            height:250px;
        }

</style>  

<?php include 'admin/database.php'; ?>

<?php 
    $query = "SELECT * FROM home_image";
    $query_res = mysqli_query($conn, $query);

    $images = [];

    if ($query_res) {
        if (mysqli_num_rows($query_res) > 0) {
            while ($row = mysqli_fetch_assoc($query_res)) {
                $images[] = [
                    'data' => base64_encode($row['image']),
                    'format' => 'jpeg' // Assuming all images are in jpeg format
                ];
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Images Display</title>
    <style>
        .image-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 0; /* Add margin 0 */
        }

        .image-container img {
            width: 300px; /* Set desired width */
            height: auto; /* Maintain aspect ratio */
            margin: 10px; /* Add some spacing between images */
            display: block; /* Remove default inline spacing */
        }
    </style>
</head>
<body>
    <div class="images-container">
        <?php if (!empty($images)): ?>
            <?php foreach ($images as $image): ?>
                <img src="data:image/<?php echo $image['format']; ?>;base64,<?php echo $image['data']; ?>" alt="Image">
            <?php endforeach; ?>
        <?php else: ?>
            <p>No images available.</p>
        <?php endif; ?>
    </div>
</body>
</html>

                  
     
      
     


 

 

 <?php include'admin/database.php';?>
     
 <?php 
    $query = "SELECT * FROM home_banner";
    $query_res = mysqli_query($conn, $query);

    if ($query_res) { // Corrected this line
        if (mysqli_num_rows($query_res) > 0) {
            while ($row = mysqli_fetch_assoc($query_res)) {
                $imageData = base64_encode($row['image']); // Corrected this line
                $imageFormat = 'jpeg';
            }
        }
    }
?>


 

    <style>
        .bg-banner {
            background-image:url('data:image/<?php echo $imageFormat; ?>;base64,<?php echo $imageData; ?>'); 
            background-size: cover;
            background-position: center;
            color: #fff; /* Text color for the banner */
            height: 70vh; /* Full-screen height */
        }
    </style>

    <!-- Scrolling Menus Content -->
   
        <h1>course</h1>
        <div id="menuCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <!-- Menu Items 1-3 -->
                <div class="carousel-item active">
                    <div class="row">
                        <?php 
                            $query = "SELECT * FROM home_banner ";
                            $query_res = mysqli_query($conn, $query);
                        
                            if ($query_res) {
                                if (mysqli_num_rows($query_res) > 0) {
                                    while ($row = mysqli_fetch_assoc($query_res)) {
                                               $image = '<img src="data:image/jpg;charset=utf8;base64,' . base64_encode($row['image']) . '" />';
                        
                                            echo '<div class="col-md-4">
                                                    <div class="card">
                                                        ' . $image . '
                                                        <div class="card-body">
                                                          </div>
                                                    </div>
                                                </div>';
                                        
                                    }
                                }
                            }
                        
                        ?>
                        


                    </div>
                </div>
                          </div>
                           

     <?php include'footer.php';?>

</body>
</html>
