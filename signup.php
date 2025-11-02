<html>
<head>
<title>Perak | Pesta Rakyat</title>
    <link rel="icon" href="image/p.png">
    <link rel="stylesheet" href="css/materialize.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/materialize.min.js"></script>
    <style>
        .b {
            background-size: cover;
        }
    </style>
</head>

<body style="background: url(image/minimalism_icon_computer_66194_1920x1080.jpg); background-size: cover;" class="trans">
    <div class="white-text" style="background-color: rgba(0, 0, 0, 0.75); width: 100%; height:700px; margin-top: -35px;">
        <center>
            <div style="padding-top: 125px;">
                <a href="index.php" onclick="window.close();">
                    <img src="image/p.png" class="img-responsive" style="width: 100px; height: 100px;">
                </a>
                <p style="font-family: News701 BT; font-size: 21px;">Sign Up dulu, baru Sign In </p><b>Perhatikan Kata pada saat Memasukan Masuk Sebagai 'Peserta' Atau 'Tour'</b>
                <div class="container" style="width: 500px;">
                    <form method="post" action="signup_p.php">
                        <div class="input-field">
                            <input type="text" name="username" id="user" required>
                            <label for="user">Username</label>
                        </div>
                        <div class="input-field">
                            <input type="password" name="password" id="pass" required>
                            <label for="pass">Password</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="fullname" id="full" required>
                            <label for="full">Fullname</label>
                        </div>
                        <div class="input-field">
                          
                            <input type="text" name="jenis_lomba" id="jenis_lomba" required>
                            <label for="jenis_lomba">Masuk Sebagai Peserta - Tour </label>
                            </select>
                        </div>
                   
                        <button class="btn waves-effect blue" type="submit">Sign Up <i class="ion-android-person-add"></i></button>
                        
                    <a href="signin.php" style="font-family: segoe ui light;">
                        <button class="btn waves-effect">Punya Akun?<i class="ion-log-in"></i></button>
                
                    </a>
                    </form>
                    
                </div>
            </div>
        </center>
    </div>
    <footer style="background-color: #f5f5f5; padding: 20px;">
    <div class="container">
        <div class="row">
            <div class="col s12">
                <p style="text-align: center; font-size: 14px;">
                    &copy; 2023 Perak Pesta Rakyat. All rights reserved.
                </p>
            </div>
            </footer>
        </div>
        
    </div>

</body>
</html>
