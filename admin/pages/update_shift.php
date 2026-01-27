<!--Body Starts Here-->
<?php 
            if(isset($_GET['id']))
            {
                $shift_id=$_GET['id'];
                //Getting VAlues fro the datadabase
                $tbl_name="tbl_shift";
                $where="shift_id=$shift_id";
                $query=$obj->select_data($tbl_name,$where);
                $res=$obj->execute_query($conn,$query);
                $count_rows=$obj->num_rows($res);
                if($count_rows==1)
                {
                    $row=$obj->fetch_data($res);
                    $shift_name=$row['shift_name'];
                }
                else
                {
                    header('location:'.SITEURL.'admin/index.php?page=shift');
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/index.php?page=shift');
            }
        ?>
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms">
                        <h2>Update Shift</h2>
                        <?php 
                            if(isset($_SESSION['update']))
                            {
                                echo $_SESSION['update'];
                                unset($_SESSION['update']);
                            }
                        ?>
                        <span class="name">Shift Title</span> 
                        <input type="text" name="shift_name" value="<?php echo $shift_name; ?>" required="true" /> <br />
                        
                        <br /> 
                        
                        <input type="submit" name="submit" value="Update Shift" class="btn-update" style="margin-left: 15%;" />
                        <button type="button" class="btn-delete">Cancel</button>
                    </form>
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            //echo "Clcked";
                            //Getting all the values from the forms
                            $shift_name=$obj->sanitize($conn,$_POST['shift_name']);
                            
                            $tbl_name='tbl_shift';
                            $data="shift_name='$shift_name'
                            ";
                            $where="shift_id='$shift_id'";
                            $query=$obj->update_data($tbl_name,$data,$where);
                            $res=$obj->execute_query($conn,$query);
                            if($res===true)
                            {
                                $_SESSION['update']="<div class='success'>Shift successfully updated.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=shift');
                            }
                            else
                            {
                                $_SESSION['update']="<div class='error'>Failed to update shift. Please try again.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=update_shift&id='.$shift_id);
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body Ends Here-->