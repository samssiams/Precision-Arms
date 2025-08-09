<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/safety.css";
    include 'layout/head.php';     
    include 'layout/navbar.php'; 
?>
<body>
    <div class="main-container">
        <div class="intro-container" data-aos="fade-down" data-aos-offset="400" data-aos-duration="1500">
            <h1 class="intro-heading">Essentials of Safety and Training</h1>
            <p class="intro-subdescription">We are dedicated to fulfilling your thirst for knowledge, ensuring that your intellectual curiosity is not just met, but thoroughly satisfied.</p>
            <p class="intro-description">We prioritize safety as the cornerstone of our weblog, providing comprehensive instruction and practical training to safeguard the health and welfare of our firearm community. Beyond delivering top-notch information, we are committed to empowering enthusiasts with the knowledge and skills necessary for the secure and responsible handling of firearms.</p>
        </div>
        <div class="line" data-aos="flip-down" data-aos-duration="1500"></div>
        <div class="safety-gear-container" data-aos="fade-down" data-aos-offset="400" data-aos-duration="1500">
            <h1 class="safety-gear-heading">Range of Safety Gears</h1>
            <p class="safety-gear-description">In our weblog, safety is our top priority as we delve into comprehensive guides and hands-on training, ensuring the safety of our active firearms community. Beyond just offering top-notch gear, we are committed to equipping gun enthusiasts with the knowledge and abilities they need to handle firearms safely and responsibly.</p>
        </div>
        <div class="safety-gear-cards-container">
            <div class="safety-gear-card" data-aos="fade-down-right" data-aos-offset="400" data-aos-duration="1500">
                <img class="safety-gear-image" src="resources/images/eyewear.png" alt="">
                <div class="safety-gear-card-description-container">
                    <h1 class="safety-gear-description-heading">Protective Eyewear Solutions</h1>
                    <p class="safety-gear-description-content">This resource delves into the vital role that protective eyewear plays in maintaining ocular health and vision safety. It explores different types of protective glasses and goggles suitable for various activities, from industrial work to sports. The guide provides insights into the standards and certifications for safety eyewear, tips for maintaining clear vision and comfort, and the latest advancements in protective lens technology.</p>
                </div>
            </div>
            <div class="safety-gear-reverse-card" data-aos="fade-down-left" data-aos-offset="400" data-aos-duration="1500">
                <img class="safety-gear-image" src="resources/images/ear-protection.png" alt="">
                <div class="safety-gear-card-description-container-reversal">
                    <h1 class="safety-gear-description-heading-reversal">Essential Ear Protection</h1>
                    <p class="safety-gear-description-content-reversal">This guide focuses on the importance of safeguarding one's hearing in noisy environments. It discusses various types of ear protection devices, such as earplugs and earmuffs, and outlines how to select the right one for different situations. It also covers the potential risks of prolonged exposure to loud noises and the long-term benefits of ear protection in personal and professional settings.</p>
                </div>
            </div>
            <div class="safety-gear-card" data-aos="fade-down-right" data-aos-offset="400" data-aos-duration="1500">
                <img class="safety-gear-image" src="resources/images/shooting-vest.png" alt="">
                <div class="safety-gear-card-description-container">
                    <h1 class="safety-gear-description-heading">Bodywear Protection</h1>
                    <p class="safety-gear-description-content">Body protection wear stands as a crucial line of defense in promoting personal safety. As we navigate various environments and activities, understanding the types, adhering to standards, maintaining these garments, and embracing technological innovations contribute collectively to a safer, more secure experience. Investing in quality protective clothing is not just a choice; it's a proactive step towards ensuring our well-being in an ever-changing world.</p>
                </div>
            </div>
        </div>
        <div class="line2" data-aos="flip-down" data-aos-duration="1500"></div>
        <div class="range-resources-container" data-aos="fade-down" data-aos-offset="400" data-aos-duration="1500">
            <h1 class="range-resources-heading">Range of Resources</h1>
            <p class="range-resources-description">It's essential to know your firearm for responsible ownership. Accurate shooting, safe handling, and appropriate maintenance are all ensured by knowing the sort of pistol you are using. At Precision Arms, we value your education so that you can use a handgun in a safe and pleasant manner by making informed decisions.</p>
        </div>
        <div class="range-resources-cards-container">
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/revolver.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Revolver</h1>
                    <p class="range-resources-description-content">is a compact or handheld gun that is manually loaded with cartridges and has a revolving cylinder that usually has five to nine chambers.</p>
                </div>
            </div>
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/pistol.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Pistol</h1>
                    <p class="range-resources-description-content">is a compact, hand-held gun with a semi-automatic firing mechanism. The barrel includes the chamber. Usually, a magazine that fits into the grip is filled with cartridges.</p>
                </div>
            </div>
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/shotgun.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Shotgun</h1>
                    <p class="range-resources-description-content">is a long gun that is fired from the shoulder that has one or two unrifled barrels and is typically made to shoot a lot of little projectiles rather than a bullet.</p>
                </div>
            </div>
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/rifle.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Rifle</h1>
                    <p class="range-resources-description-content">is a long gun that is shot from the shoulder. Its barrel has been carved with a number of spiral grooves that provide the bullet spin. </p>
                </div>
            </div>
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/machine-gun.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Machine Gun</h1>
                    <p class="range-resources-description-content">is a gun that can shoot rifle ammo and operate fully automatically. Although most types require a crew to operate, others may be fired by a single person. </p>
                </div>
            </div>
            <div class="range-resources-card" data-aos="fade-down" data-aos-duration="1500">
                <img class="range-resources-image" src="resources/images/sub-machine-gun.jpg" alt="">
                <div class="range-resources-card-description-container">
                    <h1 class="range-resources-description-heading">Sub Machine Gun</h1>
                    <p class="range-resources-description-content">is a handheld, lightweight, and short barreled, it fires from the hand, hip, or shoulder using cartridges similar to low-energy handguns.</p>
                </div>
            </div>
        </div>
        <div class="range-gun-container" data-aos="fade-down" data-aos-offset="400" data-aos-duration="1500">
            <h1 class="range-gun-heading">Range of Gun Storage</h1>
            <p class="range-gun-description">This comprehensive guide covers the various methods and products available for safe and secure gun storage. It details solutions ranging from lockable gun safes and cabinets to portable cases and hidden storage options. The guide emphasizes the importance of responsible gun ownership, including considerations for accessibility, theft prevention, and legal compliance. It also explores innovative security features, material durability, and how to choose the right storage solution based on the type and number of firearms owned, as well as personal lifestyle and home environment. The guide aims to educate readers on maintaining safety while ensuring quick access for authorized users.</p>
        </div>
        <div class="range-gun-cards-container">
            <div class="range-gun-card" data-aos="fade-left" data-aos-offset="400" data-aos-duration="1500">
                <img class="range-gun-image" src="resources/images/standard-rack.png" alt="">
                <div class="range-gun-card-description-container">
                    <h1 class="range-gun-description-heading">Standard Racks</h1>
                    <p class="range-gun-description-content">A standard rack is an open, uncomplicated structure used for basic gun storage and management. Usually, it has bars that are either vertical or horizontal that are used to hang rifles.</p>
                </div>
            </div>
            <div class="range-gun-card-reversal" data-aos="fade-right" data-aos-offset="400" data-aos-duration="1500">
                <img class="range-gun-image" src="resources/images/gun-storage.png" alt="">
                <div class="range-gun-card-description-container-reversal">
                    <h1 class="range-gun-description-heading-reversal">Gun Storage Solution</h1>
                    <p class="range-gun-description-content-reversal">Gun storage systems prioritize security, organization, and extra protective measures to provide a comprehensive approach to firearm storage. They are appropriate for people who value their guns' durability and safety, particularly those who have sizable collections or particular security needs.</p>
                </div>
            </div>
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