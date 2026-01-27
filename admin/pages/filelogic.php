<?php
    $conn = mysqli_connect("localhost","root","","quizapp");


    if(isset($_POST['save']))
    {
        $filename = $_FILES['myfile']['name'];
        $destination = 'uploads/'.$filename;
        $extension = pathinfo($filename,PATHINFO_EXTENSION);
        $file = $_FILES['myfile']['tmp_name'];
        $size = $_FILES['myfile']['size'];

        if (!in_array($extension,['zip','pdf','png','docx','doc','xlsx','xls','txt','pptx','ppt','jpg'])) 
        {
        echo '<span style="color:red;text-align:center;">Your file extension must be .zip , .pdf , .png , .docx , .doc , .xlsx , xls , .txt , .pptx , .ppt or .jpg</span>';  
        }
        elseif($_FILES['myfile']['size']> 100000000)
        {
            echo '<span style="color:red;text-align:center;">files is too large</span>';
        }
        else
        {
            if(move_uploaded_file($file,$destination))
            {
                $sql="INSERT INTO files (name,size,downloads)
                VALUES('$filename','$size',0)";

                if(mysqli_query($conn,$sql))
                {
                    echo '<span style="color:green;text-align:center;">file uploaded successfully</span>';
                }
                else{
                    echo '<span style="color:red;text-align:center;">failed to upload file</span>';
                }
            }
        }
    }


if (isset($_GET['file_id']))
 {
    $id = $_GET['file_id'];
    $sql="SELECT * FROM files WHERE id=$id";
    $result= mysqli_query($conn,$sql);
    $file = mysqli_fetch_assoc($result);
    $filepath = 'uploads/' . $file['name'];

    if(file_exists($filepath))
    {
        header('Content-Type: application/octet-stream');
        header('Content-Description: File Transfer');
        header('Content-Disposition: attachment; filename='.basename($filepath));
        header('Expires: 0');
        header('Cashe-Control: must-revalidate');
        header('Pragma:public');
        header('Content-Length:'.filesize('uploads/'.$file['name']));
        readfile('uploads/'.$file['name']);
        $newCount = $file['downloads'] + 1;
        $updatQuery = "UPDATE files SET downloads=$newCount WHERE id=$id";
        mysqli_query($conn,$updatQuery);
        exit;
    }
}






?>
 