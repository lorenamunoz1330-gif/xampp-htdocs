let GAME_DAY = 1;

async function loadGameSettings() {
  try {
    const res = await fetch("api/get_game_day.php");
    const json = await res.json();

    if (!json || typeof json.day === "undefined") {
      console.warn("No se recibió day, usando 1");
      GAME_DAY = 1;
    } else {
      GAME_DAY = parseInt(json.day);
    }

    console.log("Día activo:", GAME_DAY);

    const daySelect = document.getElementById("daySelect");
    if (daySelect) {
      daySelect.value = GAME_DAY.toString();
    }

  } catch (e) {
    console.error("Error cargando settings", e);
    GAME_DAY = 1;
  }
}
