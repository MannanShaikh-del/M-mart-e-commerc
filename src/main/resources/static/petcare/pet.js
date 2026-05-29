console.log("JS Loaded Successfully");

// Select all Add buttons
const addButtons = document.querySelectorAll('.add');
const cartCountSpan = document.querySelector('.count');

// Load existing cart
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Show correct cart count on shopping page
cartCountSpan.textContent = cart.length;

// Add items to cart
addButtons.forEach(button => {
  button.addEventListener('click', (e) => {

    const box = e.target.closest('.box');
    const name = box.querySelector('h2').innerText;

    // Clean price
    const priceText = box.querySelector('.Price').innerText.replace(/[^0-9]/g, '');
    const price = parseInt(priceText);

    // Add new item
    cart.push({ name, price });

    // Save to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Update count
    cartCountSpan.textContent = cart.length;
  });
});

// Update count when returning to this page
document.addEventListener("visibilitychange", () => {
  if (!document.hidden) {
    cart = JSON.parse(localStorage.getItem("cart")) || [];
    cartCountSpan.textContent = cart.length;
  }
});

// Redirect to cart page
document.querySelector('.nav-cart').addEventListener('click', () => {
  window.location.href = 'petcart.html';
});
