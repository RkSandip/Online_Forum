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

    #div-1 {
        background-color: rgb(228, 239, 248);
       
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


                            <!-- for getting category-ID-- -->
    <?php
    $id = $_GET['catid'];
    $sql = "SELECT * FROM `categories` WHERE category_id=$id"; 
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)){
        $catname = $row['category_name'];
        $catdesc = $row['category_description'];
    }
    
    ?>
                                <!--------- Posting the threads(Questions) into the database -------------->
                                    
        <?php
        $showAlert="false";
        $method=$_SERVER['REQUEST_METHOD'];
        if($method== 'POST'){
            // insert data to thread db
            $th_title = $_POST['title'];
            $th_desc = $_POST['desc'];

                     // protection from code tag injection (XSS Attack)-------------
            $th_title = str_replace("<","&lt;",$th_title);
            $th_title = str_replace(">","&gt;",$th_title);

            $th_desc = str_replace("<","&lt;",$th_desc);
            $th_desc = str_replace(">","&gt;",$th_desc);
                    // ------------------------------------------------------------

            $sno = $_POST['sno'];

                // Insert into table
            $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES ('$th_title', '$th_desc', '$id', '$sno', current_timestamp())"; 
            $result = mysqli_query($conn, $sql);
            $showAlert="true";

            if($showAlert){                 // Alert box
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Your Problem has been added! Please wait for the community to respond.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';    
            }
        }
        
        ?>


                    <!---------------------- Jumbotron (Welcome) ------------------------------>
    <div class="container my-4">
        <div class="p-3 rounded-lg m-3" id="div-1" >
            <h1 class="display-5">Welcome to <?php echo $catname;?> </h1>
            <p class="lead"><?php echo $catdesc;?></p>
            <hr class="my-4">
            <p style="font-size:15px" ; class="text-primary" ;>This is a peer to peer forum. No Spam / Advertising /
                Self-promote in the forums is not allowed. Do not
                post copyright-infringing material. Do not post “offensive” posts, links or images. Do not cross post
                questions. Remain respectful of other members at all times.</p>
            <p class="lead">
                <a class="btn btn-success btn-lg" href="#" role="button">Learn more</a>
            </p>
        </div>

    </div>

                        <!---------------------------------------------->
                          
   <?php   
   
   if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true)                 // Check if logged in
   {
        // Form for thread (Question) ------------------------------->
                        // $_SERVER["REQUEST_URI"] ->  at the same URI , giving POST request
    echo '<div class="container">
            <h1>Start a Discussion</h1>

            <form action="' . $_SERVER["REQUEST_URI"] . '" method="post">
                <div class="form-group col-md-8">
                    <label for="exampleInputEmail1" class="form-label">Problem Title</label>
                    <input type="text" class="form-control" id="title" name="title" aria-describedby="title" required>

                </div>
                <input type="hidden" name="sno" value="' . $_SESSION["sno"] . '">
                <div class="form-group col-md-8 my-3">
                    <label for="exampleFormControlTextarea1">Elaborate Your Concern</label>
                    <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
                </div>


                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>';
   }

   else         // If not logged in
   {
    echo '<div class="container">
             <div class="bg-light p-3 rounded-lg m-3" id="border2">
                <div class="container">
                <h1>Start a Discussion</h1>
                    <p class="lead">You are not logged in. Please login to be able to  start a discussion</p>
                </div>
             </div>
          </div>';
   }
    ?>


                        <!------------- To Load all the threads related to specific categories ------------->

    <div class="container mb-5" id="ques">
        <h1>Browse Questions<h1>

                <?php
                        $id = $_GET['catid'];
                        $sql = "SELECT * FROM `threads` WHERE thread_cat_id=$id";  // Fetch threads according to cat_id
                        $result = mysqli_query($conn, $sql);
                        $noResult = true;
                        
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $noResult = false;
                            $id = $row['thread_id'];
                            $title = $row['thread_title'];
                            $desc = $row['thread_desc'];
                            $thread_time= $row['timestamp'];

                            $thread_user_id=$row['thread_user_id'];     // For posting time
                            
                            $sql2 = "SELECT user_email FROM `users` WHERE sno='$thread_user_id'";
                            $result2 = mysqli_query($conn, $sql2);

                            $row2 = mysqli_fetch_assoc($result2);
                            
                                    //-------Media Object(Thread List [user img, email]; [Question tilte, description] ) ---------------

                            echo '<div class="media my-3">
                                    <img src="img/userimg.png" width="50px" class="mr-3" alt="...">
                                        <div style="float: right; text-align: right; margin-top: 11px;">
                                            <p class="font-weight-bold my-0" style="font-size:16px;">User - ' . $row2['user_email'] . ' </p>
                                        </div>

                                    <div class="media-body">
                                        <h5 class="mt-0 my=0"><a class="text-info" href="thread.php?threadid=' . $id . '">' . $title  . '</a></h5>                                             
                                        <p style="font-size:21px">' . $desc . '</p>                                    
                                    </div>                                       
                                </div>';

                                    //------------------- Media Object(Thread List)  End------------------------
                                                       
                        }

                                    //------------------- If questions(thread) are not there ------------------------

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