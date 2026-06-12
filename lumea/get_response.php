<?php
// get_response.php - MOTOR CONVERSACIONAL INTELIGENTE LUMÉA
$query = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : '';
$contexto = isset($_GET['contexto']) ? $_GET['contexto'] : 'inicio';

// 1. RESPUESTAS PARA EL APARTADO DE CARRITO
if ($contexto === 'carrito') {
    if (preg_match('/(pago|pagar|metodo|tarjeta|yape|plin|banco|bcp|bbva)/', $query)) {
        echo "Aceptamos transferencias bancarias directas (BCP, BBVA) así como Yape y Plin para tu comodidad. Al darle clic a finalizar tu pedido, el sistema te mostrará los datos y códigos QR de abono de manera inmediata. 💳";
    } elseif (preg_match('/(confirmar|comprar|finalizar|reserva|pagar mi carrito)/', $query)) {
        echo "¡Excelente! Para asegurar tus tratamientos, solo completa los datos requeridos en el formulario del carrito y presiona el botón de confirmación abajo. Tu cita se pre-agendará de inmediato en nuestro sistema. ✨";
    } elseif (preg_match('/(seguro|seguridad|estafa|confiar)/', $query)) {
        echo "Puedes estar totalmente tranquila. En LUMÉA usamos pasarelas de confirmación seguras y tus datos están protegidos. Además, emitimos un comprobante detallado por cada servicio adquirido. 🛡️";
    } elseif (preg_match('/(modificar|cambiar|eliminar|borrar)/', $query)) {
        echo "Si deseas cambiar algún tratamiento o eliminarlo, puedes hacerlo dándole clic a la 'X' o al botón de remover al lado de cada ítem de tu lista en esta misma página. ❌";
    } else {
        echo "Cuéntame, ¿tienes alguna duda con el precio de tu sesión en el carrito o prefieres que te guíe sobre cómo realizar tu pago paso a paso? Estoy aquí contigo. 🛒";
    }
}

// 2. RESPUESTAS PARA EL APARTADO DE CONTACTO
elseif ($contexto === 'contacto') {
    if (preg_match('/(llegar|ubicacion|donde|direccion|maps|mapa|local)/', $query)) {
        echo "📍 Nos ubicamos en una zona súper céntrica de Lima: <b>Av. Universitaria 123, Los Olivos</b>. Estamos justo en frente del Mercado Covida. ¡Es facilísimo llegar tanto en transporte público como particular!";
    } elseif (preg_match('/(whatsapp|telefono|celular|llamar|numero)/', $query)) {
        echo "¡Por supuesto! Puedes escribirnos directamente a nuestro WhatsApp oficial haciendo clic al enlace de redes aquí abajo o agregando el número <b>+51 987 654 321</b>. ¡Ahí te agendamos en minutos! 🟢";
    } elseif (preg_match('/(horario|hora|abren|cierran|sabado|domingo)/', $query)) {
        echo "⏰ Nuestro horario de atención en el local de Los Olivos es de Lunes a Sábado desde las 9:00 AM hasta las 8:00 PM. ¡Te recomiendo separar con anticipación los fines de semana porque vuelan los cupos!";
    } else {
        echo "¡Me encantaría ayudarte a coordinar tu visita! ¿Te gustaría saber detalles sobre los estacionamientos cercanos o prefieres el enlace directo a nuestro WhatsApp corporativo? 🗺️";
    }
}

// 3. RESPUESTAS PARA EL APARTADO DE SERVICIOS / PRODUCTOS
elseif ($contexto === 'servicios') {
    if (preg_match('/(combo|regalo|promocion|oferta|paquete|combos)/', $query)) {
        echo "🎁 ¡Nuestros combos son lo más solicitado! El preferido de nuestras clientes es el <b>'Combo: Regalo para Ti'</b>, que incluye un masaje corporal completo descontracturante, limpieza facial profunda y mascarilla de colágeno premium por solo S/ 280. ¡Te ahorras un montón!";
    } elseif (preg_match('/(facial|limpieza|cutis|piel)/', $query)) {
        echo "La Limpieza Facial Profunda (S/ 120) es una maravilla para tu piel. Incluye exfoliación profesional, extracción de impurezas y una profunda nutrición celular para devolverle la luminosidad natural a tu rostro. ✨";
    } elseif (preg_match('/(masaje|relajante|estres|espalda)/', $query)) {
        echo "💆 ¡Uff, te lo mereces! Nuestro Masaje Relajante (S/ 150) es una terapia corporal completa diseñada minuciosamente para aliviar contracturas musculares y eliminar por completo el estrés acumulado.";
    } elseif (preg_match('/(precio|costo|cuanto|pestañas|cejas|manicure|gel)/', $query)) {
        echo "Claro que sí, nuestros precios individuales van desde S/ 80 en Manicure Gel, S/ 100 en Lifting de Pestañas y S/ 120 en tratamientos faciales. ¡Recuerda que puedes agregarlos a tu carrito directamente desde las tarjetas que ves en pantalla! 💰";
    } elseif (preg_match('/(reserva|cita|agendar)/', $query)) {
        echo "¡Separar tu espacio es facilísimo! Solo agrega el tratamiento que deseas al carrito usando los botones morados en esta página, y luego confirma tu horario desde la sección de compra. 📅";
    } else {
        echo "Qué gran elección es regalarse un momento de cuidado personal en LUMÉA. ¿Tienes dudas sobre la duración de algún tratamiento en particular, o te gustaría saber qué incluye exactamente uno de nuestros combos? 💎";
    }
}

// 4. RESPUESTAS GENERALES (INICIO / INDEX)
else {
    if (preg_match('/(hola|buenas|saludos|buenos dias|buenas tardes)/', $query)) {
        echo "¡Hola! Qué gusto saludarte. Cuéntame, ¿qué área de tu belleza o bienestar te gustaría consentir y resaltar el día de hoy? ✨";
    } elseif (preg_match('/(servicio|catalogo|tratamiento|hacen|hace)/', $query)) {
        echo "📋 En LUMÉA nos especializamos en resaltar tu mejor versión. Ofrecemos tratamientos faciales profundos, diseño de mirada (cejas y pestañas), manicure spa y masajes relajantes premium. Te sugiero ir a la pestaña 'Servicios' de nuestro menú para verlos al detalle.";
    } elseif (preg_match('/(precio|promocion|oferta|descuento|promos)/', $query)) {
        echo "¡Tenemos excelentes opciones para consentirte! Nuestros servicios individuales inician desde los S/ 80 y contamos con combos wellness combinados espectaculares. ¡Dale clic al botón de 'Ver Promociones' del banner central para descubrirlos! 🎁";
    } elseif (preg_match('/(horario|ubicacion|donde)/', $query)) {
        echo "📍 Estamos en Av. Universitaria 123, Los Olivos (Frente al Mercado Covida). Atendemos de Lunes a Sábado de 9:00 AM a 8:00 PM. ¡Te esperamos! ⏰";
    } else {
        echo "Entiendo perfectamente tu interés. Como quiero darte la información precisa, ¿te gustaría saber más acerca de nuestra ubicación y horarios, o prefieres revisar los costos y promociones de nuestros tratamientos? 💜";
    }
}
?>