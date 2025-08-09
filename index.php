<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/home.css";
    $votingCssPath = "resources/css/user/voting.css";
    include 'layout/head.php';     
    include 'layout/navbar.php'; 
    include 'controller/database.php';
    include 'controller/truncate_content.php';

    $userId = $_SESSION['user_id'] ?? 0;

    $sql = "
        SELECT 
            bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, 
            c.category_name, sc.sub_category_name, i.image_name, bp.is_archived,
            (SELECT COUNT(*) FROM votes WHERE post_id = bp.post_id AND vote_type = 'up') AS upvotes,
            (SELECT COUNT(*) FROM votes WHERE post_id = bp.post_id AND vote_type = 'down') AS downvotes,
            (SELECT vote_type FROM votes WHERE user_id = :user_id AND post_id = bp.post_id) AS user_vote
        FROM 
            blog_posts bp
        JOIN 
            users u ON bp.user_id = u.user_id
        JOIN 
            categories c ON bp.category_id = c.category_id
        JOIN 
            sub_categories sc ON bp.sub_category_id = sc.sub_category_id
        JOIN 
            images i ON bp.image_id = i.image_id
        WHERE
            bp.is_archived = 0
        ORDER BY 
            bp.post_id DESC 
        LIMIT 4";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $blogPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalPostsQuery = "SELECT COUNT(*) FROM blog_posts WHERE is_archived = 0";
    $totalPostsResult = $conn->query($totalPostsQuery);
    $totalPosts = $totalPostsResult->fetchColumn();
    $conn = null;
?>
<head>
    <link rel="stylesheet" href="<?php echo $cssPath; ?>">
    <link rel="stylesheet" href="<?php echo $votingCssPath; ?>">
</head>
<body>
    <div class="main-container">
        <div class="featured-container">
            <div class="featured-title-container">
                <h1 class="featured-title" data-aos="fade-right" data-aos-offset="500" data-aos-duration="1500">Featured Service</h1>
                <div class="line1" data-aos="fade-left" data-aos-offset="500" data-aos-duration="1500"></div>
            </div>
            <p class="featured-promotion-heading" data-aos="fade-left" data-aos-offset="500" data-aos-duration="1500">Explore our exclusive content, a carefully chosen assemblage of knowledge and experiences created for those looking for a meaningful interaction. Made for people who care about information's. You could be able to get extraordinary knowledge that goes above and beyond the standard for a nominal fee, which would open up a world of unrivaled value.</p>
            <div class="featured-card-container" data-aos="fade-right" data-aos-offset="500" data-aos-duration="1500">
                <img class="featured-card-image" src="resources/images/featured-img.jpg" alt="">
                <div class="featured-card-content-container">
                    <div class="featured-card-description-container">
                        <h1 class="featured-card-title">Premium Membership</h1>
                        <div class="line2"></div>
                        <p class="featured-card-subtitle">Come and be a part of our quality-conscious community. Subscribe now for curated, refined, and detailed information. With our premium membership, you may go to a world of unmatched quality and value. Join us now for a thought-provoking experience where each new piece of knowledge deepens your comprehension.</p>
                    </div>
                    <a href="premium.php" class="premium-link">Subscribe</a>
                </div>
            </div>
        </div>
        <div class="blog-container">
            <form id="filterForm">
                <div class="filter-container">
                    <div class="search-bar-container">
                    </div>
                    <div class="filter-title-container">
                        <h1 class="filter-title">Arsenal Filters</h1>
                        <div class="line3"></div>
                    </div>
                    <div class="filters-container">
                        <div class="the-filter">
                            <h1 class="filter-headings">Firearms</h1>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Rifle" id="rifle">
                                <label for="rifle">Rifle</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Shotgun" id="shotgun">
                                <label for="shotgun">Shotgun</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Sub Machine Gun" id="submachinegun">
                                <label for="submachinegun">Sub Machine Gun</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Revolver" id="revolver">
                                <label for="revolver">Revolver</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Pistol" id="pistol">
                                <label for="pistol">Pistol</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Machine Gun" id="machinegun">
                                <label for="machinegun">Machine Gun</label>
                            </div>
                        </div>
                        <div class="the-filter">
                            <h1 class="filter-headings">Accessories</h1>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Scope" id="scope">
                                <label for="scope">Scope</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Holster" id="holster">
                                <label for="holster">Holster</label>
                            </div>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Magazine" id="magazine">
                                <label for="magazine">Magazine</label>
                            </div>
                        </div>
                        <div class="the-filter">
                            <h1 class="filter-headings">Ammunition</h1>
                            <div class="checkbox-container">
                                <input type="checkbox" name="subCategory[]" value="Caliber" id="caliber">
                                <label for="caliber">Caliber</label>
                            </div>
                        </div>
                    </div>
                    <button class="filter-button" onclick="filterPosts()">Apply Filters</button>
                </div>
            </form>
            <div class="blog-list-container">
                <h1 class="blog-title">Blog Posts</h1>
                <p class="blog-subtitle">Welcome to Precision Arms, your one-stop for state-of-the-art weapons, gear, and professional advice. See our wide range of options, with each offering solid build qualities and performance. Precision Arms is your go-to hub for all things firearms, from high-quality rifles to the best accessories. Precision Arms System allows us to skillfully guide you through your journey of mastering the art of firearms. Stay up to date and empowered with our comprehensive blog posts, analysis, and insightful interviews to weapons.</p>
                <div class="blog-card-container">
                    <?php if (count($blogPosts) > 0): ?>
                        <?php foreach ($blogPosts as $post): ?>
                            <div class="blog-card" data-id="<?php echo htmlspecialchars($post['post_id']); ?>">
                                <div class="blog-heading-container">
                                    <div class="heading-first-section">
                                        <div class="tags-container">
                                            <p class="tag-name"><?= htmlspecialchars($post['category_name']) ?></p>
                                            <p class="tag-name"><?= htmlspecialchars($post['sub_category_name']) ?></p>
                                        </div>
                                        <div class="info-container">
                                            <h1 class="title-name"><?= htmlspecialchars($post['title']) ?></h1>
                                            <div class="author-name-container">
                                                <p class="author-name"><?= htmlspecialchars($post['name']) ?></p>
                                                <?php if ($post["is_premium_user"]): ?>
                                                    <img class="verified-icon" src="resources/images/approved.png" alt="Verified User">
                                                <?php endif; ?>
                                            </div>
                                            <p class="publish-date"><?= htmlspecialchars($post['post_date']) ?></p>
                                        </div>
                                    </div>
                                    <img class="blog-image" src="uploads/<?= htmlspecialchars($post['image_name']) ?>" alt="Image for <?= htmlspecialchars($post['title']) ?>">
                                </div>
                                <p class="blog-card-description"><?= htmlspecialchars(truncate_content($post['content'], 50)) ?></p>
                                <a class="learn-more-link" href="blog-detail.php?id=<?= htmlspecialchars($post['post_id']) ?>">learn more</a>
                                
                                <!-- Voting buttons -->
                                <div class="voting-container <?php echo ($userId == 0) ? 'not-logged-in' : ''; ?>" data-post-id="<?php echo htmlspecialchars($post['post_id']); ?>">
                                    <div class="vote-circle upvote-container <?= $post['user_vote'] === 'up' ? 'upvoted' : '' ?>">
                                        <button class="vote-btn upvote <?= $post['user_vote'] === 'up' ? 'clicked' : '' ?>" <?= ($userId == 0) ? 'disabled' : ''; ?>>
                                            <img src="resources/images/uppp.png" alt="Upvote" class="vote-icon">
                                        </button>
                                        <span class="vote-count"><?= htmlspecialchars($post['upvotes']) ?></span>
                                    </div>
                                    <div class="divider"></div>
                                    <div class="vote-circle downvote-container <?= $post['user_vote'] === 'down' ? 'downvoted' : '' ?>">
                                        <button class="vote-btn downvote <?= $post['user_vote'] === 'down' ? 'clicked' : '' ?>" <?= ($userId == 0) ? 'disabled' : ''; ?>>
                                            <img src="resources/images/downnn.png" alt="Downvote" class="vote-icon">
                                        </button>
                                        <span class="vote-count"><?= htmlspecialchars($post['downvotes']) ?></span>
                                    </div>
                                </div>
                                <?php if ($userId == 0): ?>
                                    <p class="login-message" style="color: red; display: none;">You need to log in first.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <h1 class="no-blog">No blog post available at the moment.</h1>
                    <?php endif; ?>
                </div>
                <?php if (count($blogPosts) >= 4): ?>
                    <button class="load-more-button" data-total="<?= $totalPosts ?>">Load More</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php 
        include 'layout/footer.php'; 
    ?>
</body>
<script src="lib/js/aos.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        AOS.init();
        var filtersApplied = false;
        var lastId = <?= end($blogPosts)['post_id'] ?? 0; ?>;
        var loadMoreBtn = document.querySelector(".load-more-button");
        var totalPosts = parseInt(loadMoreBtn.getAttribute('data-total'));

        function filterPosts() {
            var xhttp = new XMLHttpRequest();
            var formData = new FormData(document.getElementById('filterForm'));

            xhttp.onreadystatechange = function() {
                if (this.readyState === 4 && this.status === 200) {
                    var blogCardContainer = document.querySelector('.blog-card-container');
                    blogCardContainer.innerHTML = this.responseText;

                    // Hide the Load More button as all filtered posts are now loaded
                    loadMoreBtn.style.display = 'none';

                    attachVoteListeners(); // Reattach vote listeners to new elements
                }
            };

            xhttp.open("POST", "controller/filter_posts.php", true);
            xhttp.send(formData);
            filtersApplied = true; // Indicates that filters are now applied
        }

        function loadMorePosts() {
            var scriptUrl = "controller/load_more_posts.php"; // Normal load more script
            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {
                if (this.readyState === 4 && this.status === 200) {
                    var blogCardContainer = document.querySelector('.blog-card-container');
                    var newPosts = this.responseText;
                    if (newPosts.trim() !== "") {
                        blogCardContainer.innerHTML += newPosts;

                        var lastPost = document.querySelector('.blog-card:last-child');
                        lastId = lastPost ? parseInt(lastPost.getAttribute('data-id')) : lastId;

                        var currentPostCount = document.querySelectorAll('.blog-card').length;
                        loadMoreBtn.style.display = (currentPostCount >= totalPosts) ? 'none' : 'block';

                        attachVoteListeners(); // Reattach vote listeners to new elements
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                }
            };

            xhttp.open("GET", scriptUrl + "?last_id=" + lastId, true);
            xhttp.send();
        }

        loadMoreBtn.addEventListener('click', loadMorePosts);

        attachVoteListeners();

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            filterPosts();
        });

        function attachVoteListeners() {
            document.querySelectorAll('.vote-btn').forEach(button => {
                button.addEventListener('click', function() {
                    var type = this.classList.contains('upvote') ? 'up' : 'down';
                    vote(this, type);
                });
            });
        }

        function vote(button, type) {
            var userId = <?= json_encode($userId); ?>;
            if (userId == 0) {
                var loginMessage = button.closest('.blog-card').querySelector('.login-message');
                loginMessage.style.display = 'block';
                setTimeout(function() {
                    loginMessage.style.display = 'none';
                }, 3000);
                return;
            }

            var votingContainer = button.closest('.voting-container');
            var upvoteCountSpan = votingContainer.querySelector('.upvote-container .vote-count');
            var downvoteCountSpan = votingContainer.querySelector('.downvote-container .vote-count');
            var upvoteButton = votingContainer.querySelector('.upvote-container .vote-btn');
            var downvoteButton = votingContainer.querySelector('.downvote-container .vote-btn');
            var currentUpvoteCount = parseInt(upvoteCountSpan.textContent);
            var currentDownvoteCount = parseInt(downvoteCountSpan.textContent);
            var postId = votingContainer.getAttribute('data-post-id');

            if (type === 'up') {
                if (upvoteButton.classList.contains('clicked')) {
                    currentUpvoteCount--;
                    upvoteButton.classList.remove('clicked');
                    votingContainer.querySelector('.upvote-container').classList.remove('upvoted');
                } else {
                    currentUpvoteCount++;
                    if (downvoteButton.classList.contains('clicked')) {
                        currentDownvoteCount--;
                        downvoteButton.classList.remove('clicked');
                        votingContainer.querySelector('.downvote-container').classList.remove('downvoted');
                    }
                    upvoteButton.classList.add('clicked');
                    votingContainer.querySelector('.upvote-container').classList.add('upvoted');
                }
            } else {
                if (downvoteButton.classList.contains('clicked')) {
                    currentDownvoteCount--;
                    downvoteButton.classList.remove('clicked');
                    votingContainer.querySelector('.downvote-container').classList.remove('downvoted');
                } else {
                    currentDownvoteCount++;
                    if (upvoteButton.classList.contains('clicked')) {
                        currentUpvoteCount--;
                        upvoteButton.classList.remove('clicked');
                        votingContainer.querySelector('.upvote-container').classList.remove('upvoted');
                    }
                    downvoteButton.classList.add('clicked');
                    votingContainer.querySelector('.downvote-container').classList.add('downvoted');
                }
            }

            upvoteCountSpan.textContent = currentUpvoteCount;
            downvoteCountSpan.textContent = currentDownvoteCount;

            var xhttp = new XMLHttpRequest();
            xhttp.open("POST", "vote.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send("post_id=" + postId + "&vote_type=" + type);
        }
    });
</script>
<script>
window.embeddedChatbotConfig = {
chatbotId: "5ui8iSF6QY6a7BD9j_p6R",
domain: "www.chatbase.co"
}
</script>
<script
src="https://www.chatbase.co/embed.min.js"
chatbotId="5ui8iSF6QY6a7BD9j_p6R"
domain="www.chatbase.co"
defer>
</script>