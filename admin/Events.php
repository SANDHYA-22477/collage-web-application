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
                    <a class="nav-link" href="contact.php"><strong>Contact</strong></a>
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

 
if (isset($_POST['banner_submit'])) {   
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {  
        $bannerimage = file_get_contents($_FILES['banner']['tmp_name']);

        // Use prepared statements to prevent SQL injection
        $query = "UPDATE  program_contant SET image = ?";
        $query = "INSERT INTO program_contant (image) VALUES (?)";
        $stmt = mysqli_prepare($conn, $query);

        // Bind parameters
        mysqli_stmt_bind_param($stmt, "s", $bannerimage);

        // Execute the statement
        $result = mysqli_stmt_execute($stmt);

        // Check if the query executed successfully
        if ($result) {
            echo "Banner image uploaded to the database successfully.";
        } else {
            echo "Error updating the database: " . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error uploading banner image.";
    }
}




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ((isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK)){
        $menuimage = file_get_contents($_FILES['image']['tmp_name']);
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';

        // Use prepared statements to prevent SQL injection
        $query = "INSERT INTO  program_events(image, title, description) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        // Bind parameters
        mysqli_stmt_bind_param($stmt, "sss",  $menuimage, $title, $description);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "Image and data uploaded to the database successfully.";
        } else {
            echo "Error updating the database: " . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    }
}


?>
 
 <div class="container">
        <form action="" method="post" enctype="multipart/form-data">
        <h4> Event's </h4> 
        <label for="image">Select Banner:</label>
        <br>
        <input type="file" id="banner" name="banner">
        <br>
        <button type="submit" name="banner_submit">Update</button>
        </form>
    </div>
    <hr>

    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <h4> Events </h4> 
        <label for="image">Select Menu image:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>
        <label for="text">title</label>
        <br>
        <input type="text" id="title" name="title">
        <br>
        <label for="description">description</label>
        <br>
        <input type="text" id="description" name="description">
        <br>
        <button type="submit" name="submit">Update</button>
        </form> 
    </div>
    <hr>
    <div class="container"> 
         <div class="row">
            <div class="col-12 contents">
                 <!-- Delete menu  -->
                 <?php 
    if (isset($_GET['delete'])) {
        $sno = isset($_GET['sno']) ? $_GET['sno'] : '';
    
        // Use prepared statements to prevent SQL injection
        $query = "DELETE FROM  program_events WHERE sno = ?";
        $stmt = mysqli_prepare($conn, $query);
    
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "i", $sno);
    
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "Record deleted successfully.";
        } else {
            echo "Error deleting the record: " . mysqli_error($conn);
        }
    
        // Close the statement
        mysqli_stmt_close($stmt);
    }
?>
                 
                    <?php 
                     $contents="SELECT * FROM  program_events";
                     $contents_res=mysqli_query($conn,$contents);
                     if($contents_res){
                        if(mysqli_num_rows($contents_res)){
                            while($row=mysqli_fetch_assoc($contents_res)){
                                echo '<tr>
                                <td><img src="data:image/jpg;charset=utf8;base64,' . base64_encode($row['image']) . '" /></td>
                                <td>' . $row['title'] . '</td>
                                <td>' . $row['description'] . '</td>
                                <td>
                                <a class="btn btn-primary" href="update.php?sno=' . $row['sno'] . '">Edit</a></td>
                                <td>  <a class="btn btn-danger" href="?delete=true&sno=' . $row['sno'] . '" onclick="return confirmDelete(' . $row['sno'] . ')">Delete</a></td>
                              </tr>';

                               
                            }
                        }
                     }
                    ?>
                    
                </tbody>
               </table>
              
            </div> 
        </div>
    </div>
    




    <?php
 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $menuimage = file_get_contents($_FILES['image']['tmp_name']);
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';

        // Use prepared statements to prevent SQL injection
       // $query = "INSERT INTO menu_content (image, title, description) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        // Check if the statement was prepared successfully
        if ($stmt) {
            // Bind parameters
            mysqli_stmt_bind_param($stmt, "sss", $menuimage, $title, $description);

            // Execute the statement
            if (mysqli_stmt_execute($stmt)) {
                echo "Image and data uploaded to the database successfully.";
            } else {
                echo "Error updating the database: " . mysqli_stmt_error($stmt);
            }

            // Close the statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing the statement: " . mysqli_error($conn);
        }
    } else {
        echo "File upload error: " . $_FILES['image']['error'];
    }
}
?>
 

    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <h4> facultys </h4> 
        <label for="image">Select Menu image:</label>
        <br>
        <input type="file" id="image" name="image">
        <br>
        <label for="text">title</label>
        <br>
        <input type="text" id="title" name="title">
        <br>
        <label for="description">description</label>
        <br>
        <input type="text" id="description" name="description">
        <br>
        <button type="submit" name="submit">Update</button>
        </form> 
    </div>
    <hr>
    <div class="container"> 
         <div class="row">
            <div class="col-12 contents">
                 <!-- Delete menu  -->
                 <?php 
    if (isset($_GET['delete'])) {
        $sno = isset($_GET['sno']) ? $_GET['sno'] : '';
    
        // Use prepared statements to prevent SQL injection
        $query = "DELETE FROM program_faculty WHERE sno = ?";
        $stmt = mysqli_prepare($conn, $query);
    
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "i", $sno);
    
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "Record deleted successfully.";
        } else {
            echo "Error deleting the record: " . mysqli_error($conn);
        }
    
        // Close the statement
        mysqli_stmt_close($stmt);
    }
?>
                
                    <?php 
                     $contents="SELECT * FROM program_faculty";
                     $contents_res=mysqli_query($conn,$contents);
                     if($contents_res){
                        if(mysqli_num_rows($contents_res)){
                            while($row=mysqli_fetch_assoc($contents_res)){
                                echo '<tr>
                                <td><img src="data:image/jpg;charset=utf8;base64,' . base64_encode($row['image']) . '" /></td>
                                <td>' . $row['title'] . '</td>
                                <td>' . $row['description'] . '</td>
                                <td>
                                <a class="btn btn-primary" href="update.php?sno=' . $row['sno'] . '">Edit</a></td>
                                <td>  <a class="btn btn-danger" href="?delete=true&sno=' . $row['sno'] . '" onclick="return confirmDelete(' . $row['sno'] . ')">Delete</a></td>
                              </tr>';

                               
                            }
                        }
                     }
                    ?>
                    
                </tbody>
               </table>
              
            </div> 
        </div>
    </div>

    <script>
    function confirmDelete(sno) {
        return confirm("Are you sure you want to delete the menu ");
    }
</script>

 </body>
 </html>











