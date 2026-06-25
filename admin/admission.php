<?php
session_start();
include(__DIR__ . '/database.php');
?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nbc college</title>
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
                <li class="nav-item ">
                    <a class="nav-link" href="home.php"><strong> Home </strong> </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="aboutus.php"><strong> About Us </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Events.php"><strong> Events</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admission.php"><strong> Admission </strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php"><strong> Contact</strong></a>
                </li>
                 
                <li class="nav-item">
                    <form action="logout.php" method="post">
                        <button type="submit" class="btn btn-link nav-link" name="logout"><strong>Logout</strong></button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    <?php 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $content = isset($_POST['text']) ? $_POST['text'] : '';

        // Use prepare statements to prevent SQL injection
         $query = "UPDATE admission_content SET image = ?, content = ?";
      // $query = "INSERT INTO admission_content (image, content) VALUES (?, ?)";
       $stmt = mysqli_prepare($conn, $query);

        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ss", $imageData, $content);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "Image and content uploaded and database updated successfully.";
        } else {
            echo "Error updating the database: " . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    }
}
?>
 <div class="container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
    <h4> admission Banner </h4>    
    <label for="image">Select Banner Image:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>  
        <br>
    <hr>
        <h4> admission Content </h4>
        <label for="image">admission</label>
        <textarea id="text" name="text" rows="3" cols="30" required></textarea>
        <br>
        <button class="submit">Update</button>

    </form>

    </div>
 </body>
 </html>

 <?php include 'database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Interface - Add Courses</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Add New Course</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="title">Course Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Course Description</label>
                <input type="text" class="form-control" id="description" name="description" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Course</button>
        </form>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $title = $_POST['title'];
            $description = $_POST['description'];

           // $query = "INSERT INTO admission_courses (title, description) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $title, $description);

            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success mt-4'>Course added successfully.</div>";
            } else {
                echo "<div class='alert alert-danger mt-4'>Error adding course: " . mysqli_error($conn) . "</div>";
            }
            mysqli_stmt_close($stmt);
        }
        ?>
    </div>
</body>
</html>

  
 