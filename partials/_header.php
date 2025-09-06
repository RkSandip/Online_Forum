 <?php
session_start();

    echo  '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Forum</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Top Categories
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">';

            // to select top 5 category for dropdown list
    $sql="SELECT category_name,category_id FROM `categories` LIMIT 5";
    $result = mysqli_query($conn, $sql);
                            
        while($row = mysqli_fetch_assoc($result))
        {
            echo '<a class="dropdown-item" href="threadlist.php?catid=' .$row['category_id']. '">' . $row['category_name'] . '</a>';
            
        }
                    
    echo '</ul>
        </li>
            <li class="nav-item">
            <a class="nav-link" href="contact.php" >Contact</a>
            </li>
        </ul>';



                // When logged in show the username & logout 
    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        
            echo ' <form class="d-flex my-2 " method="get" action="search.php">
            <input class="form-control mr-sm-2 mx-2" name="search" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-success  my-2 my-sm-0 mx=8" type="submit">Search</button>

            <p class="text-light mx-1" style="font-size:15px">' . $_SESSION['useremail'] . '</p>

            <a  href="partials/_logout.php"class="btn btn-outline-light ml-2 mx-1">Logout</a>
            </form>';
    }



    else        // if not logged in (usual case-> show login, signup)
    {
                        
        echo '<form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-success" type="submit">Search</button>
                </form>
                
                <div class="mx-2">
                
                    <button  class="btn btn-outline-light ml-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    <button  class="btn btn-outline-light mx-2" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</button>
                </div>';
    }  


    echo  '</div>
        </div>
        </nav>';     

        
include 'partials/_loginModal.php';
include 'partials/_signupModal.php';

if(isset($_GET['signupsuccess']) && $_GET['signupsuccess']=="true"){
    echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
                <strong>Success!</strong> You are logged in.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
}

?