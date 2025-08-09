function vote(button, type) {
    var voteCircle = button.parentElement;
    var voteCountSpan = voteCircle.querySelector('.vote-count');
    var currentCount = parseInt(voteCountSpan.textContent);
    var postId = voteCircle.parentElement.getAttribute('data-post-id');

    if (type === 'up') {
        currentCount++;
        voteCircle.classList.add('upvoted');
        voteCircle.classList.remove('downvoted');
    } else {
        currentCount--;
        voteCircle.classList.add('downvoted');
        voteCircle.classList.remove('upvoted');
    }

    voteCountSpan.textContent = currentCount;

    var xhttp = new XMLHttpRequest();
    xhttp.open("POST", "vote.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("post_id=" + postId + "&vote_type=" + type);
}
