<!DOCTYPE html>
<html lang="en">
<?php 
    $cssPath = "../resources/css/admin/home.css";
    include 'layouts/head.php';     
    include 'layouts/sidebar.php'; 
    include '../controller/load_users.php';
?>
<body>
    <div class="main-container">
        <h1 class="user-list-title">User List</h1>
        <div class="user-card-container">
            <?php foreach ($users as $user): ?>
                <div class="user-card">
                    <div class="profile-container">
                        <img class="profile-picture" src="../uploads/profile_pictures/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="">
                        <div class="profile-info-container">
                            <div class="name-container">
                                <h1 class="name"><?php echo htmlspecialchars($user['name']); ?></h1>
                                <?php if ($user['is_premium_user']): ?>
                                    <img class="approved-icon" src="../resources/images/approved.png" alt="">
                                <?php endif; ?>
                            </div>
                            <p class="username">@<?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                    </div>
                    <p class="bio"><?php echo htmlspecialchars($user['bio']); ?></p>
                    <div class="post-count-container">
                        <h1 class="post-count"><?php echo htmlspecialchars($user['post_count']); ?></h1>
                        <p class="post-count-title">NUMBER OF POSTS</p>
                    </div>
                    <button class="delete-button" data-user-id="<?php echo $user['user_id']; ?>">Delete</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
<script>
let start = 6;
window.onscroll = function() {
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight) {
        loadMoreUsers();
    }
};

function loadMoreUsers() {
    // AJAX call to 'load_more_users.php'
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.querySelector('.user-card-container').innerHTML += this.responseText;
            start += 3;
        }
    };
    xhttp.open("GET", "../controller/load_more_users.php?start=" + start, true);
    xhttp.send();
}
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('delete-button')) {
        var userId = event.target.getAttribute('data-user-id');
        deleteUser(userId, event.target);
    }
});

function deleteUser(userId, buttonElement) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            if (this.responseText.includes('successfully')) {
                // Remove the user card from the DOM
                var userCard = buttonElement.closest('.user-card');
                userCard.remove();
            } else {
                alert('Error: ' + this.responseText);
            }
        }
    };
    xhttp.open("POST", "../controller/delete_user.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("user_id=" + userId);
}
</script>
</html>
