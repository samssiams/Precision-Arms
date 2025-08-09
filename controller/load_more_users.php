<?php
include 'database.php'; // Include database connection
include 'load_users.php'; // Include the get_users function

$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$limit = 3; // Number of users to load in each batch

$users = get_users($start, $limit);

foreach ($users as $user) {
    echo "<div class=\"user-card\">";
    echo '    <div class="profile-container">';
    echo '        <img class="profile-picture" src="../uploads/profile_pictures/' . htmlspecialchars($user['profile_image']) . '" alt="">';
    echo '        <div class="profile-info-container">';
    echo '            <div class="name-container">';
    echo '                <h1 class="name">' . htmlspecialchars($user['name']) . '</h1>';
    if ($user['is_premium_user']) {
        echo '            <img class="approved-icon" src="../resources/images/approved.png" alt="">';
    }
    echo '            </div>';
    echo '            <p class="username">@' . htmlspecialchars($user['username']) . '</p>';
    echo '        </div>';
    echo '    </div>';
    echo '    <p class="bio">' . htmlspecialchars($user['bio']) . '</p>';
    echo '    <div class="post-count-container">';
    echo '        <h1 class="post-count">' . $user['post_count'] . '</h1>';
    echo '        <p class="post-count-title">NUMBER OF POST</p>';
    echo '    </div>';
    echo '<button class="delete-button" data-user-id="' . $user['user_id'] . '">Delete</button>';
    echo "</div>";
}
