<?php
declare(strict_types=1);

/**
 * Landings de servicios (una por servicio, menos Zest Wallet que tiene su propio sitio).
 * Las usa servicios/landing.php (la página) y consulta.php (el formulario).
 *
 * Marcas en los textos: *palabra* = resaltada en naranja.
 * 'extra' = preguntas del formulario propias de cada servicio (tipo 'select' o 'text').
 */
return [

    'google-y-meta-ads' => [
        'id'     => 'ads',
        'kicker' => 'Google y Meta Ads',
        'title'  => 'Publicidad en Google y Meta Ads en Uruguay',
        'desc'   => 'Campañas en Google, Instagram y Facebook que traen consultas y ventas. Medición real y ajustes semanales. Pedí tu propuesta.',
        'h1'     => 'Anuncios que traen *consultas*, no solo clics',
        'lead'   => 'Armamos, medimos y ajustamos tus campañas en Google, Instagram y Facebook para que cada peso invertido se convierta en conversaciones con clientes.',
        'ticker' => ['Google Ads', 'Meta Ads', 'Remarketing', 'Conversiones', 'Reporte mensual'],
        'incluye' => [
            ['Campañas en Google', 'Aparecés cuando alguien busca lo que vendés, con anuncios de búsqueda y de mapas.'],
            ['Instagram y Facebook', 'Mostramos tu oferta a personas de tu zona y con intereses afines.'],
            ['Medición real', 'Instalamos píxel y conversiones: sabés cuántas consultas trae cada anuncio.'],
            ['Ajustes semanales', 'Pausamos lo que no rinde y reforzamos lo que sí.'],
        ],
        'pasos' => [
            ['Diagnóstico y objetivo', 'Definimos qué vale un cliente para vos, cuánto podés pagar por consulta y qué canal conviene.', 'Plan de campañas y presupuesto', 'Semana 1'],
            ['Armado y medición', 'Creamos anuncios, públicos y la medición de conversiones.', 'Campañas listas y medición activa', 'Semanas 1 y 2'],
            ['Lanzamiento y aprendizaje', 'Salimos con presupuesto de prueba y comparamos mensajes y públicos.', 'Primeros resultados', 'Semanas 2 a 6'],
            ['Optimización y escala', 'Reforzamos lo que funciona y sumamos remarketing.', 'Reporte mensual y próximos pasos', 'Desde el mes 2'],
        ],
        'recibis' => ['Cuentas de anuncios a tu nombre', 'Campañas y creatividades listas', 'Medición de consultas instalada', 'Reporte mensual en lenguaje simple'],
        'para'    => ['Negocios con una oferta clara que quieren más consultas', 'Quienes probaron "promocionar" sin ver resultados', 'Locales y servicios que atienden por WhatsApp'],
        'faq'     => [
            ['¿Cuánto tengo que invertir en anuncios?', 'La inversión en anuncios se paga aparte, directo a Google o Meta. Armamos el presupuesto con vos según lo que vale un cliente para tu negocio.'],
            ['¿En cuánto tiempo veo resultados?', 'Las primeras consultas pueden llegar en días; la campaña se afina durante las primeras semanas con los datos que va juntando.'],
            ['¿Me prometen una cantidad de clientes?', 'No prometemos números. Te mostramos qué se mide, cómo evoluciona cada mes y qué decisiones tomamos con eso.'],
        ],
        'extra'   => [
            ['presupuesto', 'select', 'Presupuesto mensual en anuncios (aproximado)', ['Menos de $10.000', 'De $10.000 a $30.000', 'Más de $30.000', 'Todavía no lo sé']],
            ['antes', 'select', '¿Ya anunciaste antes?', ['Sí', 'No']],
        ],
    ],

    'redes-sociales' => [
        'id'     => 'redes',
        'kicker' => 'Redes sociales',
        'title'  => 'Gestión de redes sociales para negocios en Uruguay',
        'desc'   => 'Plan de contenidos, diseño, video y comunidad en Instagram, TikTok, Facebook y LinkedIn, con un calendario que se cumple.',
        'h1'     => 'Redes que *se mueven* todos los meses',
        'lead'   => 'Plan de contenidos, diseño, video y respuesta a tu comunidad en Instagram, TikTok, Facebook y LinkedIn, con un calendario que se cumple.',
        'ticker' => ['Instagram', 'TikTok', 'Facebook', 'LinkedIn', 'Calendario mensual'],
        'incluye' => [
            ['Calendario mensual', 'Qué se publica, cuándo y por qué: todo planificado antes de que arranque el mes.'],
            ['Diseño, fotos y video', 'Piezas con la identidad de tu marca, listas para publicar.'],
            ['Comunidad', 'Respondemos comentarios y mensajes para que nadie quede sin respuesta.'],
            ['Reporte simple', 'Qué funcionó, qué no y qué hacemos el mes que viene.'],
        ],
        'pasos' => [
            ['Marca y objetivos', 'Definimos la voz, el estilo y lo que querés lograr con tus redes.', 'Guía de contenido', 'Semana 1'],
            ['Calendario del mes', 'Ideas y fechas de cada publicación, para que lo apruebes antes.', 'Calendario aprobado', 'Cada mes'],
            ['Producción y publicación', 'Diseñamos, grabamos, escribimos y publicamos en tus cuentas.', 'Piezas publicadas', 'Todo el mes'],
            ['Comunidad y mejora', 'Respondemos mensajes y ajustamos según lo que más funciona.', 'Reporte mensual', 'Cierre de mes'],
        ],
        'recibis' => ['Calendario de contenidos aprobado por vos', 'Publicaciones e historias diseñadas', 'Atención de comentarios y mensajes', 'Reporte mensual con recomendaciones'],
        'para'    => ['Negocios que publican "cuando pueden" y quieren constancia', 'Quienes no tienen tiempo ni equipo de contenido', 'Marcas que buscan una imagen más cuidada'],
        'faq'     => [
            ['¿Cuántas publicaciones por mes incluye?', 'Depende de tu objetivo y de tu rubro; lo acordamos en la propuesta. También tenemos un pack mensual de redes y web con cantidades fijas.'],
            ['¿Tengo que pasarles fotos?', 'Ayuda mucho que compartas material real de tu negocio. Si no tenés, te guiamos para producirlo.'],
            ['¿Las cuentas siguen siendo mías?', 'Sí. Trabajamos sobre tus cuentas y vos conservás siempre el acceso y la propiedad.'],
        ],
        'extra'   => [
            ['redes_actuales', 'text', 'Redes que usás hoy (por ejemplo, @tunegocio)', []],
            ['frecuencia', 'select', '¿Cuántas publicaciones por mes imaginás?', ['4 a 6', '8 a 12', 'Más de 12', 'No lo sé todavía']],
        ],
    ],

    'branding' => [
        'id'     => 'branding',
        'kicker' => 'Branding',
        'title'  => 'Branding y diseño de marca en Uruguay',
        'desc'   => 'Logo, colores, tipografías y manual de marca. Una identidad completa pensada para tu cliente. Pedí tu propuesta.',
        'h1'     => 'Una marca que *se reconoce* y se recuerda',
        'lead'   => 'Logo, colores, tipografías y manual de uso: una identidad completa pensada para tu cliente, no solo un dibujo lindo.',
        'ticker' => ['Logo', 'Colores', 'Tipografías', 'Manual de marca', 'Papelería'],
        'incluye' => [
            ['Estrategia de marca', 'Público, propuesta de valor y personalidad: la base de todo lo demás.'],
            ['Logo y variantes', 'Versión principal, horizontal, vertical, a un color e ícono para redes.'],
            ['Colores y tipografías', 'Un sistema que se ve igual en la web, las redes y lo impreso.'],
            ['Manual de marca', 'Reglas simples para que cualquiera la use bien.'],
        ],
        'pasos' => [
            ['Descubrimiento', 'Una conversación y un cuestionario para entender tu negocio, tu cliente y tu competencia.', 'Resumen del proyecto', 'Semana 1'],
            ['Estrategia', 'Definimos el posicionamiento y la personalidad de la marca.', 'Documento de estrategia', 'Semana 1 y 2'],
            ['Diseño de la identidad', 'Proponemos caminos visuales, elegís uno y lo afinamos juntos.', 'Identidad aprobada', 'Semanas 2 a 4'],
            ['Entrega y manual', 'Recibís todos los archivos y las reglas de uso.', 'Archivos y manual de marca', 'Cierre'],
        ],
        'recibis' => ['Logo en todos los formatos', 'Paleta de colores y tipografías', 'Manual de marca', 'Aplicaciones: redes, papelería y firma de email'],
        'para'    => ['Negocios nuevos que quieren arrancar con una base clara', 'Marcas que se ven desprolijas o desactualizadas', 'Quienes van a abrir una web, un local o una campaña'],
        'faq'     => [
            ['¿Cuánto tarda una identidad completa?', 'Un proyecto completo suele llevar algunas semanas, con instancias de revisión. Te damos el plazo exacto en la propuesta.'],
            ['¿Puedo renovar solo el logo?', 'Se puede, pero conviene evaluar el sistema completo para que todo combine. Lo revisamos juntos.'],
            ['¿Quién queda con los derechos?', 'Vos. Los archivos finales y su uso son de tu negocio.'],
        ],
        'extra'   => [
            ['logo_hoy', 'select', '¿Tenés logo hoy?', ['No tengo', 'Sí, y quiero renovarlo', 'Sí, y quiero completarlo']],
            ['necesita', 'select', '¿Qué necesitás?', ['Identidad completa', 'Solo el logo', 'Renovar mi marca']],
        ],
    ],

    'diseno-web' => [
        'id'     => 'web',
        'kicker' => 'Web y apps',
        'title'  => 'Diseño web y apps para negocios en Uruguay',
        'desc'   => 'Sitios rápidos, pensados para el celular y para Google, con un botón claro para que te escriban. Tiendas online y apps a medida.',
        'h1'     => 'Una web que *convierte visitas* en consultas',
        'lead'   => 'Sitios y apps rápidos, pensados para el celular y para Google, con un botón claro para que te escriban.',
        'ticker' => ['Diseño a medida', 'Celular primero', 'Velocidad', 'Posicionamiento', 'Tienda online'],
        'incluye' => [
            ['Diseño a medida', 'Estructura y mensaje pensados para que el visitante sepa qué hacer.'],
            ['Celular primero', 'Se ve y se usa bien en cualquier pantalla.'],
            ['Rápida y lista para Google', 'Velocidad, títulos y estructura para que te encuentren.'],
            ['Medición instalada', 'Sabés cuántas consultas genera tu web.'],
        ],
        'pasos' => [
            ['Objetivo y estructura', 'Definimos para qué es la web, qué secciones necesita y el mensaje principal.', 'Mapa del sitio', 'Semana 1'],
            ['Diseño', 'Diseñamos el aspecto con tu marca y lo ajustamos con vos.', 'Diseño aprobado', 'Semanas 1 y 2'],
            ['Desarrollo y pruebas', 'La construimos y probamos velocidad, celular y formularios.', 'Web lista para publicar', 'Semanas 2 a 4'],
            ['Lanzamiento y medición', 'Publicamos, conectamos tus herramientas y medimos resultados.', 'Web online y medición activa', 'Cierre'],
        ],
        'recibis' => ['Web propia, adaptada al celular', 'Formulario y botón de WhatsApp', 'Medición de consultas instalada', 'Capacitación para actualizar lo básico'],
        'para'    => ['Negocios sin web o con una desactualizada', 'Quienes necesitan una página para sus campañas', 'Comercios que quieren vender online'],
        'faq'     => [
            ['¿Incluye dominio y hosting?', 'Los vemos en la propuesta según lo que necesites. En el pack mensual de redes y web van incluidos.'],
            ['¿Cuánto tarda en estar lista?', 'Una web simple puede estar en pocas semanas; una tienda o app lleva más. Te damos el plazo en la propuesta.'],
            ['¿La puedo actualizar yo?', 'Depende de cómo esté construida; lo definimos al principio según cuánto la vayas a cambiar.'],
        ],
        'extra'   => [
            ['tiene_web', 'select', '¿Ya tenés web?', ['Sí', 'No']],
            ['tipo', 'select', '¿Qué necesitás?', ['Landing de una página', 'Sitio institucional', 'Tienda online', 'App a medida', 'No lo sé todavía']],
        ],
    ],

    'ventas-y-crm' => [
        'id'     => 'ventas',
        'kicker' => 'Ventas y CRM',
        'title'  => 'Estrategia de ventas y CRM para pymes en Uruguay',
        'desc'   => 'Embudo de ventas, CRM, respuestas por WhatsApp y guiones para tu equipo: que ninguna consulta quede sin respuesta.',
        'h1'     => 'Ninguna consulta *queda sin respuesta*',
        'lead'   => 'Ordenamos tu proceso de venta: embudo, CRM, respuestas por WhatsApp y guiones para tu equipo.',
        'ticker' => ['Embudo de ventas', 'CRM', 'WhatsApp', 'Seguimiento', 'Guiones'],
        'incluye' => [
            ['Embudo de ventas', 'Las etapas por las que pasa una consulta hasta que compra, bien definidas.'],
            ['CRM a tu medida', 'Un lugar donde ver cada contacto, su historial y qué sigue.'],
            ['Respuestas por WhatsApp', 'Mensajes y guiones listos para responder rápido y mejor.'],
            ['Capacitación', 'Tu equipo aprende a usarlo y a mantenerlo.'],
        ],
        'pasos' => [
            ['Mapa de tu venta', 'Revisamos cómo llegan y se atienden hoy las consultas, y dónde se pierden.', 'Diagnóstico del proceso', 'Semana 1'],
            ['Diseño del embudo', 'Definimos etapas, responsables y tiempos de respuesta.', 'Embudo y guiones', 'Semanas 1 y 2'],
            ['Implementación', 'Configuramos el CRM y lo conectamos con tu web, formularios y WhatsApp.', 'CRM funcionando', 'Semanas 2 a 4'],
            ['Capacitación y seguimiento', 'Entrenamos al equipo y revisamos los números con vos.', 'Equipo capacitado y reporte', 'Desde el mes 2'],
        ],
        'recibis' => ['CRM configurado con tus etapas', 'Consultas entrando solas desde tu web', 'Guiones y respuestas rápidas', 'Capacitación para el equipo'],
        'para'    => ['Negocios que reciben consultas por varios lados', 'Equipos de venta que quieren ordenarse', 'Quienes quieren medir hasta la venta'],
        'faq'     => [
            ['¿Necesito un CRM si tengo pocas consultas?', 'Si ya perdés consultas o dependés de la memoria de una persona, sí. Empezamos simple y crecemos con el negocio.'],
            ['¿Se conecta con WhatsApp?', 'Sí, de distintas maneras según tu volumen y la herramienta. Lo definimos en el diagnóstico.'],
            ['¿Qué pasa con los datos de mis clientes?', 'Se guardan en tu cuenta y con permisos por persona. Cuidamos la privacidad según la Ley 18.331.'],
        ],
        'extra'   => [
            ['consultas_semana', 'select', '¿Cuántas consultas recibís por semana?', ['Menos de 10', 'De 10 a 50', 'Más de 50']],
            ['usa_hoy', 'select', '¿Qué usás hoy para seguirlas?', ['Chats y memoria', 'Planilla o libreta', 'Un CRM', 'Nada']],
        ],
    ],

    'consultoria-de-marketing' => [
        'id'     => 'consultoria',
        'kicker' => 'Consultoría',
        'title'  => 'Consultoría de marketing digital en Uruguay',
        'desc'   => 'Diagnóstico y hoja de ruta con prioridades, plazos y seguimiento mensual. Un plan claro antes de gastar en marketing.',
        'h1'     => 'Un plan claro *antes de gastar* en marketing',
        'lead'   => 'Diagnóstico y hoja de ruta con prioridades, plazos y seguimiento mensual, para saber qué hacer primero.',
        'ticker' => ['Diagnóstico', 'Prioridades', 'Hoja de ruta', 'Seguimiento mensual'],
        'incluye' => [
            ['Reunión de diagnóstico', 'Una conversación sin compromiso para entender tu negocio.'],
            ['Análisis de tu situación', 'Revisamos web, ficha de Google, redes, anuncios y ventas.'],
            ['Hoja de ruta', 'Qué hacer, en qué orden y con qué plazos.'],
            ['Seguimiento mensual', 'Revisamos los números y ajustamos el plan con vos.'],
        ],
        'pasos' => [
            ['Reunión de diagnóstico', 'Conocemos tu negocio, tus clientes y lo que ya probaste.', 'Resumen de situación', 'Semana 1'],
            ['Análisis', 'Revisamos tus canales y tus números para ver qué funciona y qué no.', 'Informe de diagnóstico', 'Semana 1 y 2'],
            ['Hoja de ruta', 'Armamos prioridades, plazos y responsables para los próximos meses.', 'Plan de 90 días', 'Semana 2'],
            ['Seguimiento', 'Cada mes revisamos resultados y ajustamos las prioridades.', 'Reunión y reporte mensual', 'Mensual'],
        ],
        'recibis' => ['Informe de diagnóstico claro', 'Plan con prioridades y plazos', 'Recomendaciones concretas, sin relleno', 'Reunión mensual de seguimiento'],
        'para'    => ['Quienes no saben por dónde empezar', 'Negocios que invirtieron sin ver resultados', 'Equipos que quieren ordenar su marketing'],
        'faq'     => [
            ['¿Tengo que contratar la ejecución con Zest?', 'No. El plan es tuyo y lo podés ejecutar solo o con quien prefieras. Si querés, también lo hacemos nosotros.'],
            ['¿Cuánto dura la consultoría?', 'El diagnóstico y el plan llevan pocas semanas; el seguimiento mensual es opcional.'],
            ['¿La reunión inicial tiene costo?', 'No: la reunión de diagnóstico es sin compromiso.'],
        ],
        'extra'   => [
            ['desafio', 'select', '¿Cuál es tu principal desafío hoy?', ['Conseguir más clientes', 'Ordenar lo que ya hago', 'Medir resultados', 'No sé por dónde empezar']],
        ],
    ],

    'automatizaciones-con-ia' => [
        'id'     => 'ia',
        'kicker' => 'Automatizaciones con IA',
        'title'  => 'Automatizaciones y chatbots con IA para WhatsApp en Uruguay',
        'desc'   => 'Asistentes con IA para WhatsApp e Instagram, seguimientos automáticos y flujos conectados con tu CRM.',
        'h1'     => 'Atendé *a cualquier hora*, sin perder el trato humano',
        'lead'   => 'Asistentes con IA para WhatsApp e Instagram, seguimientos automáticos y flujos conectados con tu CRM, para que tu equipo se dedique a vender.',
        'ticker' => ['Chatbot de WhatsApp', 'Instagram', 'Seguimientos', 'Conexión con tu CRM'],
        'incluye' => [
            ['Chatbot con IA', 'Responde preguntas frecuentes con tu información, a cualquier hora.'],
            ['Pase a una persona', 'Cuando hace falta criterio humano, la conversación pasa a tu equipo.'],
            ['Seguimientos automáticos', 'Recordatorios y mensajes a quienes no cerraron.'],
            ['Conectado a tu CRM', 'Cada consulta queda registrada y ordenada.'],
        ],
        'pasos' => [
            ['Qué automatizar', 'Revisamos tus conversaciones y elegimos lo repetitivo que más tiempo te lleva.', 'Lista de automatizaciones', 'Semana 1'],
            ['Diseño de la conversación', 'Definimos el tono, la información y los límites del asistente.', 'Guion y reglas', 'Semana 1 y 2'],
            ['Construcción y conexión', 'Lo armamos y lo conectamos con WhatsApp, Instagram y tu CRM.', 'Asistente funcionando', 'Semanas 2 a 4'],
            ['Prueba, lanzamiento y mejora', 'Probamos, lanzamos y revisamos conversaciones reales para mejorarlo.', 'Reporte y ajustes', 'Desde el mes 2'],
        ],
        'recibis' => ['Asistente configurado con tu información', 'Pase a una persona cuando haga falta', 'Seguimientos automáticos activos', 'Revisión de conversaciones los primeros meses'],
        'para'    => ['Negocios con muchas consultas repetitivas', 'Quienes pierden consultas fuera de horario', 'Equipos chicos que quieren ganar tiempo'],
        'faq'     => [
            ['¿Va a inventar respuestas?', 'Lo limitamos a tu información verificada y, cuando no sabe algo, deriva a una persona.'],
            ['¿Los clientes saben que es un asistente?', 'Sí: avisamos desde el primer mensaje y siempre hay una salida para hablar con alguien.'],
            ['¿Cumple con la privacidad de datos?', 'Cuidamos qué datos se piden y dónde se guardan, según la Ley 18.331.'],
        ],
        'extra'   => [
            ['donde', 'select', '¿Dónde querés automatizar?', ['WhatsApp', 'Instagram', 'Mi web', 'Varios canales']],
            ['mensajes', 'select', '¿Cuántos mensajes recibís por semana?', ['Menos de 50', 'De 50 a 200', 'Más de 200']],
        ],
    ],
];
