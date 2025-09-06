 <!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">


    <style>
    #ques {
        min-height: 430px;
    }
    #border {
        border-left: 5px solid rgb(30, 184, 255);

    }
    #border2 {
        border-left: 5px solid rgb(238, 44, 44);

    }
    </style>

    <title>Forum </title>
    <?php require 'partials/_dbconnect.php' ?>
    
    <?php require 'partials/_header.php' ?>

                            <!-- for getting thread-ID-- -->
    <?php
    $id = $_GET['threadid'];
    $sql = "SELECT * FROM `threads` WHERE thread_id=$id"; 
    $result = mysqli_query($conn, $sql);
    
    while($row = mysqli_fetch_assoc($result)){
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $thread_user_id = $row['thread_user_id'];

        $sql2 = "SELECT user_email FROM `users` WHERE sno='$thread_user_id'";
        $result2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($result2);
        $posted_by =$row2['user_email'];
    }
    
    ?>
                                <!--------- Posting the threads(Questions) into the database -------------->


    <?php
    $showAlert="false";
    $method=$_SERVER['REQUEST_METHOD'];
        if($method== 'POST'){
                // insert data to comment db
            $comment = $_POST['comment'];
                                
                // protection from tag injection (XSS Attack)-----------
            $comment = str_replace("<","&lt;",$comment);
            $comment = str_replace(">","&gt;",$comment);
                // -----------------------------------------------------
                
            $sno = $_POST['sno'];
            
                // Insert into table
            $sql = "INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES ( '$comment', '$id', '$sno', current_timestamp())";
            $result = mysqli_query($conn, $sql);
            $showAlert="true";

            if($showAlert){                 // Alert box
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Your Comment has been added.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';    
            }
        }
    
    ?>


                    <!---------------------- Jumbotron (Question) ------------------------------>
    <div class="container my-4">
        <div class="bg-warning p-5 rounded-lg m-3">
            <h1 class="display-4"><?php echo $title;?> </h1>
            <p class="lead"><?php echo $desc;?></p>
            <hr class="my-4">
            <p style="font-size:17px;">This is a peer to peer forum. No Spam / Advertising / Self-promote in the forums
                is not allowed. Do not
                post copyright-infringing material. Do not post “offensive” posts, links or images. Do not cross post
                questions. Remain respectful of other members at all times.</p>
            <p class="lead">
            <P>Posted by: <em><b><?php echo $posted_by; ?></b></em></p>
            </p>
        </div>

    </div>


                        <!---------------------------------------------->
                          
<?php 

   if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true)
   {
                        // Form for comments ------------------------------->
                        // $_SERVER["REQUEST_URI"] ->  at the same URI , giving POST request
    echo '<div class="container">
            <h1>Give your Opinion</h1>

            <form action="' . $_SERVER['REQUEST_URI'] . '" method="post">

                <div class="form-group col-md-8 my-2">
                    <label for="exampleFormControlTextarea1">Type your Comment</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                    <input type="hidden" name="sno" value="' . $_SESSION["sno"] . '">
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
        </div>';
   }

   else
   {
    echo '<div class="container">
             <div class="bg-light p-3 rounded-lg m-3" id="border2">
                <div class="container">
                <h1>Post a Comment</h1>
                    <p class="lead">You are not logged in. Please login to be able to  post a comment</p>
                </div>
             </div>
          </div>';
   }

   ?>



                        <!------------- To Load all the comments related to specific thread ------------->
  

    <div class="container mb-5" id="ques">
        <h1>Discussion<h1>



                <?php
                        $id = $_GET['threadid'];
                        $sql = "SELECT * FROM `comments` WHERE thread_id=$id";        // Fetch comments according to thread_id
                        $result = mysqli_query($conn, $sql);

                        $noResult = true;
                        $noResult = true;

                        while($row = mysqli_fetch_assoc($result)){
                            $noResult = false;
                            $id = $row['comment_id'];
                            $content = $row['comment_content'];
                            $comment_time = $row['comment_time'];

                            $thread_user_id=$row['comment_by'];

                            $sql2 = "SELECT user_email FROM `users` WHERE sno='$thread_user_id'";
                            $result2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($result2);
                            
                                                 //------------------- Media Object(Comments) ------------------------                           
                            echo '<div class="media my-3">
                                    <img src="img/userimg.png" width="50px" class="mr-3"  alt="...">
                                        <div style="float: right; text-align: right; margin-top: 11px;">
                                            <p class="font-weight-bold"  style="font-size:16px">User - ' . $row2['user_email'] . '</p>
                                        </div>
                                    <div class="media-body">
                                            <p style="font-size:21px">' . $content . '</p>                                
                                    </div>
                            </div>';
                                             //------------------- Media Object(Comments)  End------------------------                                                       

                        }

                                     //------------------- If Comments are not there ------------------------

                        if($noResult){
                            echo '<div class="bg-light p-3 rounded-lg m-3" id="border">
                            <div class="container">
                              <p class="display-6">No result found</p>
                              <p class="lead">Be the first person to Ask</p>
                            </div>
                          </div>';
                        }
                ?>



    </div>














    <?php require 'partials/_footer.php' ?>
</head>

<body>


    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
    -->
</body>

</html