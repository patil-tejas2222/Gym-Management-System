<?php
$page = "contact";
include 'conn.php';

if (isset($_POST["btnSubmit"])) {

  // Form se data receive karna
  $mName_val     = $_POST["mname"];
  $mEmail_val    = $_POST["memail"];
  $mcontact_val  = $_POST["mmobile"];
  $mmsg_val      = $_POST["mmessage"];
  $mrating_val   = $_POST["rating"]; // Ye naya rating field hai

  // Query mein rating column aur uski value add ki gayi hai
  $sql = "INSERT INTO feedback (name, email, contact, msg, rating) VALUES 
          ('$mName_val', '$mEmail_val', '$mcontact_val', '$mmsg_val', '$mrating_val')";

  $result = mysqli_query($connection, $sql);

  if ($result) {
    echo "<script>
    alert('Feedback Submitted Successfully!');
    window.location.href='contact.php';
    </script>";
  } else {
    // Agar koi error aaye toh check karne ke liye
    echo "Error: " . mysqli_error($connection);
  }
}
?>
<!-- /*
* Bootstrap 5
* Template Name: Furni
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="css/tiny-slider.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>GYM Mangement System </title>
  <style>
    .star-rating {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-start;
      gap: 10px;
    }

    .star-rating input {
      display: none;
    }

    .star-rating label {
      font-size: 30px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s;
    }

    .star-rating input:checked~label,
    .star-rating label:hover,
    .star-rating label:hover~label {
      color: #f39c12;
      /* Golden color for stars */
    }
  </style>
</head>

<body>

  <!-- Start Header/Navigation -->
  <?php include 'header.php' ?>
  <!-- End Header/Navigation -->
  <div class="hero">
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-lg-5">
          <div class="intro-excerpt">
            <h1>CONTECT US</h1>
            <p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="hero-img-wrap">
            <img src="images/couch.png" class="img-fluid">
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br>

  <div class="untree_co-section">
    <div class="container">
      <div class="block">
        <div class="row justify-content-center">
          <div class="col-md-8 col-lg-8 pb-4">

            <form method="POST">
              <div class="row">
                <div class="col-12">
                  <h2 class="section-title">Feedback Form</h2><br>
                  <div class="form-group">
                    <label class="text-black" for="fname">Name</label>
                    <input type="text" class="form-control" name="mname" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="text-black" for="mobile">Mobile</label>
                <input type="number" class="form-control" name="mmobile" required>
              </div>

              <div class="form-group">
                <label class="text-black" for="email">Email Address</label>
                <input type="email" class="form-control" name="memail" required>
              </div>
              <BR>

              <div class="form-group mb-3">
                <label class="text-black">Your Rating</label>
                <div class="star-rating">
                  <input type="radio" id="star5" name="rating" value="5" required /><label for="star5">★</label>
                  <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                  <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                  <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                  <input type="radio" id="star1" name="rating" value="1" /><label for="star1">★</label>
                </div>
              </div>

              <div class="form-group mb-5">
                <label class="text-black" for="message">Your Message</label>
                <textarea class="form-control" name="mmessage" cols="30" rows="5" required></textarea>
              </div>

              <button type="submit" name="btnSubmit" class="btn btn-primary-hover-outline">submit</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- End Contact Form -->



  <!-- Start Footer Section -->
  <?php include 'footer.php' ?>
  <!-- End Footer Section -->


  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/tiny-slider.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>