<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    include 'controller/database.php';
    include 'controller/retrieve_profile.php';
    include 'controller/truncate_content.php';
    $cssPath = "resources/css/user/profile.css";
    include 'layout/head.php';     
    include 'layout/navbar.php'; 
    include 'controller/retrieve_categories.php';
    $isPremiumUser = isset($user['is_premium_user']) && $user['is_premium_user'];
    // Validate if user is logged in, assuming a session variable holds the user id
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php'); // Redirect to login page or handle accordingly
        exit();
    }
    $userID = $_SESSION['user_id'];
    $sql = "
        SELECT 
            bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, 
            c.category_name, sc.sub_category_name, i.image_name, bp.is_archived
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
            bp.user_id = :userID AND bp.is_archived = 0
        ORDER BY 
            bp.post_id DESC
        LIMIT 4";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userID', $userID, PDO::PARAM_INT);
    $stmt->execute();
    $blogPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalPostsQuery = "SELECT COUNT(*) FROM blog_posts WHERE user_id = :userID AND is_archived = 0";
    $stmt = $conn->prepare($totalPostsQuery);
    $stmt->bindParam(':userID', $userID, PDO::PARAM_INT);
    $stmt->execute();
    $totalPosts = $stmt->fetchColumn();
    $conn = null;
?>
<head>
    <link rel="stylesheet" href="<?php echo $cssPath; ?>">
</head>
<body>
    <div class="main-container">
        <div class="profile-container">
            <h1 class="post-manager-title">My Profile</h1>
            <div class="profile-information">
                <img class="profile-picture" src="uploads/profile_pictures/<?php echo $user['profile_image'] ?: 'resources/images/kastallorrin.jpg'; ?>" alt="">
                <div class="identity-container">
                    <div class="name-container">
                        <h1 class="profile-name"><?php echo $user['name'] ?: ''; ?></h1>
                        <?php if ($isPremiumUser): ?>
                            <img class="verified-icon" src="resources/images/approved.png" alt="Verified User">
                        <?php endif; ?>
                    </div>
                    <p class="profile-username"><?php echo '@'.$user['username'] ?: ''; ?></p>
                    <p class="bio"><?php echo $user['bio'] ?: ''; ?></p>
                </div>
                <div class="button-container">
                    <form action="" method="post">
                        <button id="editProfileButton" type="button" class="edit-button">Edit</button>
                    </form>
                    <form action="controller/logout_user.php" method="post">
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Edit Profile Modal -->
        <div id="editProfileModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <form class="modal-container" action="controller/update_profile.php" method="post" enctype="multipart/form-data">
                    <h2 class="edit-profile-title">Edit Profile</h2>
                    <div class="form-group">
                        <label for="profileImage">Profile Image:</label>
                        <input class="image-input" type="file" name="profileImage" id="profileImage" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input class="modal-name-input" type="text" name="name" id="name" value="<?php echo $user['name'] ?: ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input class="modal-name-input" type="text" name="username" id="username" value="<?php echo $user['username'] ?: ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="bio">Bio:</label>
                        <textarea class="modal-bio-input" name="bio" id="bio" rows="4"><?php echo $user['bio'] ?: ''; ?></textarea>
                    </div>
                    <button type="submit" class="save-button">Save</button>
                </form>
            </div>
        </div>
        <form class="form-container" action="controller/handle-post.php" method="post" enctype="multipart/form-data">
            <h1 class="post-manager-title">Create a Post</h1>
            <div class="blog-input-container">
                <div class="blog-title-container">
                    <input required class="text-input" type="text" name="title" id="title" placeholder="Blog Title">
                </div>
                <div class="category-container">
                    <div class="category">
                        <select required name="category" id="category" class="sub-category-select1" onchange="filterSubCategories(this.value);">
                            <option value="" disabled selected>Category</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>"><?php echo $category['category_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sub-category" id="sub-categories">
                        <div id="subCategoryContainer" class="sub-category" style="display:none;">
                            <select required name="subCategory" id="subCategorySelect" class="sub-category-select">
                                <option value="" disabled selected>Sub-Category</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="blog-content-container">
                    <textarea required class="textarea" name="blog-post" id="blog-post" cols="30" rows="10" placeholder="Blog Post"></textarea>
                </div>
                <div class="blog-image-container">
                    <label class="text-title" for="imageUpload">Upload image:</label>
                    <input required class="image-input" type="file" name="image" id="imageUpload" accept="image/*">
                </div>
                <button class="submit-button">Post</button>
            </div>
        </form>
        <div class="line"></div>
        <div class="blog-list-container">
            <h1 class="blog-title">My Blog Posts</h1>
            <div class="blog-card-container">
                <?php if (count($blogPosts) > 0): ?>
                    <?php foreach ($blogPosts as $post): ?>
                        <div class="blog-card">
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
                                                <img class="blog-verified-icon" src="resources/images/approved.png" alt="Verified User">
                                            <?php endif; ?>
                                        </div>
                                        <p class="publish-date"><?= htmlspecialchars($post['post_date']) ?></p>
                                    </div>
                                </div>
                                <img class="blog-image" src="uploads/<?= htmlspecialchars($post['image_name']) ?>" alt="Image for <?= htmlspecialchars($post['title']) ?>">
                            </div>
                            <p class="blog-card-description"><?= htmlspecialchars(truncate_content($post['content'], 50)) ?></p>
                            <a class="learn-more-link" href="blog-detail.php?id=<?= htmlspecialchars($post['post_id']) ?>">learn more</a>
                            <form action="controller/delete_post.php" method="post">
                                <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['post_id']) ?>">
                                <button type="submit" name="delete_post" class="delete-button">Delete</button>
                            </form>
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
    <?php 
        include 'layout/footer.php'; 
    ?>
</body>
<script>
// Get the modal
var modal = document.getElementById('editProfileModal');

// Get the button that opens the modal
var btn = document.getElementsByClassName("edit-button")[0];

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function(event) {
    event.preventDefault();  // Prevent default button action
    event.stopPropagation(); // Stop event propagation
    modal.style.display = "block";
}
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

function filterSubCategories(categoryId) {
    // Define the sub-categories (as a PHP array converted to JSON)
    var subCategories = <?php echo json_encode($subCategories); ?>;
    
    // Filter the sub-categories based on the selected category
    var filteredSubCategories = subCategories.filter(sc => sc.category_id == categoryId);
    
    // Get the sub-category select element and clear existing options
    var subCategorySelect = document.getElementById('subCategorySelect');
    subCategorySelect.innerHTML = '<option value="" disabled selected>Sub-Category</option>';

    // Populate the select element with the filtered sub-categories
    filteredSubCategories.forEach(function(subCategory) {
        var option = document.createElement('option');
        option.value = subCategory.sub_category_id;
        option.textContent = subCategory.sub_category_name;
        subCategorySelect.appendChild(option);
    });

    // Show the sub-category select element
    document.getElementById('subCategoryContainer').style.display = 'block';
}
document.addEventListener("DOMContentLoaded", function() {
        var lastId = <?= end($blogPosts)['post_id'] ?? 0; ?>;
        var loadMoreBtn = document.querySelector(".load-more-button");
        var totalPosts = parseInt(loadMoreBtn.getAttribute('data-total'));

        function loadMorePosts() {
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var newPosts = this.responseText;
                if (newPosts.trim() !== "") {
                    var blogCardContainer = document.querySelector('.blog-card-container');
                    blogCardContainer.innerHTML += newPosts;
                    
                    // Update the lastId with the last post loaded
                    var lastPost = document.querySelector('.blog-card:last-child');
                    lastId = parseInt(lastPost.getAttribute('data-id'));
                    
                    // Update the currentPostCount and decide whether to display the Load More button
                    var currentPostCount = document.querySelectorAll('.blog-card').length;
                    if (currentPostCount >= totalPosts) {
                        loadMoreBtn.style.display = 'none';
                    }
                } else {
                    loadMoreBtn.style.display = 'none';
                }
            }
        };
        xhttp.open("GET", "controller/load_more_posts_on_profile.php?last_id=" + lastId, true);
        xhttp.send();
    }
        loadMoreBtn.addEventListener('click', loadMorePosts);
    });
    document.querySelectorAll('.delete-button').forEach(function(button) {
    button.onclick = function(e) {
        if (!confirm('Are you sure you want to delete this post?')) {
            e.preventDefault();
        }
    };
});
</script>
</html>
