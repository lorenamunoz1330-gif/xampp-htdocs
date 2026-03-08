document.addEventListener('DOMContentLoaded', () => {
  const cover = document.getElementById('coverImage');
  const iframe = document.getElementById('arFrame');
let usageCount = 1;
 
  
  function sendUsage() {

    const data = {
      usage_count: usageCount
    };

    fetch('https://rebrandgame.com/app-acv/save_data_acv/save_data_acv.php', { // <-- Cambia por tu ruta real
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => console.log('Datos enviados:', res))
    .catch(err => console.error('Error enviando datos:', err));
  }
  sendUsage();
console.log("holi");
 setTimeout(() => {    cover.classList.add('fade-out');
    iframe.classList.add('show-iframe');
    
console.log("actualizamos");
  }, 4000);

  // 🔹 Enviar al cargar la página
  
});
