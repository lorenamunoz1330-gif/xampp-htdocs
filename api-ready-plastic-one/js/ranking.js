document.addEventListener("DOMContentLoaded", () => {

  fetch("api/ranking_all.php")
    .then(res => res.json())
    .then(data => {

      if (!data.success) {
        console.error("Error en API", data);
        return;
      }

      const tbody = document.getElementById("ranking-body");
      if (!tbody) {
        console.error("No existe #ranking-body");
        return;
      }

      tbody.innerHTML = "";

      data.data.forEach((user, index) => {

        const series = Array.isArray(user.series) ? user.series : [];

        const pistas = Array.from({ length: 8 }, (_, i) => series[i] != null ? series[i] : "-");

        const tr = document.createElement("tr");
        const nombreFormateado = capitalizeName(user.user_name);

        tr.innerHTML = `
          <td class="num">${index + 1}</td>
          <td class="name_player">${nombreFormateado || "-"}</td>
          <td class="pista num_1">${pistas[0]}</td>
          <td class="pista num_2">${pistas[1]}</td>
          <td class="pista num_3">${pistas[2]}</td>
          <td class="value_user">${pistas[3]}</td>
          <td class="value_user">${pistas[4]}</td>
          <td class="value_user">${pistas[5]}</td>
          <td class="value_user">${pistas[6]}</td>
          <td class="value_user">${pistas[7]}</td>
          <td class="value_score ${index < 3 ? 'totalPositions' : ''}">
            ${user.total != null ? user.total : "-"}
          </td>
        `;

        tbody.appendChild(tr);
      });

    })
    .catch(err => {
      console.error("Error ranking:", err);
    });

  function capitalizeName(name) {
      return name
          .toLowerCase()
          .split(" ")
          .map(word => word.charAt(0).toUpperCase() + word.slice(1))
          .join(" ");
  }

});