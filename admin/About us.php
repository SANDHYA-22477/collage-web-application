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
                    <a class="nav-link" href="contact.php"><strong> contact</strong></a>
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
        // $query = "UPDATE aboutus_content SET image = ?, content = ?";
       $query = "INSERT INTO aboutus_content (image, content) VALUES (?, ?)";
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
    <h4> aboutus Banner </h4>    
    <label for="image">Select Banner Image:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>  
        <br>
    <hr>
        <h4> AboutUs Content </h4>
        <label for="image">aboutus</label>
        <textarea id="text" name="text" rows="3" cols="30" required></textarea>
        <br>
        <button class="submit">Update</button>

    </form>

    </div>
 </body>
 </html>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Chairman's Message</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Upload or Update Chairman's Message</h2>
        <?php
         

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && isset($_POST['title']) && isset($_POST['description'])) {
                $image = file_get_contents($_FILES['image']['tmp_name']);
                $title = $_POST['title'];
                $description = $_POST['description'];

                // Check if Chairman's message already exists in the database
                $query_check = "SELECT * FROM aboutus_image";
                $result_check = mysqli_query($conn, $query_check);

                if (mysqli_num_rows($result_check) > 0) {
                    // Update existing Chairman's message
                    $query_update = "UPDATE aboutus_image SET image1=?, title1=?, description1=?";
                    $stmt_update = mysqli_prepare($conn, $query_update);
                    mysqli_stmt_bind_param($stmt_update, "sss", $image, $title, $description);

                    if (mysqli_stmt_execute($stmt_update)) {
                        echo "<div class='alert alert-success'>Chairman's message updated successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error updating Chairman's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_update);
                } else {
                    // Insert new Chairman's message
                    $query_insert = "INSERT INTO your_table_name (image1, title1, description1) VALUES (?, ?, ?)";
                    $stmt_insert = mysqli_prepare($conn, $query_insert);
                    mysqli_stmt_bind_param($stmt_insert, "sss", $image, $title, $description);

                    if (mysqli_stmt_execute($stmt_insert)) {
                        echo "<div class='alert alert-success'>Chairman's message uploaded successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error uploading Chairman's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_insert);
                }
            } else {
                echo "<div class='alert alert-danger'>Please provide image, title, and description for Chairman's message.</div>";
            }
        }
        ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="image">Chairman's Image</label>
                <input type="file" name="image" id="image" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Upload/Update</button>
        </form>
    </div>
</body>
</html>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Chairman's and Principal's Messages</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Upload or Update Chairman's and Principal's Messages</h2>
        <?php
         

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $uploadSuccess = true;

            if (isset($_FILES['image1']) && $_FILES['image1']['error'] === UPLOAD_ERR_OK && 
                isset($_POST['title1']) && isset($_POST['description1'])) {

                $image1 = file_get_contents($_FILES['image1']['tmp_name']);
                $title1 = $_POST['title1'];
                $description1 = $_POST['description1'];

                // Check if Chairman's message already exists in the database
                $query_check1 = "SELECT * FROM aboutus_image WHERE sno = 1";
                $result_check1 = mysqli_query($conn, $query_check1);

                if (mysqli_num_rows($result_check1) > 0) {
                    // Update existing Chairman's message
                    $query_update1 = "UPDATE aboutus_image SET image1=?, title1=?, description1=? WHERE sno = 1";
                    $stmt_update1 = mysqli_prepare($conn, $query_update1);
                    mysqli_stmt_bind_param($stmt_update1, "bss", $image1, $title1, $description1);

                    if (!mysqli_stmt_execute($stmt_update1)) {
                        $uploadSuccess = false;
                        echo "<div class='alert alert-danger'>Error updating Chairman's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_update1);
                } else {
                    // Insert new Chairman's message
                    $query_insert1 = "INSERT INTO aboutus_image (sno, image1, title1, description1) VALUES (1, ?, ?, ?)";
                    $stmt_insert1 = mysqli_prepare($conn, $query_insert1);
                    mysqli_stmt_bind_param($stmt_insert1, "bss", $image1, $title1, $description1);

                    if (!mysqli_stmt_execute($stmt_insert1)) {
                        $uploadSuccess = false;
                        echo "<div class='alert alert-danger'>Error uploading Chairman's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_insert1);
                }
            } else {
                $uploadSuccess = false;
                echo "<div class='alert alert-danger'>Please provide image, title, and description for Chairman's message.</div>";
            }

            if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK && 
                isset($_POST['title2']) && isset($_POST['description2'])) {

                $image2 = file_get_contents($_FILES['image2']['tmp_name']);
                $title2 = $_POST['title2'];
                $description2 = $_POST['description2'];

                // Check if Principal's message already exists in the database
                $query_check2 = "SELECT * FROM aboutus_image WHERE sno = 2";
                $result_check2 = mysqli_query($conn, $query_check2);

                if (mysqli_num_rows($result_check2) > 0) {
                    // Update existing Principal's message
                    $query_update2 = "UPDATE aboutus_image SET image2=?, title2=?, description2=? WHERE sno = 2";
                    $stmt_update2 = mysqli_prepare($conn, $query_update2);
                    mysqli_stmt_bind_param($stmt_update2, "bss", $image2, $title2, $description2);

                    if (!mysqli_stmt_execute($stmt_update2)) {
                        $uploadSuccess = false;
                        echo "<div class='alert alert-danger'>Error updating Principal's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_update2);
                } else {
                    // Insert new Principal's message
                    $query_insert2 = "INSERT INTO aboutus_image (sno, image2, title2, description2) VALUES (2, ?, ?, ?)";
                    $stmt_insert2 = mysqli_prepare($conn, $query_insert2);
                    mysqli_stmt_bind_param($stmt_insert2, "bss", $image2, $title2, $description2);

                    if (!mysqli_stmt_execute($stmt_insert2)) {
                        $uploadSuccess = false;
                        echo "<div class='alert alert-danger'>Error uploading Principal's message: " . mysqli_error($conn) . "</div>";
                    }
                    mysqli_stmt_close($stmt_insert2);
                }
            } else {
                $uploadSuccess = false;
                echo "<div class='alert alert-danger'>Please provide image, title, and description for Principal's message.</div>";
            }

            if ($uploadSuccess) {
                echo "<div class='alert alert-success'>Messages uploaded/updated successfully.</div>";
            }
        }
        ?>
        <form method="POST" enctype="multipart/form-data">
            <h3>Chairman's Message</h3>
            <div class="form-group">
                <label for="title1">Title</label>
                <input type="text" name="title1" id="title1" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="image1">Chairman's Image</label>
                <input type="file" name="image1" id="image1" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description1">Description</label>
                <textarea name="description1" id="description1" class="form-control" rows="5" required></textarea>
            </div>

            <h3>Principal's Message</h3>
            <div class="form-group">
                <label for="title2">Title</label>
                <input type="text" name="title2" id="title2" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="image2">Principal's Image</label>
                <input type="file" name="image2" id="image2" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description2">Description</label>
                <textarea name="description2" id="description2" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Upload/Update</button>
        </form>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>

  
