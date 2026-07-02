// Load from LocalStorage
let posts = JSON.parse(localStorage.getItem("forumPosts")) || [];

// Save to LocalStorage
function savePosts() {
    localStorage.setItem("forumPosts", JSON.stringify(posts));
}

// Display Posts
function displayPosts() {
    let container = document.getElementById("posts");
    container.innerHTML = "";

    posts.forEach((post, index) => {
        let div = document.createElement("div");
        div.className = "post";

        div.innerHTML = `
            <h4>${post.username}</h4>
            <p>${post.message}</p>
            <button class="delete-btn" onclick="deletePost(${index})">Delete</button>
            <button class="reply-btn" onclick="showReplyBox(${index})">Reply</button>

            <div id="replyBox-${index}"></div>
            <div>
                ${post.replies.map(r => `
                    <div class="reply">
                        <b>${r.name}</b>: ${r.message}
                    </div>
                `).join("")}
            </div>
        `;

        container.appendChild(div);
    });
}

// Add Post
function addPost() {
    let username = document.getElementById("username").value;
    let message = document.getElementById("message").value;

    if (!username || !message) {
        alert("Fill all fields");
        return;
    }

    posts.unshift({
        username,
        message,
        replies: []
    });

    savePosts();
    displayPosts();

    document.getElementById("username").value = "";
    document.getElementById("message").value = "";
}

// Delete Post
function deletePost(index) {
    posts.splice(index, 1);
    savePosts();
    displayPosts();
}

// Show Reply Box
function showReplyBox(index) {
    document.getElementById(`replyBox-${index}`).innerHTML = `
        <input type="text" id="rname-${index}" placeholder="Your Name">
        <input type="text" id="rmsg-${index}" placeholder="Reply">
        <button onclick="addReply(${index})">Submit</button>
    `;
}

// Add Reply
function addReply(index) {
    let name = document.getElementById(`rname-${index}`).value;
    let message = document.getElementById(`rmsg-${index}`).value;

    if (!name || !message) {
        alert("Fill reply fields");
        return;
    }

    posts[index].replies.push({ name, message });

    savePosts();
    displayPosts();
}

// Initial Load
displayPosts();
