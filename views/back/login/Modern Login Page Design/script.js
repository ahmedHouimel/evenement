const container = document.getElementById("container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

registerBtn.addEventListener("click", () => {
  container.classList.add("active");
});

loginBtn.addEventListener("click", () => {
  container.classList.remove("active");
});


function showModal(message) {
  document.getElementById('modalMessage').innerText = message;
  document.getElementById('registerModal').style.display = 'block';
}
document.getElementById('closeModal').onclick = function() {
  document.getElementById('registerModal').style.display = 'none';
};
window.onclick = function(event) {
  if (event.target == document.getElementById('registerModal')) {
    document.getElementById('registerModal').style.display = 'none';
  }
};