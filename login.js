document.getElementById("loginForm").addEventListener("submit", function(e) {
 let username = document.getElementById("username").value;
 let password = document.getElementById("password").value;
 let message = document.getElementById("message");
 if (username.length < 3) {
 e.preventDefault();
 message.style.color = "red";
 message.textContent = "Username harus minimal 3 karakter!";
 return false;
 }
 if (password.length < 3) {
 e.preventDefault();
 message.style.color = "red";
 message.textContent = "Password harus minimal 3 karakter!";
 return false;
 }
});