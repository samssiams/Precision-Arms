<?php
include 'controller/database.php';

if (!$conn) {
    die('Database connection failed');
}

session_start();
$user_id = $_SESSION['user_id'];
$cssPath = "resources/css/user/archive.css";
include 'layout/head.php';
include 'layout/navbar.php';
include 'controller/truncate_content.php';

// Prepare SQL query using bound parameters to filter archived posts for the logged-in user
$query = "SELECT bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, i.image_name, c.category_name, sc.sub_category_name 
          FROM blog_posts bp 
          JOIN users u ON bp.user_id = u.user_id 
          JOIN categories c ON bp.category_id = c.category_id 
          JOIN sub_categories sc ON bp.sub_category_id = sc.sub_category_id 
          LEFT JOIN images i ON bp.image_id = i.image_id 
          WHERE bp.is_archived = 1 AND bp.user_id = :user_id
          ORDER BY bp.post_id DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
?>
<h1 class="archive-title">Archived Posts</h1>
<div class="blog-card-container">
    <?php if ($stmt->rowCount() > 0): ?>
        <?php while ($post = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="blog-card" data-id="<?php echo htmlspecialchars($post['post_id']); ?>">
                <div class="blog-heading-container">
                    <div class="heading-first-section">
                        <div class="tags-container">
                            <p class="tag-name"><?= htmlspecialchars($post['category_name']); ?></p>
                            <p class="tag-name"><?= htmlspecialchars($post['sub_category_name']); ?></p>
                        </div>
                        <div class="info-container">
                            <h1 class="title-name"><?= htmlspecialchars($post['title']); ?></h1>
                            <div class="author-name-container">
                                <p class="author-name"><?= htmlspecialchars($post['name']); ?></p>
                                <?php if ($post['is_premium_user']): ?>
                                    <img class="verified-icon" src="resources/images/approved.png" alt="Verified User">
                                <?php endif; ?>
                            </div>
                            <p class="publish-date"><?= htmlspecialchars($post['post_date']); ?></p>
                        </div>
                    </div>
                    <img class="blog-image" src="uploads/<?= htmlspecialchars($post['image_name']); ?>" alt="Image for <?= htmlspecialchars($post['title']); ?>">
                </div>
                <p class="blog-card-description"><?= htmlspecialchars($post['content']); ?></p>
                <button class="recover-btn" data-post-id="<?= $post['post_id']; ?>">Recover</button>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <h1 class="no-blog">No archived blog post available at the moment.</h1>
    <?php endif; ?>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var recoverButtons = document.querySelectorAll('.recover-btn');
    recoverButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var postId = this.getAttribute('data-post-id');
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState === 4) {
                    console.log(this.responseText); // Check what you actually get back
                    if (this.status === 200) {
                        var response = JSON.parse(this.responseText);
                        if (response.success) {
                            alert('Post recovered successfully!');
                            location.reload(); // Reload the page to reflect changes
                        } else {
                            alert('Failed to recover the post.');
                        }
                    } else {
                        alert('Something went wrong with the request.');
                    }
                }
            };
            xhttp.open("POST", "controller/recover_post.php", true);
            xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhttp.send("post_id=" + postId);
        });
    });
});
</script>
<?php
include 'layout/footer.php';
?>