<?php
/**
 * Zest — herramientas gratuitas de diagnóstico, agrupadas por categoría.
 * tipo 'url'  → se revisa una web en el servidor (diagnostico-api.php, modo = clave 'modo').
 * tipo 'quiz' → test de opciones que se resuelve en el navegador.
 * Cada quiz: preguntas [texto, [[opción, puntos 0-3], ...]] y áreas [nombre, consejo, [índices de preguntas]].
 */

return [
    'categorias' => [
        'web'     => ['Tu web',               'web',         'Revisá qué ve Google y qué ven tus clientes cuando entran a tu página.'],
        'redes'   => ['Redes sociales',       'redes',       'Medí si tus redes están trabajando para vender.'],
        'google'  => ['Google y anuncios',    'ads',         'Aparecer cuando te buscan y anunciar sin tirar plata.'],
        'negocio' => ['Marca, ventas y más',  'consultoria', 'Los cimientos del negocio: marca, seguimiento y tiempo.'],
        'recursos' => ['Auditoría y guías',   'planear',     'Ayuda concreta de nuestro equipo, sin costo.'],
    ],
    'herramientas' => [
        'diagnostico-web' => [
            'cat' => 'web', 'icono' => 'web', 'tipo' => 'url', 'modo' => 'web', 'tiempo' => '30 segundos',
            'titulo' => 'Diagnóstico de tu web', 'corto' => 'Revisamos 11 puntos: Google, celular, medición y contacto.',
            'h1' => 'Revisá tu web en *segundos*', 'lead' => 'Pegá la dirección y te decimos cómo la ve Google, cómo se comporta en el celular y qué le falta para traerte consultas.',
            'placeholder' => 'minegocio.com.uy', 'boton' => 'Revisar mi web',
            'pasos' => ['Conectando con tu web…', 'Midiendo la velocidad…', 'Revisando cómo la ve Google…', 'Buscando medición y contacto…'],
        ],
        'chequeo-seo' => [
            'cat' => 'web', 'icono' => 'planear', 'tipo' => 'url', 'modo' => 'seo', 'tiempo' => '30 segundos',
            'titulo' => 'Chequeo SEO', 'corto' => 'Pegá el link de cualquier página y mirá cómo está para Google.',
            'h1' => '¿Qué tan bien está tu página para *Google*?', 'lead' => 'Pegá el link de tu web (o de cualquier página puntual) y revisamos 12 puntos de posicionamiento: título, descripción, contenido, indexación y más.',
            'placeholder' => 'minegocio.com.uy/servicios', 'boton' => 'Revisar mi SEO',
            'pasos' => ['Conectando con tu web…', 'Leyendo títulos y contenido…', 'Revisando la indexación…', 'Armando el puntaje…'],
        ],
        'seguridad-web' => [
            'cat' => 'web', 'icono' => 'consultoria', 'tipo' => 'url', 'modo' => 'seguridad', 'tiempo' => '30 segundos',
            'titulo' => 'Chequeo de seguridad', 'corto' => 'Candado, protecciones del navegador y datos que tu web deja a la vista.',
            'h1' => '¿Qué tan *segura* es tu web?', 'lead' => 'Revisamos las protecciones básicas que tu sitio le pide al navegador. Una web insegura pierde confianza y posicionamiento.',
            'placeholder' => 'minegocio.com.uy', 'boton' => 'Revisar seguridad',
            'pasos' => ['Conectando con tu web…', 'Revisando el certificado…', 'Leyendo las protecciones…', 'Armando el puntaje…'],
        ],
        'vista-previa' => [
            'cat' => 'web', 'icono' => 'mail', 'tipo' => 'url', 'modo' => 'compartir', 'tiempo' => '20 segundos',
            'titulo' => 'Vista previa al compartir', 'corto' => 'Mirá cómo se ve tu link en WhatsApp y redes.',
            'h1' => 'Cómo se ve tu link cuando lo *compartís*', 'lead' => 'Pegá tu dirección y mirá la tarjeta que aparece en WhatsApp, Facebook y LinkedIn: título, descripción e imagen.',
            'placeholder' => 'minegocio.com.uy', 'boton' => 'Ver vista previa',
            'pasos' => ['Conectando con tu web…', 'Leyendo título e imagen…', 'Armando la vista previa…'],
        ],
        'test-redes' => [
            'cat' => 'redes', 'icono' => 'redes', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => 'Test de tus redes sociales', 'corto' => 'Constancia, contenido, perfil y comunidad en 8 preguntas.',
            'h1' => '¿Tus redes están *trabajando* para vos?', 'lead' => 'Ocho preguntas rápidas para saber si publicás con estrategia o por inercia.',
            'preguntas' => [
                ['¿Cada cuánto publicás en redes?', [['Varias veces por semana', 3], ['Cuando me acuerdo', 1], ['Casi nunca', 0]]],
                ['¿Tenés un calendario o plan de contenido?', [['Sí, lo armamos cada mes', 3], ['Más o menos, tengo ideas sueltas', 1], ['No', 0]]],
                ['¿Mezclás formatos (reels, historias, carruseles)?', [['Sí, usamos varios', 3], ['Casi siempre el mismo', 1], ['Solo fotos sueltas', 0]]],
                ['¿Tu perfil explica qué hacés y cómo contactarte?', [['Sí, con link y botón de contacto', 3], ['Más o menos', 1], ['No', 0]]],
                ['¿Respondés mensajes y comentarios el mismo día?', [['Sí, siempre', 3], ['A veces', 1], ['No, tardo días', 0]]],
                ['¿Medís qué publicaciones funcionan mejor?', [['Sí, y repito lo que anda', 3], ['Las miro de vez en cuando', 1], ['No', 0]]],
                ['¿Tu perfil se ve coherente (colores, estilo, foto)?', [['Sí, se reconoce enseguida', 3], ['Parcialmente', 1], ['Cada publicación es distinta', 0]]],
                ['¿Tenés un objetivo claro para tus redes?', [['Sí (ventas, consultas, comunidad)', 3], ['Algo en mente', 1], ['Publico y listo', 0]]],
            ],
            'areas' => [['Constancia', 'Publicar con un calendario fijo: la constancia pesa más que la inspiración.', [0, 1]], ['Contenido', 'Variar formatos y mantener una imagen coherente en cada pieza.', [2, 6]], ['Perfil y conversión', 'Que tu perfil explique qué hacés y lleve a contactarte.', [3, 7]], ['Comunidad y medición', 'Responder rápido y medir qué contenido trae resultados.', [4, 5]]],
        ],
        'google-maps' => [
            'cat' => 'google', 'icono' => 'ads', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => 'Chequeo de Google Maps', 'corto' => 'Tu ficha de Google: datos, fotos, reseñas y contacto.',
            'h1' => '¿Te encuentran en *Google Maps*?', 'lead' => 'Tu ficha de Google es la vitrina más importante de un negocio local. Veamos cómo está la tuya.',
            'preguntas' => [
                ['¿Reclamaste y verificaste tu ficha de Google?', [['Sí, está verificada', 3], ['Existe pero no es mía', 1], ['No / no sé', 0]]],
                ['¿Tenés fotos recientes del local, productos o equipo?', [['Sí, más de 10 actuales', 3], ['Algunas, ya viejas', 1], ['No', 0]]],
                ['¿Horarios, teléfono y dirección están al día?', [['Sí, todo correcto', 3], ['Casi todo', 1], ['No estoy seguro', 0]]],
                ['¿Cuántas reseñas tenés?', [['Más de 30', 3], ['Entre 5 y 30', 1], ['Menos de 5', 0]]],
                ['¿Respondés las reseñas?', [['Todas', 3], ['Algunas', 1], ['Ninguna', 0]]],
                ['¿Publicás novedades u ofertas en tu ficha?', [['Seguido', 3], ['Alguna vez', 1], ['Nunca', 0]]],
                ['¿Elegiste bien la categoría y cargaste servicios o productos?', [['Sí, completo', 3], ['Parcialmente', 1], ['No', 0]]],
                ['¿Tu ficha tiene link a tu web o WhatsApp?', [['Sí, a los dos', 3], ['A uno', 1], ['A ninguno', 0]]],
            ],
            'areas' => [['Ficha completa', 'Completar categoría, servicios y datos de contacto para que Google te entienda.', [0, 2, 6]], ['Fotos y novedades', 'Subir fotos actuales y publicar novedades mejora tu aparición en Maps.', [1, 5]], ['Reseñas', 'Pedir y responder reseñas: son el principal factor de confianza local.', [3, 4]], ['Contacto', 'Agregar link a tu web y WhatsApp para convertir visitas en consultas.', [7]]],
        ],
        'calculadora-anuncios' => [
            'cat' => 'google', 'icono' => 'medir', 'tipo' => 'calc', 'tiempo' => '1 minuto',
            'titulo' => 'Calculadora de anuncios', 'corto' => 'Con tu presupuesto y tu objetivo, estimá qué resultados podés esperar.',
            'h1' => 'Calculá qué podés lograr con tu *inversión*', 'lead' => 'Decinos cuánto querés invertir por mes y qué querés conseguir. Te mostramos una estimación realista de resultados, o cuánto necesitarías invertir para llegar a tu meta.',
            // Costos de referencia en pesos uruguayos por resultado (mín–máx) y retorno sobre inversión (ventas online). Son promedios orientativos.
            'calc' => [
                'costo' => [
                    'consultas' => ['meta' => [70, 180], 'google' => [150, 380], 'ambos' => [100, 260]],
                    'visitas'   => ['meta' => [90, 220], 'google' => [120, 300], 'ambos' => [100, 250]],
                ],
                'roas' => ['meta' => [2, 4], 'google' => [3, 6], 'ambos' => [2.5, 5]],
            ],
        ],
        'listo-para-anunciar' => [
            'cat' => 'google', 'icono' => 'ads', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => '¿Listo para anunciar?', 'corto' => 'Antes de invertir en Google o Meta, mirá si tenés las bases.',
            'h1' => '¿Estás listo para *anunciar* en Google y Meta?', 'lead' => 'Muchos anuncios fallan por lo que pasa antes y después del clic. Medí tus bases en 1 minuto.',
            'preguntas' => [
                ['¿Cuánto podés invertir por mes en anuncios?', [['Más de $ 20.000', 3], ['Entre $ 8.000 y $ 20.000', 2], ['Menos de $ 8.000', 1], ['Todavía no lo definí', 0]], 'Inversión mensual'],
                ['¿Tenés una web o landing donde mandar el tráfico?', [['Sí, pensada para convertir', 3], ['Sí, pero es genérica', 1], ['No', 0]]],
                ['¿Tenés medición instalada (Analytics, Pixel)?', [['Sí, con conversiones', 3], ['Solo visitas', 1], ['No', 0]]],
                ['¿Sabés cuánto podés pagar por cada consulta o venta?', [['Sí, lo calculamos', 3], ['Más o menos', 1], ['No', 0]]],
                ['¿Tenés fotos, videos y textos listos para los anuncios?', [['Sí, material propio', 3], ['Algo, habría que armar', 1], ['No', 0]]],
                ['¿Alguien responde las consultas en menos de 1 hora?', [['Sí, siempre', 3], ['Depende del día', 1], ['No', 0]]],
                ['¿Tenés una lista de clientes o seguidores para remarketing?', [['Sí, la usamos', 3], ['La tengo, sin usar', 1], ['No', 0]]],
                ['¿Tenés un objetivo claro para tus anuncios (consultas, ventas, visitas)?', [['Sí, con una meta numérica', 3], ['Una idea general', 1], ['No', 0]]],
            ],
            'areas' => [['Objetivo y presupuesto', 'Definir cuánto invertir, qué meta buscás y cuánto vale un cliente antes de lanzar.', [0, 3, 7]], ['Destino y medición', 'Mandar el tráfico a una página que convierta y medir cada consulta.', [1, 2]], ['Creatividad', 'Tener piezas propias y atractivas para probar mensajes.', [4]], ['Respuesta y seguimiento', 'Responder rápido y reactivar contactos con remarketing.', [5, 6]]],
        ],
        'test-marca' => [
            'cat' => 'negocio', 'icono' => 'branding', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => 'Test de identidad de marca', 'corto' => '¿Tu marca se reconoce y se entiende a primera vista?',
            'h1' => '¿Tu marca se *reconoce* y se entiende?', 'lead' => 'Siete preguntas para saber si tu imagen y tu mensaje trabajan juntos.',
            'preguntas' => [
                ['¿Tenés logo y colores definidos?', [['Sí, profesionales', 3], ['Algo improvisado', 1], ['No', 0]]],
                ['¿Usás siempre los mismos colores y tipografías?', [['Sí, en todo', 3], ['Casi siempre', 1], ['Cada pieza distinta', 0]]],
                ['¿Tenés definido tu tono de voz (cómo hablás)?', [['Sí, está claro', 3], ['Intuitivo', 1], ['No', 0]]],
                ['¿Podés explicar en una frase qué te hace diferente?', [['Sí, enseguida', 3], ['Me cuesta', 1], ['No', 0]]],
                ['¿Tus clientes entienden qué ofrecés en pocos segundos?', [['Sí, es evidente', 3], ['Depende', 1], ['Suelen preguntar', 0]]],
                ['¿Web, redes y papelería se ven como la misma marca?', [['Sí, coherentes', 3], ['Parcialmente', 1], ['No', 0]]],
                ['¿Tenés un manual o guía de marca?', [['Sí', 3], ['Algo básico', 1], ['No', 0]]],
            ],
            'areas' => [['Identidad visual', 'Unificar logo, colores y tipografías en todos tus canales.', [0, 1, 5, 6]], ['Mensaje', 'Definir tu propuesta de valor y tu tono para que te elijan.', [2, 3, 4]]],
        ],
        'test-ventas' => [
            'cat' => 'negocio', 'icono' => 'ventas', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => 'Test de seguimiento de ventas', 'corto' => '¿Se te escapan consultas por falta de seguimiento?',
            'h1' => '¿Cuántas ventas se te *escapan*?', 'lead' => 'Conseguir una consulta cuesta; perderla por falta de seguimiento es el error más caro. Veamos cómo andás.',
            'preguntas' => [
                ['¿Registrás cada consulta en un solo lugar?', [['Sí, en un CRM o planilla', 3], ['En el chat, sueltas', 1], ['No', 0]]],
                ['¿Cuánto tardás en responder una consulta nueva?', [['Menos de 1 hora', 3], ['Ese mismo día', 1], ['Más de un día', 0]]],
                ['¿Hacés seguimiento a quien no compró?', [['Sí, con un orden', 3], ['Si me acuerdo', 1], ['No', 0]]],
                ['¿Sabés cuántas consultas terminan en venta?', [['Sí, lo medimos', 3], ['Aproximadamente', 1], ['No', 0]]],
                ['¿Tenés mensajes o propuestas modelo listas?', [['Sí, varios', 3], ['Alguno', 1], ['Escribo todo de cero', 0]]],
                ['¿Volvés a contactar a clientes anteriores?', [['Sí, con campañas', 3], ['Eventualmente', 1], ['No', 0]]],
                ['¿Sabés qué canal te trae más ventas?', [['Sí, con datos', 3], ['Tengo una idea', 1], ['No', 0]]],
            ],
            'areas' => [['Registro y medición', 'Centralizar consultas y medir qué canal convierte.', [0, 3, 6]], ['Seguimiento', 'Responder rápido y hacer seguimiento ordenado a cada contacto.', [1, 2]], ['Recompra', 'Reactivar clientes anteriores con mensajes y propuestas listas.', [4, 5]]],
        ],
        'test-automatizacion' => [
            'cat' => 'negocio', 'icono' => 'ia', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => '¿Qué podés automatizar?', 'corto' => 'Detectá las tareas repetitivas que te roban horas.',
            'h1' => '¿Cuánto tiempo perdés en *tareas repetitivas*?', 'lead' => 'Seis preguntas para detectar dónde automatizar o usar IA te devuelve horas cada semana.',
            'preguntas' => [
                ['Las preguntas frecuentes de clientes, ¿las respondés a mano?', [['Ya están automatizadas', 3], ['Con respuestas guardadas', 1], ['Siempre a mano', 0]]],
                ['¿Mandás recordatorios de turnos, pagos o entregas?', [['Automáticos', 3], ['A mano', 1], ['No mando', 0]]],
                ['¿Armás reportes o planillas a mano cada semana?', [['No, salen solos', 3], ['Algunos', 1], ['Sí, todos', 0]]],
                ['¿Pasás datos de un sistema a otro copiando y pegando?', [['Casi nunca', 3], ['A veces', 1], ['Todo el tiempo', 0]]],
                ['¿Los clientes nuevos reciben un mensaje de bienvenida o seguimiento?', [['Automático', 3], ['Cuando puedo', 1], ['No', 0]]],
                ['¿Usás IA para redactar, resumir o analizar?', [['Sí, a diario', 3], ['Probé alguna vez', 1], ['No', 0]]],
            ],
            'areas' => [['Atención al cliente', 'Respuestas y bienvenidas automáticas para no perder consultas.', [0, 4]], ['Gestión interna', 'Eliminar reportes y copiados manuales conectando tus herramientas.', [1, 2, 3]], ['Inteligencia artificial', 'Sumar IA para redactar y analizar más rápido.', [5]]],
        ],
        'auditoria-gratis' => [
            'cat' => 'recursos', 'icono' => 'consultoria', 'tipo' => 'auditoria', 'tiempo' => '2 minutos',
            'titulo' => 'Auditoría gratis del mes', 'corto' => 'Auditamos gratis la web, las redes y la ficha de Google de 3 negocios por mes.',
            'h1' => 'Auditamos *gratis* tu presencia online', 'lead' => 'Cada mes elegimos 3 negocios y revisamos a fondo su web, sus redes y su ficha de Google. Te entregamos un informe con qué mejorar y en qué orden.',
            'extra' => [
                ['web', 'text', 'Link de tu web (si tenés)', []],
                ['redes', 'text', 'Tu Instagram o Facebook', []],
                ['rubro', 'select', 'Rubro', ['Gastronomía', 'Comercio o tienda', 'Salud y bienestar', 'Belleza y estética', 'Inmobiliaria', 'Servicios profesionales', 'Educación o cursos', 'Turismo u hotelería', 'Otro']],
                ['mejorar', 'select', '¿Qué querés mejorar primero?', ['Mi web', 'Mis redes sociales', 'Aparecer en Google y Maps', 'Hacer anuncios', 'No sé, quiero un panorama general']],
            ],
        ],
        'guia-lanzamiento' => [
            'cat' => 'recursos', 'icono' => 'planear', 'tipo' => 'guia', 'tiempo' => '16 páginas',
            'titulo' => 'Guía: lanzá tu negocio online en 30 días', 'corto' => 'Un plan paso a paso, con casos de ejemplo y checklists, para tener web, redes, Google y consultas.',
            'h1' => 'Lanzá tu negocio *online* en 30 días', 'lead' => 'Una guía práctica de 16 páginas con checklists, casos de ejemplo y un plan semana por semana: desde definir a tu cliente hasta tu primer anuncio y el seguimiento de ventas. Descargala gratis.',
            'extra' => [
                ['rubro', 'select', 'Rubro', ['Gastronomía', 'Comercio o tienda', 'Salud y bienestar', 'Belleza y estética', 'Inmobiliaria', 'Servicios profesionales', 'Educación o cursos', 'Turismo u hotelería', 'Otro']],
                ['etapa', 'select', '¿En qué etapa estás?', ['Estoy por empezar', 'Ya tengo negocio y poca presencia online', 'Tengo presencia pero no me trae clientes']],
            ],
        ],
        'test-negocio-online' => [
            'cat' => 'negocio', 'icono' => 'planear', 'tipo' => 'quiz', 'tiempo' => '1 minuto',
            'titulo' => '¿Qué tan listo está tu negocio online?', 'corto' => 'Un panorama general: web, Google, redes, anuncios y ventas.',
            'h1' => '¿Qué tan listo está tu negocio para *vender online*?', 'lead' => 'Ocho preguntas para tener un panorama completo y saber por dónde empezar.',
            'preguntas' => [
                ['¿Tu negocio tiene página web propia?', [['Sí, y la usamos para vender o recibir consultas', 3], ['Sí, pero está desactualizada', 1], ['No', 0]]],
                ['¿Aparecés cuando buscan tu rubro en Google o Maps?', [['Sí, en los primeros resultados', 3], ['A veces', 1], ['No, o no lo sé', 0]]],
                ['¿Cada cuánto publicás en redes sociales?', [['Varias veces por semana', 3], ['Cuando me acuerdo', 1], ['Casi nunca', 0]]],
                ['¿Hacés anuncios pagos (Google o Meta)?', [['Sí, y medimos resultados', 3], ['Probé sin mucha idea', 1], ['No', 0]]],
                ['¿Sabés cuántas consultas o ventas te trae cada canal?', [['Sí, lo medimos', 3], ['Más o menos', 1], ['No', 0]]],
                ['¿Tu marca se ve igual y profesional en todos lados?', [['Sí, tenemos identidad definida', 3], ['Parcialmente', 1], ['No, cada pieza es distinta', 0]]],
                ['Cuando alguien consulta, ¿le hacés seguimiento?', [['Sí, con un orden o CRM', 3], ['Solo si me acuerdo', 1], ['No', 0]]],
                ['¿Automatizás tareas repetitivas?', [['Sí, varias', 3], ['Alguna', 1], ['Ninguna', 0]]],
            ],
            'areas' => [['Web y Google', 'Ordenar tu presencia en Google y tener una web que convierta.', [0, 1]], ['Redes y marca', 'Constancia de contenido y una imagen consistente.', [2, 5]], ['Anuncios y medición', 'Anuncios medidos para saber qué canal trae clientes.', [3, 4]], ['Ventas y automatización', 'Seguimiento de consultas y tareas automáticas.', [6, 7]]],
        ],
    ],
];
