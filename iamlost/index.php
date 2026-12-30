<?php

$error = null;
$success = null;

if (count($_POST) > 0 && array_key_exists('downloadCode', $_POST) && trim($_POST['downloadCode']) !== '') {
    $success = strpos(file_get_contents('../../../tz_lozinka/lozinka.txt'), $_POST['downloadCode']) !== false;
    mail('tantrum.zentrum@gmail.com', 'I Am Lost Download', $_POST['emailAddress']);
} elseif (count($_POST) > 0) {
    $error = 'Please enter your 6-character download code.';
}
?>
<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Information about Tantrum Zentrum, a post punk krautrock band from London, United Kingdom">
    <title>Tantrum Zentrum - Darkly Danceable Post Punk from London, UK</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/cover/">

    <!-- Bootstrap core CSS -->
    <link href="../bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="../cover.css" rel="stylesheet">
    
    <style>
        input {
            margin: 10px 0;
        }
        @media only screen and (min-width: 40em) {
            .h3, h3 {
                font-size: calc(3.0rem + .6vw);
            }
            
            .center-block {
                font-size: 2.5em;
            }
        }
        
        @media only screen and (min-width: 64em) {
            .h3, h3 {
                font-size: calc(1.2rem + .6vw);
            }
            
            .center-block {
                font-size: 1.2em;
            }
        }
    </style>

    </head>
<body class="d-flex h-100 text-black bg-yellow">
    
<div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column">

  <main class="px-0">
    <div class="row my-4">
      <img src="../img/Tantrum_Zentrum_Website_banner.jpg" alt="Tantrum Zentrum live" title="Tantrum Zentrum" />
    </div>
     
    <h3>Darkly Danceable Post Punk from London, UK</h3>
    <?php if ($success === null || $success === false): ?>
    <p class="lead">
        <div class="center-block">
            Thank you for purchasing our single "I Am Lost / Ute's Hooters".<br />
            Please enter your download code below to claim your files.
        </div>
        <div class="center-block">
            <p>
            <form method="post" action="">
                <input type="text" name="downloadCode" placeholder="XYZ123" required="required" /><br />
                <input type="text" name="emailAddress" placeholder="yourname@domain.com" required="required" /></br>
                <input type="submit" value="Submit" class="form-button" />
            </form>
            </p>
        </div>
        <?php if ($error): ?>
            <div class="center-block">
                <strong>Please enter a correct 6-character download code.</strong>
            </div>
        <?php elseif (false === $success): ?>
            <div class="center-block">
                <strong>Invalid download code entered. Please try again.</strong>
                <p>
                    If you experience any problems with your download codes, please contact us directly by email at <a href="mailto:tantrum.zentrum@gmail.com">tantrum dot zentrum at gmail dot com</a>
                </p>
            </div>
        <?php endif; ?>
    </p>
    <?php elseif (true === $success): ?>
        <div class="center-block">
            Please click on the links below to download your copy:
            <br /><br />
            <a href="servezip.php?ff=<?php echo md5('mp3'); ?>">High Quality MP3s (320 Kbps)</a></br />
            <a href="servezip.php?ff=<?php echo md5('wav'); ?>">CD Quality WAVs (16-bit)</a><br />
            <a href="servezip.php?ff=<?php echo md5('flac'); ?>">High Quality FLAC (320 Kbps)</a>
            <br /><br />
            
            <p>
                If you experience any problems with the downloads, please contact us directly by email at <a href="mailto:tantrum.zentrum@gmail.com">tantrum dot zentrum at gmail dot com</a>
            </p>
        </div>
    <?php endif; ?>
  </main>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script>
     $(document).ready(function() {
         $(".nav-link").click(function () {
           $("nav a").removeClass('active');
           $(this).addClass('active');
         })
     })
    </script>

    
  </body>
</html>
