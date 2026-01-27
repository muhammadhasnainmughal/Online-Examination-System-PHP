<!--Body Starts Here-->
<div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms">
                        <h2>Add Shift</h2>
                        <?php 
                            if(isset($_SESSION['validation']))
                            {
                                echo $_SESSION['validation'];
                                unset($_SESSION['validation']);
                            }
                            if(isset($_SESSION['add']))
                            {
                                echo $_SESSION['add'];
                                unset($_SESSION['add']);
                            }
                        ?>
                        <span class="name">Shift Title</span> 
                        <input type="text" name="shift_name" placeholder="Shift Title" required="true" /> <br />
                        </br>
                        <input type="submit" name="submit" value="Add Shift" class="btn-add" style="margin-left: 15%;" />
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=shift">
                            <button type="button" class="btn-delete">Cancel</button>
                        </a>
                    </form>
                    
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            //echo "Clicked";
                            //Get Values froom the form
                            $shift_name=$obj->sanitize($conn,$_POST['shift_name']);
                            
                            //Normal PHP Validation
                            if(($shift_name==""))
                            {
                                $_SESSION['validation']="<div class='error'>Shift name is Empty.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=add_shift');
                            }
                            //Inserting into the database
                            $tbl_name='tbl_shift';
                            $data="shift_name='$shift_name'
                                    ";
                            //Query to Insert Data
                            $query=$obj->insert_data($tbl_name,$data);
                            $res=$obj->execute_query($conn,$query);
                            if($res===true)
                            {
                                //Success Message
                                $_SESSION['add']="<div class='success'>New shift successfully added.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=shift');
                            }
                            else
                            {
                                //FAil Message
                                $_SESSION['add']="<div class='error'>Failed to add new shift. Try again.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=add_');
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body Ends Here-->