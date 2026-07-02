// Chatbot Toggle
const chatToggle = document.getElementById("chatToggle");
const chatBox = document.getElementById("chatBox");

chatToggle.addEventListener("click", function() {
    if (chatBox.style.display === "block") {
        chatBox.style.display = "none";
    } else {
        chatBox.style.display = "block";
    }
});



  const blogs = document.querySelectorAll('.blog');

  window.addEventListener('scroll', () => {
    blogs.forEach(blog => {
      const top = blog.getBoundingClientRect().top;

      if (top < window.innerHeight - 100) {
        blog.classList.add('show');   // scroll down → show
      } else {
        blog.classList.remove('show'); // scroll up → hide
      }
    });
  });

const btn = document.getElementById("menuBtn");
const nav = document.getElementById("navLinks");

btn.addEventListener("click", () => {
  nav.classList.toggle("active");
});


