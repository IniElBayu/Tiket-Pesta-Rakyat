<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PeRak | Sign In</title>
<link rel="icon" href="../image/p.png">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta http-equiv="x-ua-compatible" content="ie=edge" />
    
 
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <!-- Google Fonts Roboto -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"
    />
    <!-- MDB -->
    <link rel="stylesheet" href="../css/mdb.min.css" />
  <link rel="stylesheet" href="../css/materialize.min.css">
  <link rel="stylesheet" href="../css/ionicons.min.css">
  <link rel="stylesheet" href="../css/mdb.rtl.min.css">
  <link rel="stylesheet" href="../css/mdb.min.css">
  <link rel="stylesheet" href="css/mdb.dark.rtl.minn.css">
  <link rel="stylesheet" href="../css/materialize.min.css">
  <link rel="stylesheet" href="../css/materialize.css">
  <link rel="stylesheet" href="../css/ionicons.min.css">
  <link rel="stylesheet" href="../css/ionicons.css">



  <script src="../js/mdb.min.js"></script>
  <script src="../js/jquery-3.2.1.min.js"></script>
  <script src="../js/materialize.min.js"></script>
  <style>
 

     .bg-image-vertical {
position: relative;
overflow: hidden;
background-repeat: no-repeat;
background-position: right center;
background-size: auto 100%;
}

@media (min-width: 1025px) {
.h-custom-2 {
height: 100%;
}
}
  </style>
</head>

<section class="vh-100">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 text-black">

        <div class="px-5 ms-xl-4">
          <i class="fas fa-crow fa-2x me-3 pt-5 mt-xl-4" style="color: #709085;"></i>
          <span class="h1 fw-bold mb-0">Pesta Rakyat</span>
        </div>

        <div class="d-flex align-items-center h-custom-2 px-5 ms-xl-4 mt-5 pt-5 pt-xl-0 mt-xl-n5">

          <form style="width: 23rem;" method="post"  action="p_login.php">

            <h3 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Log in Admin</h3>

            <div class="form-outline mb-4">
            <form method="post" action="p_login.php">
              <input type="text" id="user" name="username" class="form-control form-control-lg" />
              <label class="form-label" for="user">Username</label>
            </div>

            <div class="form-outline mb-4">
              <input type="password" id="pass" name="password"  class="form-control form-control-lg" />
              <label class="form-label" for="pass">Password</label>
            </div>

            <div class="pt-1 mb-4">
            <a href="../signin_p.php" style="font-family: segoe ui light;"><button class="btn waves-effect" style="background-color: #2C3E50;">Sign In <i class="ion-log-in"></i></button></a>
            </div>

            
          </form>
        </div>
      </div>
      <div class="col-sm-6 px-0 d-none d-sm-block">
      <img src="../pexels-josiah-lewis-772689.jpg"
          alt="Login image" class="w-100 vh-100" style="object-fit: cover; object-position: center;">
      </div>
    </div>
  </div>
  
  <footer class="page-footer" style="background-color: #0f0f0f;">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col l6 s12">
                            <h5 class="white-text">PeRak</h5>
                            <img src="../image/p.png" width="75" height="75">
                            <p class="grey-text text-lightent-4">Pesan hanya dengan 1 klik.</p>
                        </div>
                        <div class="col l4 offset-l2 s12">
                            <h5 class="white-text">Silahkan Ikuti Kami di</h5>
                            <ul>
                                <li><a href="#" class="grey-text text-lighten-4" target="_blank"><i class="ion-social-facebook"></i> Facebook</a> <br/></li>
                                <li><a href="#" class="grey-text text-lighten-4" target="_blank"><i class="ion-social-instagram"></i> Instagram</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col s12">
                            &copy; 2023 PeRak | Repost by Asrul
                        </div>
                    </div>
                </div>
            </footer>
</section>

</html>
