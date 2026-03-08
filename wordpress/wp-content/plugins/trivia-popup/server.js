// server.js

const express = require('express');
const http = require('http');
const { Server } = require('socket.io');

const app = express();
const server = http.createServer(app);

// Inicializar Socket.IO con configuración CORS
const io = new Server(server, {
  cors: {
    origin: 'https://mundialdenegociosaltipal.com',
    methods: ['GET', 'POST']
  },
  transports: ['websocket', 'polling'] // ESTA LÍNEA ES CLAVE
});

// Middleware para parsear JSON en peticiones POST
app.use(express.json());

// Ruta para recibir estado del botón desde WordPress
app.post('/emit', (req, res) => {
  const { show } = req.body;

  if (typeof show === 'boolean') {
    io.emit('estadoBoton', { show });
    console.log('Estado del botón emitido:', show);
    res.status(200).send({ success: true });
  } else {
    console.warn('Petición inválida:', req.body);
    res.status(400).send({ success: false, error: 'Formato incorrecto' });
  }
});

// Evento de conexión de clientes Socket.IO
io.on('connection', (socket) => {
  console.log('Usuario conectado:', socket.id);

  socket.on('botonPresionado', () => {
    console.log(`Botón presionado por: ${socket.id}`);
    // Aquí puedes emitir otro evento, guardar en BD, etc.
  });
});

// Iniciar el servidor en el puerto 
server.listen(3001, () => {
  console.log('🚀 Servidor Socket.IO escuchando en puerto 3001');
});
