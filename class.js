function filterCards(subject){
    const cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        if(subject === "all"){
            card.style.display = "block";
        }
        else if(card.dataset.subject === subject){
            card.style.display = "block";
        }
        else{
            card.style.display = "none";
        }
    });
}

function searchCards(){
    const input = document.getElementById("searchInput").value.toLowerCase();
    const cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        const text = card.innerText.toLowerCase();
        if(text.includes(input)){
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}

const btn = document.getElementById("menuBtn");
const nav = document.getElementById("navLinks");

btn.addEventListener("click", () => {
  nav.classList.toggle("active");
});
