<?php 
    $target_dir = "uploads/"; 
    $target_file = $target_dir . basename($_FILES["image"]["name"]); 

    if(isset($_POST["submit"])) { 
        // Move uploaded file to server folder 
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) { 
            echo "Image uploaded successfully.<br>"; 

            // Display original image 
            echo "<h3>Original Image:</h3>"; 
            echo "<img src='$target_file' width='300'><br><br>"; 

            // Create thumbnail 
            $source = imagecreatefromjpeg($target_file); 
            $width = imagesx($source); 
            $height = imagesy($source); 
            $thumb_width = 100; 
            $thumb_height = 100; 
            $thumbnail = imagecreatetruecolor($thumb_width, $thumb_height); 

            imagecopyresized($thumbnail, $source, 0, 0, 0, 0,  
                            $thumb_width, $thumb_height,  
                            $width, $height); 
                            
            $thumb_path = $target_dir . "thumb_" . basename($_FILES["image"]["name"]); 
            imagejpeg($thumbnail, $thumb_path); 
            echo "<h3>Thumbnail Image:</h3>"; 
            echo "<img src='$thumb_path'>"; 
        } else { 
            echo "Error uploading file."; 
        } 
    } 
?>