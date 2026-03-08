<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos ACV App</title>
  <style>
    table {
      border-collapse: collapse;
      width: 100%;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }
    th {
      background: #f4f4f4;
    }
  </style>
</head>
<body>
  <h1>Datos - ACV App</h1>
  <table id="tablaDatos">
    <thead>
      <tr>
        <th>#</th>
        <th>IP</th>
        <th>Uso la app</th>
        <th>Clic boton empezar</th>
        <th>Clic boton reintentar</th>
        <th>Clic boton descargar</th>
        <th>Clic boton tomar foto</th>
        <th>Fecha</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

<script>
fetch("save_data_acv.php") 
  .then(res => res.json())
  .then(json => {
    if (json.status === "success") {
      const data = json.data;
      const tbody = document.querySelector("#tablaDatos tbody");
      tbody.innerHTML = "";

      // 🔹 Calcular totales de hoy por IP (opcional, para resumen)
      const hoy = new Date().toISOString().split("T")[0];
      const totalesHoy = {};
      data.forEach(item => {
        if (!item.created_ad.startsWith(hoy)) return;
        const ip = item.ip;
        if (!totalesHoy[ip]) {
          totalesHoy[ip] = {
            usage_count: 0,
            clic_start: 0,
            clic_retry: 0,
            clic_download: 0,
            clic_take_photo: 0
          };
        }
        totalesHoy[ip].usage_count += parseInt(item.usage_count);
        totalesHoy[ip].clic_start += parseInt(item.clic_start);
        totalesHoy[ip].clic_retry += parseInt(item.clic_retry);
        totalesHoy[ip].clic_download += parseInt(item.clic_download);
        totalesHoy[ip].clic_take_photo += parseInt(item.clic_take_photo);
      });

      // 🔹 Mostrar todos los registros tal cual vienen en la BD
      let count = 1;
      let rows = "";
      data.forEach(item => {
        rows += `
          <tr>
            <td>${count++}</td>
            <td>${item.ip}</td>
            <td>${item.usage_count}</td>
            <td>${item.clic_start}</td>
            <td>${item.clic_retry}</td>
            <td>${item.clic_download}</td>
            <td>${item.clic_take_photo}</td>
            <td>${item.created_ad}</td>
          </tr>
        `;
      });

      // 🔹 (Opcional) agregar fila resumen de totales del día
      Object.entries(totalesHoy).forEach(([ip, total]) => {
        rows += `
          <tr style="font-weight:bold; background:#eef">
            <td>-</td>
            <td>${ip} (Totales hoy)</td>
            <td>${total.usage_count}</td>
            <td>${total.clic_start}</td>
            <td>${total.clic_retry}</td>
            <td>${total.clic_download}</td>
            <td>${total.clic_take_photo}</td>
            <td>-</td>
          </tr>
        `;
      });

      tbody.innerHTML = rows;

    } else {
      alert("Error: " + json.message);
    }
  })
  .catch(err => {
    console.error("Error:", err);
  });
</script>
</body>
</html>
