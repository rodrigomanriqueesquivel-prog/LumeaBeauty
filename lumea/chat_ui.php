<?php
// 🧠 DETECTOR INTELIGENTE DE APARTADO - LUMÉA
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina_actual = basename($_SERVER['PHP_SELF']);
$nombre_usuario = (isset($_SESSION['login'])) ? htmlspecialchars($_SESSION['login']) : "hermosa";

// Valores por defecto (Inicio o Index)
$contexto_chat = "inicio";
$mensaje_bienvenida = "¡Hola, " . $nombre_usuario . "! ✨ Qué alegría tenerte en LUMÉA. Cuéntame, ¿estás buscando consentirte hoy o tienes en mente algún tratamiento especial?";
$sugerencias_botones = [
    ["texto" => "✨ Ver Servicios", "valor" => "servicios"],
    ["texto" => "🎁 Promociones", "valor" => "promociones"],
    ["texto" => "⏰ Horarios", "valor" => "horarios"],
    ["texto" => "📍 Ubicación", "valor" => "ubicacion"]
];

// Ajustar según la sección actual
if ($pagina_actual == 'productos.php' || $pagina_actual == 'servicios.php') {
    $contexto_chat = "servicios";
    $mensaje_bienvenida = "¡Hola, " . $nombre_usuario . "! 💎 Estás revisando nuestro catálogo premium. ¿Te llama la atención alguno de nuestros faciales, masajes o prefieres un combo completo para relajarte?";
    $sugerencias_botones = [
        ["texto" => "🎁 Combos Especiales", "valor" => "combos"],
        ["texto" => "💆 Masaje Relajante", "valor" => "masaje relajante"],
        ["texto" => "✨ Limpieza Facial", "valor" => "limpieza facial"],
        ["texto" => "📅 Agendar Cita", "valor" => "reservar"]
    ];

} elseif ($pagina_actual == 'contacto.php') {
    $contexto_chat = "contacto";
    $mensaje_bienvenida = "¡Hola, " . $nombre_usuario . "! 📍 Aquí tienes toda nuestra información para visitarnos en Los Olivos. ¿Quieres que te envíe la ubicación exacta de Google Maps o prefieres llamarnos?";
    $sugerencias_botones = [
        ["texto" => "🗺️ Ubicación Exacta", "valor" => "como llegar"],
        ["texto" => "🟢 WhatsApp Directo", "valor" => "whatsapp"],
        ["texto" => "⏰ Horarios de Atención", "valor" => "horarios"]
    ];

} elseif ($pagina_actual == 'carrito.php') {
    $contexto_chat = "carrito";
    $mensaje_bienvenida = "🛒 ¡Excelente elección, " . $nombre_usuario . "! Tienes un gusto impecable para tu bienestar. ¿Tienes alguna consulta sobre los métodos de pago o cómo asegurar tu reserva?";
    $sugerencias_botones = [
        ["texto" => "💳 Métodos de Pago", "valor" => "metodos de pago"],
        ["texto" => "✨ Confirmar mi Reserva", "valor" => "confirmar reserva"],
        ["texto" => "🛡️ ¿Es seguro comprar?", "valor" => "seguridad"]
    ];
}
?>

<button onclick="toggleChat()" class="chat-btn">
    💬
</button>

<div id="chat" class="chat-widget">

    <div class="chat-header">
        <div class="chat-header-title">
            <span class="online-status">●</span> ✨ LÚMEA Asistente
        </div>
        <span onclick="toggleChat()" class="close-chat">✕</span>
    </div>

    <div class="chat-body" id="chat-content">
        <div class="bot-msg">
            <?php echo $mensaje_bienvenida; ?>
        </div>
    </div>

    <div class="quick-replies" id="chat-replies">
        <?php foreach ($sugerencias_botones as $boton): ?>
            <button onclick="mensajeRapido('<?php echo $boton['valor']; ?>')">
                <?php echo $boton['texto']; ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="chat-input-area">
        <input
            type="text"
            id="mensaje"
            placeholder="Escribe tu consulta aquí..."
            onkeypress="if(event.key==='Enter'){enviarMensaje();}"
            autocomplete="off"
        >
        <button onclick="enviarMensaje()">
            ➤
        </button>
    </div>

</div>

<style>
/* --- ESTILOS CON LA POSICIÓN ORIGINAL QUE ME PEDISTE --- */
.chat-btn {
    position: fixed;
    bottom: 90px;       /* ⬅️ Tu altura original */
    right: 20px;
    width: 65px;        /* ⬅️ Tu tamaño original */
    height: 65px;       /* ⬅️ Tu tamaño original */
    border: none;
    border-radius: 50%;
    background: #D1C4E9;
    font-size: 24px;
    cursor: pointer;
    z-index: 999999;
    box-shadow: 0 8px 25px rgba(0,0,0,.1);
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-btn:hover {
    transform: scale(1.08);
}

.chat-widget {
    position: fixed;
    right: 20px;
    bottom: 170px;      /* ⬅️ Tu apertura original encima del botón */
    width: 340px;       /* ⬅️ Tu ancho original */
    height: 520px;
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    display: none;
    flex-direction: column; /* Estricto en columna para que no se desborde */
    box-shadow: 0 15px 40px rgba(0,0,0,.1);
    z-index: 999999;
    border: 1px solid rgba(138, 111, 191, 0.1);
    font-family: 'Montserrat', sans-serif;
}

.chat-header {
    background: #D1C4E9;
    padding: 15px 20px;
    font-weight: 600;
    color: #333;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.online-status {
    color: #2ec4b6;
    margin-right: 5px;
    font-size: 14px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 0.4; }
    50% { opacity: 1; }
    100% { opacity: 0.4; }
}

.close-chat {
    cursor: pointer;
    font-size: 16px;
    opacity: 0.7;
    transition: opacity 0.2s;
}
.close-chat:hover { opacity: 1; }

.chat-body {
    flex: 1; 
    overflow-y: auto; /* Permite scroll interno de mensajes sin romper la caja */
    padding: 20px 15px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: #fafafc;
}

.bot-msg {
    background: #ffffff;
    padding: 12px 16px;
    border-radius: 4px 16px 16px 16px;
    max-width: 85%;
    font-size: 13.5px;
    line-height: 1.5;
    color: #444;
    align-self: flex-start;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    border: 1px solid #f0edf5;
}

.user-msg {
    background: #D1C4E9;
    color: #222;
    padding: 12px 16px;
    border-radius: 16px 16px 4px 16px;
    max-width: 85%;
    font-size: 13.5px;
    line-height: 1.5;
    align-self: flex-end;
    box-shadow: 0 2px 8px rgba(209, 196, 233, 0.4);
}

.quick-replies {
    padding: 12px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    background: #ffffff;
    border-top: 1px solid #f0edf5;
}

.quick-replies button {
    padding: 8px 14px;
    border: 1px solid rgba(138, 111, 191, 0.2);
    border-radius: 20px;
    background: #ffffff;
    cursor: pointer;
    font-size: 12px;
    color: #555;
    font-weight: 500;
    transition: all 0.2s ease;
}

.quick-replies button:hover {
    background: #8A6FBF;
    color: #ffffff;
    border-color: #8A6FBF;
}

.chat-input-area {
    display: flex;
    background: #ffffff;
    border-top: 1px solid #eee;
    padding: 5px;
}

.chat-input-area input {
    flex: 1;
    border: none;
    padding: 12px 15px;
    outline: none;
    font-size: 13.5px;
    background: transparent;
}

.chat-input-area button {
    width: 50px;
    border: none;
    background: #D1C4E9;
    color: #333;
    cursor: pointer;
    font-size: 16px;
    border-radius: 12px;
    transition: background 0.2s;
    margin: 4px;
}

.chat-input-area button:hover {
    background: #bcaaa4;
}
</style>

<script>
const contextoActual = "<?php echo $contexto_chat; ?>";

function toggleChat(){
    let chat = document.getElementById("chat");
    chat.style.display = chat.style.display === "flex" ? "none" : "flex";
    if(chat.style.display === "flex") {
        irAlFinal();
    }
}

function mensajeRapido(texto){
    document.getElementById("mensaje").value = texto;
    enviarMensaje();
}

function irAlFinal() {
    let content = document.getElementById("chat-content");
    content.scrollTop = content.scrollHeight;
}

function enviarMensaje(){
    let input = document.getElementById("mensaje");
    let texto = input.value.trim();

    if(texto === "") return;

    let chat = document.getElementById("chat-content");

    // Mensaje de usuario seguro
    let userDiv = document.createElement("div");
    userDiv.className = "user-msg";
    userDiv.textContent = texto;
    chat.appendChild(userDiv);

    input.value = "";
    irAlFinal();

    // Carga "Escribiendo..."
    let loading = document.createElement("div");
    loading.className = "bot-msg";
    loading.innerHTML = "<i>Escribiendo...</i>";
    chat.appendChild(loading);
    irAlFinal();

    // Consulta con contexto dinámico
    fetch("get_response.php?q=" + encodeURIComponent(texto) + "&contexto=" + encodeURIComponent(contextoActual))
    .then(res => res.text())
    .then(data => {
        loading.remove();

        let botDiv = document.createElement("div");
        botDiv.className = "bot-msg";
        botDiv.innerHTML = data;
        chat.appendChild(botDiv);
        
        irAlFinal();
    })
    .catch(err => {
        loading.remove();
        console.error(err);
    });
}
</script>