<?php
session_start();
include(__DIR__ . '/database.php');
?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nbc college</title>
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
                    <a class="nav-link" href="Home.php"><strong> Home </strong> </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="About us.php"><strong> About us </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Events.php"><strong> Events</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Admission.php"><strong> Admission</strong></a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="Contact.php"><strong> Contact</strong></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="Login.php"><strong> Login</strong></a>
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

        //$query = "UPDATE home_images SET image = '$imageData'";  
        $query ="INSERT INTO home_images (image) VALUES ('$imageData')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "Image uploaded and database updated successfully.";
        } else {
            echo "Error updating the database: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        
        
        <!-- Title Section -->
        <div class="card mt-4">
            <div class="card-header">
                <h2>Title Section</h2>
            </div>
            <div class="card-body">
                <form id="title-form" method="post" action="save_title.php">
                    <div class="form-group">
                        <label for="page-title">Page Title</label>
                        <input type="text" id="page-title" name="page_title" class="form-control" placeholder="Enter title here">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Title</button>
                </form>
            </div>
        </div>

        <!-- Images Section -->
        <div class="card mt-4">
            <div class="card-header">
                <h2>Images Section</h2>
            </div>
            <div class="card-body">
                <form id="image-form" method="post" action="upload_image.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="image-upload">Upload Image</label>
                        <input type="file" id="image-upload" name="image" class="form-control-file">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Image</button>
                </form>
            </div>
        </div>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['image'])) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $imageData = mysqli_real_escape_string($conn, $imageData);

        //$query = "UPDATE home_banner SET image = '$imageData'";  
        $query ="INSERT INTO home_banner (image) VALUES ('$imageData')";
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
    <h3> Home Banner </h3>
        <label for="image">Select image to upload:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>
        <button type="submit" name="submit">Update</button>
    </form>

    </div>
 </body>
 </html>