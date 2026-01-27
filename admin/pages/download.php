<?php 
include 'filelogic.php';
$conn = mysqli_connect("localhost","root","","quizapp");
$sql = "SELECT * FROM files";
$result = mysqli_query($conn,$sql);
$files = mysqli_fetch_all($result,MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
	<title>Notes Downloads</title>
	<link rel="stylesheet" href="style.css"/>
		   <meta charset="utf-8"/>

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>



    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport'/>

    <meta name="viewport" content="width=device-width"/>



    <title>Saki Institute Sukkur</title>



    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>

    <style type="text/css">

        /*!



        =========================================================

        * Coming Sssoon Page - v1.3.2

        =========================================================



        * Product Page: https://www.creative-tim.com/product/coming-sssoon-page

        * Copyright 2017 Creative Tim (http://www.creative-tim.com)

        * Licensed under MIT (https://github.com/creativetimofficial/coming-sssoon-page/blob/master/LICENSE.md)



        =========================================================



        * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

        */



        body{



        }

        /*     General overwrite     */

        a{

            color: #2C93FF;

        }

        a:hover, a:focus {

            color: #1084FF;

        }

        a:focus, a:active,

        button::-moz-focus-inner,

        input[type="reset"]::-moz-focus-inner,

        input[type="button"]::-moz-focus-inner,

        input[type="submit"]::-moz-focus-inner,

        select::-moz-focus-inner,

        input[type="file"] > input[type="button"]::-moz-focus-inner {

            outline : 0;

        }



        /*           Typography          */



        p{

            font-size: 16px;

            line-height: 1.6180em;

        }



        .main{

            background-image: url('https://vpassets.infinityfree.net/welcome2017/background.jpg');

            background-position: center center;

            background-size: cover;

            height: auto;

            left: 0;

            min-height: 100%;

            min-width: 100%;

            position: absolute;

            top: 0;

            width: auto;

        }

        .cover{

            position: fixed;

            opacity: 1;

            background-color: rgba(0,0,0,.6);

            left: 0px;

            top: 0px;

            width: 100%;

            height: 100%;

            z-index: 1;

        }

        .cover.black{

            background-color: rgba(0,0,0,.6);

        }



        .logo-container .logo{

            overflow: hidden;

            border-radius: 50%;

            border: 1px solid #333333;

            width: 60px;

            float: left;

        }



        .main .logo{

            color: #FFFFFF;

            font-size: 56px;

            font-weight: 300;

            position: relative;

            text-align: center;

            text-shadow: 0 0 10px rgba(0, 0, 0, 0.33);

            margin-top: 50px;

            z-index: 3;

        }

        .main .logo.cursive{

            font-family: 'Grand Hotel',cursive;

            font-size: 82px;



        }

        .main .content{

            position: relative;

            z-index: 1;

        }

        .main .motto{

            min-height: ;

        }

        .main .motto, .main .subscribe .info-text{

            font-size: 28px;

            color: #FFFFFF;

            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.33);

            text-align: center;

            margin-top: ;



        }

        .main .subscribe .info-text{

            font-size: 18px;

            margin-bottom: 30px;

        }

    </style>



    <!--     Fonts     -->

    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

    <link href='https://fonts.googleapis.com/css?family=Grand+Hotel' rel='stylesheet' type='text/css'>


</head>
<body>
		<div class="main">
		<div class="cover black" data-color="black"></div>
		<h1 class="logo cursive">

           Welcome To Saki Institute Web Portal

        </h1>
        <div class="content">

            <h4 class="motto">Download Your Lucture,Notes,Practice File In Online Saki Institute Web Portal </h4>
<div class="container">
	<div class="row">
		<table>
			<thead align="center">
				<th>ID</th>
				<th>FileName</th>
				<th>Size (in Kb)</th>
				<th>Downloads</th>
				<th>Action</th>
			</thead>

			<tbody>
				<?php foreach ($files as $file): ?>

				<tr>
					<td><?php echo $file['id'];?></td>
					<td><?php echo $file['name'];?></td>
					<td><?php echo $file['size'] / 1000 . "KB";?></td>
					<td><?php echo $file['downloads'];?></td>
					<td>
						<a href="download.php?file_id=<?php echo $file['id'] ?>">Download</a>
					</td>
				</tr>
			<?php endforeach ; ?>
			</tbody>
		</table>
	</div>
</div>







