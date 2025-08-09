<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/about.css";
    include 'layout/head.php';     
    include 'layout/navbar.php'; 
?>
<body>
    <div class="main-container">
        <h1 class="about-title" data-aos="fade-down" data-aos-offset="500" data-aos-duration="1500">Introducing the Developers</h1>
        <div class="developer-container">
            <div class="developer" data-aos="flip-left" data-aos-offset="500" data-aos-duration="1500">
                <h1 class="name">Arcebido, Lyka Marie M.</h1>
                <p class="role">Leader</p>
            </div>
            <div class="developer" data-aos="flip-right" data-aos-offset="300" data-aos-duration="1500">
                <h1 class="name">Ebreo, Christian Jake R.</h1>
                <p class="role">Research, Papers</p>
            </div>
            <div class="developer" data-aos="flip-left" data-aos-offset="300" data-aos-duration="1500">
                <h1 class="name">Colubio, Maryjoe V.</h1>
                <p class="role">Papers, Database</p>
            </div>
            <div class="developer" data-aos="flip-right" data-aos-offset="300" data-aos-duration="1500">
                <h1 class="name">Cruz, Samuel E.</h1>
                <p class="role">Design, Backend</p>
            </div>
        </div>
        <div class="line" data-aos="flip-down" data-aos-duration="1500"></div>
        <div class="last-section" data-aos="zoom-in-up" data-aos-duration="1500">
            <h1 class="major">Bachelor in Science in Computer Science Major in Network and Data Communication</h1>
            <p class="section">3RD YEAR | ND3A | Software Engineering</p>
        </div>
    </div>
    <?php 
        include 'layout/footer.php'; 
    ?>
</body>
<script src="lib/js/aos.js"></script>
<script>
    AOS.init();
</script>
</html>