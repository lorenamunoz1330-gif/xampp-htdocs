document.getElementById("btnLogin").addEventListener("click", login);

function login() {
  fetch("api/admin_login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "include",
    body: JSON.stringify({
      user: document.getElementById("user").value.trim(),
      pass: document.getElementById("pass").value
    })
  })
  .then(res => res.json())
  .then(res => {
    if (res.success) {
      window.location.href = "ranking_admin.html";
    } else {
      showError("Credenciales incorrectas");
    }
  })
  .catch(() => {
    showError("Error de conexión");
  });
}

function showError(msg) {
  const el = document.getElementById("login-error");
  el.textContent = msg;
  el.style.display = "block";
}
