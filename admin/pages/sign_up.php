<!--Body Starts Here-->
<div class="main">
            <div class="content">
                <div class="report">

                    <form method="post" action="" class="forms">
                        <h2>Add Users</h2>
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
                        <span class="name">App Name</span>
                        <input type="text" name="app_name" value="Online Exam System" placeholder="App Name" required="true" /> <br />

                        <span class="name">Email</span>
                        <input type="text" name="email" placeholder="Email Address" required="true" /><br />

                        <span class="name">UserName</span>
                        <input type="text" name="username" placeholder="Username" required="true" /><br />

                        <span class="name">Password</span>
                        <input type="text" name="password" placeholder="Password" required="true" /><br />
                        
                        <span class="name">Contact</span>
                        <input type="text" name="contact" placeholder="Contact" required="true" /><br />

                        <input type="submit" name="submit" value="Add Student" class="btn-add" style="margin-left: 15%;" />
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=index"><button type="button" class="btn-delete">Cancel</button></a>
                    </form>
                    <?php
                        if(isset($_POST['submit']))
                        {
                            //Getting Values from the form
                            $appname=$obj->sanitize($conn,$_POST['app_name']);
                            $email=$obj->sanitize($conn,$_POST['email']);
                            $username=$obj->sanitize($conn,$_POST['username']);
                            $password=$obj->sanitize($conn,$_POST['password']);
                            $contact=$obj->sanitize($conn,$_POST['contact']);
                            $added_date=date('Y-m-d');

                            //Backend Validation, Checking whether the input fields are empty or not
                            if(($appname||$email||$username||$password||$contact)==null)
                            {
                                //SET SSESSION Message
                                $_SESSION['validation']="<div class='error'>AppName or Email or Username or   is Empty.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=sign_up');
                            }

                            //Addding to the database
                            $tbl_name='tbl_app';
                            $data="app_name='$appname',
                                    email='$email',
                                    username='$username',
                                    password='$password',
                                    contact='$contact',
                                    added_date='$added_date',
                                    updated_date=''";
                            $query=$obj->insert_data($tbl_name,$data);
                            $res=$obj->execute_query($conn,$query);
                            if($res===true)
                            {
                                $_SESSION['add']="<div class='success'>New user successfully added.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=sign_up');
                            }
                            else
                            {
                                $_SESSION['add']="<div class='error'>Failed to add new user. Try again.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=sign_up');
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body Ends Here-->
