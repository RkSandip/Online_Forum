 <!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
        crossorigin="anonymous">

    <style>
    #ques {
        min-height: 433px;
    }
    </style>
    <title>Welcome to iDiscuss - Coding Forums</title>
</head>

<body>
    <?php include 'partials/_dbconnect.php'; ?>
    <?php include 'partials/_header.php'; ?>


                                <!------------- Slider Section ----------------->

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/photo1.jpg" class="d-block w-100" alt="Slide 1" style="width: 1900px; height: 440px;">
            </div>

            <div class="carousel-item">
                <img src="img/photo2.jpg" class="d-block w-100" alt="Slide 2" style="width: 1900px; height: 440px;">
            </div>

            <div class="carousel-item">
                <img src="img/photo3.jpg" class="d-block w-100" alt="Slide 3" style="width: 1900px; height: 440px;">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

    </div>
                                <!------------- Slider Section ----------------->



    <?php include 'unsplash.php';  // Include the function file ?>



    <div class="container" id="ques">
        <h2 class="text-center my-4">Browse Categories</h2>
        <div class="row">

            <?php 
                $sql = "SELECT * FROM `categories`";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['category_id'];
                    $cat = $row['category_name'];
                    $desc = $row['category_description'];

                    // Use category name as the keyword for the Unsplash API
                    $keyword = $cat .',programming,language,coding,computer' ; 
                    $imageData = fetchUnsplashImage($keyword); // Fetch the image

                        echo '<div class="col-md-3 my-2">
                                <div class="card" style="width: 18rem;">
                                    <img src="' . htmlspecialchars($imageData['url']) . '" class="card-img-top" alt="' . htmlspecialchars($imageData['alt']) . '">
                                    <div class="card-body">
                                        <h5 class="card-title"><a href="threadlist.php?catid=' . $id . '">' . $cat . '</a></h5>
                                        <p class="card-text">' . substr($desc, 0, 89) . '...</p>
                                        <a href="threadlist.php?catid=' . $id . '" class="btn btn-primary">View Threads</a>
                                    </div>
                                </div>
                            </div>';
                    }
            ?>


        </div>

    </div>



    <?php include 'partials/_footer.php'; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>

</html