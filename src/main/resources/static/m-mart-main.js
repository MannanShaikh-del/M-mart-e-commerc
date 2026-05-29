// Search items with their target pages
const items = {
  "Clothes": "clothes/M-MartClothes.html",
  "Furniture": "Furniture/Furniture.html",
  "Electronics": "Electronics/Electronics.html",
  "Health & Personal Care":"Health & Personal Care/Health & Personal Care.html",
  "Beauty Products":"beauty/beauty.html",
  "petcare.html":"petcare/petcare.html",
  "toys":"toys/toys.html",
  "Discover fashion trend":"discover fashion trend/discover.html"

};

function showSuggestions() {
  let input = document.getElementById("search").value.toLowerCase();
  let suggestions = document.getElementById("suggestions");
  suggestions.innerHTML = "";

  if (input) {
    Object.keys(items).forEach(item => {
      if (item.toLowerCase().includes(input)) {
        let div = document.createElement("div");
        div.textContent = item;
        div.onclick = function () {
          document.getElementById("search").value = item;
          suggestions.innerHTML = "";
          window.location.href = items[item]; // go to page on click
        };
        suggestions.appendChild(div);
      }
    });
  }
}

// Handle Enter key
document.getElementById("search").addEventListener("keydown", function (event) {
  if (event.key === "Enter") {
    event.preventDefault(); // stop form from submitting
    let value = this.value.trim();
    if (items[value]) {
      window.location.href = items[value]; // redirect if exact match
    } else {
      alert("No matching page found!");
    }
  }
});

/*slicer*/
const openBtn = document.getElementById('openSlicer');
const closeBtn = document.getElementById('closeSlicer');
const slicer = document.getElementById('slicer');
const overlay = document.getElementById('overlay');

openBtn.addEventListener('click', () => {
  slicer.classList.add('open');
  overlay.classList.add('show');
});

closeBtn.addEventListener('click', () => {
  slicer.classList.remove('open');
  overlay.classList.remove('show');
});

overlay.addEventListener('click', () => {
  slicer.classList.remove('open');
  overlay.classList.remove('show');
});

  window.onload = function(){

  const email = sessionStorage.getItem("email");

  if(email){

  const welcome = document.getElementById("welcome-text");
  const emailText = document.getElementById("email-text");

  if(welcome && emailText){

  const username = email.split("@")[0];

  welcome.innerText = "Welcome,";
  emailText.innerText = username;
}
}
}
