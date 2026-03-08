// js/brt-frontend.js
(function () {
  if (typeof BRT_DATA === 'undefined') {
    console.warn('BRT_DATA no definido. Asegúrate de que el plugin lo localice correctamente.');
    return;
  }

  document.addEventListener("DOMContentLoaded", () => {
    const trivia0 = document.getElementById(BRT_DATA.uid0);
    const trivia1 = document.getElementById(BRT_DATA.uid1);
    const btn_trivia0 = document.getElementById("btn-" + BRT_DATA.uid0);
    const btn_trivia1 = document.getElementById("btn-" + BRT_DATA.uid1);

    // Conectar al servidor Socket.IO (la URL viene de PHP)
    const socket = io(BRT_DATA.socketServer);

    socket.on("connect", () => {
      console.log("✅ Conectado al servidor con ID:", socket.id);
    });

    socket.on("estadoBoton", (data) => {
      console.log("📩 Estado recibido:", data);

      // Normalizar button como string para comparar
      const btn = String(data.button);

      // BOTÓN 0
      if (btn === '0') {
        if (trivia0) trivia0.style.display = data.show ? "block" : "none";
        if (btn_trivia0) btn_trivia0.style.display = data.show ? "block" : "none";
        if (data.show && trivia1) trivia1.style.display = "none";
        if (data.show && btn_trivia1) btn_trivia1.style.display = "none";
      }

      // BOTÓN 1
      if (btn === '1') {
        if (trivia1) trivia1.style.display = data.show ? "block" : "none";
        if (btn_trivia1) btn_trivia1.style.display = data.show ? "block" : "none";
        if (data.show && trivia0) trivia0.style.display = "none";
        if (data.show && btn_trivia0) btn_trivia0.style.display = "none";
      }
    });
  });
})();
