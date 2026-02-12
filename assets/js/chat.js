let preguntas = [];
let indice = 0;
let cumpleRequisitos = true;
let respuestasUsuario = {};

document.getElementById('chat-toggle').addEventListener('click', () => {
  const chatbox = document.getElementById('chatbox');
  if (chatbox.style.display === "none" || chatbox.style.display === "") {
    chatbox.style.display = "flex";
    if (preguntas.length === 0) iniciarChat();
  } else {
    chatbox.style.display = "none";
  }
});

async function iniciarChat() {
  try {
    const response = await fetch('get_questions.php?visa_id=1');
    const data = await response.json();
    preguntas = data;
    mostrarPregunta();
  } catch (error) {
    console.error('Error al obtener preguntas:', error);
    document.getElementById('dialogo').innerHTML = '<p style="color:red;">Error al cargar preguntas.</p>';
  }
}

function seDebeMostrarPregunta(pregunta) {
  if (!pregunta.dependencia) return true;
  const { pregunta_id, valor_requerido } = pregunta.dependencia;
  const respuesta = respuestasUsuario[pregunta_id];
  return respuesta === valor_requerido;
}

function mostrarPregunta() {
  const contenedor = document.getElementById('dialogo');

  while (indice < preguntas.length) {
    const posible = preguntas[indice];
    if (seDebeMostrarPregunta(posible)) {
      break;
    } else {
      indice++;
    }
  }

  if (indice >= preguntas.length) {
    let mensaje = "";
    if (cumpleRequisitos) {
      mensaje = `
        <div class="mensaje-final">
          Hola, gracias por responder a nuestras preguntas. Por la información que nos ha facilitado, es posible que cumpla los requisitos para solicitar la nacionalidad por opción o un visado Schengen para España.<br><br>
          Para asegurarnos y ayudarle correctamente, le recomendamos reservar una cita con nuestro despacho. En la consulta revisaremos su caso en detalle y le explicaremos los pasos a seguir.<br><br>
          📞 📅 La cita tiene un coste de 23.000 FCFA.<br><br>
          👉 <a href="tel:+240222921177" style="color:#004085; text-decoration:underline;">Llámanos al +240 222 92 1177</a><br><br>
          👉 <a href="https://wa.me/240222921177" target="_blank" style="color:#25D366; text-decoration:underline;">Envíanos un WhatsApp</a>
        </div>
      `;
    } else {
      mensaje = `
        <div class="mensaje-final" style="background:#f8d7da; color:#721c24; border-color:#f5c6cb;">
          ❌ Según los datos que nos ha proporcionado, en este momento no cumple con los requisitos necesarios para solicitar la nacionalidad por opción o un visado Schengen para España.<br><br>
          Aun así, podrían existir otras opciones legales adaptadas a su situación.<br><br>
          📞 La consulta tiene un coste de 23.000 FCFA.<br><br>
          👉 <a href="tel:+240222921177" style="color:#004085; text-decoration:underline;">Llámanos al +240 222 92 1177</a><br><br>
          👉 <a href="https://wa.me/240222921177" target="_blank" style="color:#25D366; text-decoration:underline;">Envíanos un WhatsApp</a>
        </div>
      `;
    }
    contenedor.innerHTML += mensaje;
    return;
  }

  const actual = preguntas[indice];
  const preguntaHTML = document.createElement('div');
  preguntaHTML.className = "pregunta";
  preguntaHTML.innerHTML = `<p>${actual.pregunta}</p>`;

  actual.respuestas.forEach(resp => {
    const btn = document.createElement('button');
    btn.textContent = resp.texto;
    btn.className = "respuesta-btn";
    btn.onclick = () => verificarRequisito(resp.respuesta_id, btn, actual.id, resp.texto);
    preguntaHTML.appendChild(btn);
  });

  contenedor.appendChild(preguntaHTML);
  contenedor.scrollTop = contenedor.scrollHeight;
}

async function verificarRequisito(respuesta_id, boton, pregunta_id, valor) {
  const botones = document.querySelectorAll('.respuesta-btn');
  botones.forEach(b => b.disabled = true);

  const res = await fetch('verificar_respuesta.php?id=' + respuesta_id);
  const data = await res.json();

  respuestasUsuario[pregunta_id] = valor;

  if (!data.es_requisito) {
    cumpleRequisitos = false;
  }

  indice++;
  mostrarPregunta();
}
