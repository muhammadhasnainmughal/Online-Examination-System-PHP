<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

  </head>
  <body>
    <div class="container">
        <div class = "row">
            <div class="col-md-12 mt-4">
                <div class="card">
                     <div class="card-header">
                        <h1 class="card-title">Search Students</h1>
                     </div>
                     <div class="card-body">
                        <form action = "" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="filter_value" class="form-control" placeholder="Search Record">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" name="filter_btn" class = "btn btn-primary">Search Record</button>
                                </div>
                            </div>        
                    </form>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">S.No</th>
      <th scope="col">Full Name</th>
      <th scope="col">Batch</th>
      <th scope="col">Shift</th>
      <th scope="col">Faulty</th>
      <th scope="col">Active</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
  <?php
                        if(isset($_SESSION['add']))
                        {
                            echo $_SESSION['add'];
                            unset($_SESSION['add']);
                        }
                        if(isset($_SESSION['update']))
                        {
                            echo $_SESSION['update'];
                            unset($_SESSION['update']);
                        }
                        if(isset($_SESSION['delete']))
                        {
                            echo $_SESSION['delete'];
                            unset($_SESSION['delete']);
                        }
                    ?>
<?php
  $connection = mysqli_connect("192.168.56.1", "root", "pass", "quizapp");
                        if(isset($_POST['filter_btn']))
                        {
                        $value_filter = $_POST['filter_value'];
                        $query = "SELECT * FROM tbl_student WHERE CONCAT(first_name,last_name,username,email,contact) LIKE '%$value_filter%'";
                        $query_run = mysqli_query($connection,$query);
                        if(mysqli_num_rows($query_run)>0)
                        {
                            while($row= mysqli_fetch_array($query_run))
                            {
                                $student_id=$row['student_id'];
                                $first_name=$row['first_name'];
                                $last_name=$row['last_name'];
                                $full_name=$first_name.' '.$last_name;
                                $email=$row['email'];
                                $contact=$row['contact'];
                                $faculty=$row['faculty'];
                                $is_active=$row['is_active'];
                                ?>
                            <tr>
                                <td><?php echo $row['student_id'];?></td>
                                <td><?php echo $full_name; ?></td>
                                <td><?php echo $row['email'];?></td>
                                <td><?php echo $row['contact'];?></td>
                                <td><?php 
                                            //Get FAculty Name from faculty_id
                                            $tbl_name2="tbl_faculty";
                                            $faculty_name=$obj->get_facultyname($tbl_name2,$faculty,$connection); 
                                            echo $faculty_name;
                                        ?></td>
                                <td><?php echo $is_active; ?></td>
                                    <td>
                                        <a href="<?php echo SITEURL; ?>admin/index.php?page=update_student&student_id=<?php echo $student_id; ?>"><button type="button" class="btn-update">UPDATE</button></a> 
                                        <a href="<?php echo SITEURL; ?>admin/pages/delete.php?id=<?php echo $student_id; ?>&page=students"><button type="button" class="btn-delete" onclick="return confirm('Are you sure?')">DELETE</button></a>
                                    </td>

                            </tr>
                            <?php      

                            }
                        }
                        else
                        {
                            echo "<tr><td colspan='7'><div class='error'>No Students Added Yet.</div></tr></td>";
                        }
                    }
                        ?>
  </tbody>
</table>
                     </div>
                </div>
            </div>
</div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
</body>
</html>