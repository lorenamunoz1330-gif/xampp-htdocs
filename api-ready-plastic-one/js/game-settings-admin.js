function saveDay() {
  const day = document.getElementById("daySelect").value;

  fetch("api/update_game_day.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ day })
  })
  .then(r => r.json())
  .then(j => alert(j.message || j.error))
  .catch(e => alert("Error guardando día"));
}
