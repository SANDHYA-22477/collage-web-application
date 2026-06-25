<?php
session_start();
include(__DIR__ . '/database.php');
?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contact form</title>
     <!-- Add Bootstrap CSS Link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
 </head>
 <body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="home.php"><strong> Home </strong> </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="aboutus.php"><strong> About Us </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Events.php"><strong> Events</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admission.php"><strong> Admission</strong></a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="contact.php"><strong> Contact</strong></a>
                </li>

                 
    
                <li class="nav-item">
                    <form action="logout.php" method="post">
                        <button type="submit" class="btn btn-link nav-link" name="Logout"><strong>Logout</strong></button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    <?php 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['image'])) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $imageData = mysqli_real_escape_string($conn, $imageData);

        $query = "UPDATE contact_banner SET image = '$imageData'";  
        //$query ="INSERT INTO contact_banner (image) VALUES ('$imageData')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "Image uploaded and database updated successfully.";
        } else {
            echo "Error updating the database: " . mysqli_error($conn);
        }
    }
}
?>
 <div class="container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
    <h3> contact Banner </h3>
        <label for="image">Select image to upload:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>
        <button type="submit" name="submit">Update</button>
    </form>

    </div>
 </body>
 </html>