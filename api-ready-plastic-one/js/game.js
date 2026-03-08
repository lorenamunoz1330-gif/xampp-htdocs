document.addEventListener("DOMContentLoaded", async () => {
  await loadGameSettings();
  activarTargetsSegunDia(GAME_DAY);
});

function activarTargetsSegunDia(day) {
  console.log("Activando día:", day);

  if (day === 1) {
    console.log("Día 1 activo");
  }

  if (day === 2) {
    console.log("Día 2 activo");
  }

  if (day === 3) {
    console.log("Día 3 activo");
  }
}
