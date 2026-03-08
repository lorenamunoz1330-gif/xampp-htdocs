document.addEventListener("DOMContentLoaded", () => {

  fetch("api/check_session.php", { credentials: "include" })
    .then(r => r.json())
    .then(r => {
      if (!r.auth) {
        window.location.href = "login.html";
        return;
      }
      document.getElementById("content").style.display = "block";

      cargarRanking();
    });

});

function cargarRanking() {

  fetch("api/ranking_admin.php", { credentials: "include" })
    .then(r => r.json())
    .then(data => {

      if (!data.success) {
        console.error("Error ranking admin", data);
        return;
      }

      const tbody = document.getElementById("ranking-body");
      tbody.innerHTML = "";

      data.data.forEach((user, index) => {

        const series = Array.isArray(user.series) ? user.series : [];

        const pistas = Array.from({ length: 8 }, (_, i) => series[i] != null ? series[i] : "-");

        const tr = document.createElement("tr");
        const nombreFormateado = capitalizeName(user.user_name);

        tr.innerHTML = `
          <td>${index + 1}</td>
          <td>${nombreFormateado || "-"}</td>
          <td>${user.user_mail || "-"}</td>
          <td>${pistas[0]}</td>
          <td>${pistas[1]}</td>
          <td>${pistas[2]}</td>
          <td>${pistas[3]}</td>
          <td>${pistas[4]}</td>
          <td>${pistas[5]}</td>
          <td>${pistas[6]}</td>
          <td>${pistas[7]}</td>
          <td>${user.total != null ? user.total : "-"}</td>
        `;

        tbody.appendChild(tr);
      });
    });

  function capitalizeName(name) {
    return name
        .toLowerCase()
        .split(" ")
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(" ");
  }

}