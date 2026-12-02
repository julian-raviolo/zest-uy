<?php
declare(strict_types=1);

/** Pack mensual de redes sociales + web (contrato mínimo de 6 meses). Lo usan pack-redes-y-web.php y consulta.php. */
return [
    'planes' => [
        [
            'id' => 'emprendedor', 'nombre' => 'Emprendedor', 'precio' => 6000, 'destacado' => false,
            'bajada' => 'Tu presencia online lista y activa, sin complicarte.',
            'web'    => ['Landing page propia (una página)', 'Dominio y hosting incluidos', 'Diseño con tu marca', 'Adaptada al celular', 'Botón de WhatsApp y formulario de contacto'],
            'redes'  => ['6 posteos por mes', '4 historias por mes', '1 red social (a elegir)', 'Calendario, diseño y textos'],
            'extra'  => ['Reporte simple cada mes'],
        ],
        [
            'id' => 'crecimiento', 'nombre' => 'Crecimiento', 'precio' => 10000, 'destacado' => true,
            'bajada' => 'Más contenido y anuncios para empezar a captar clientes.',
            'web'    => ['Todo lo del plan Emprendedor', 'Sitio de hasta 5 páginas', 'Medición de consultas instalada'],
            'redes'  => ['12 posteos por mes', '8 historias por mes', '2 redes sociales', 'Hasta 2 anuncios en redes por mes'],
            'extra'  => ['Reporte mensual con recomendaciones'],
        ],
        [
            'id' => 'integral', 'nombre' => 'Integral', 'precio' => 20000, 'destacado' => false,
            'bajada' => 'Una estrategia completa de redes, anuncios y contenidos.',
            'web'    => ['Todo lo del plan Crecimiento', 'Sitio de hasta 10 páginas con blog o catálogo', 'Posicionamiento básico en Google (SEO)'],
            'redes'  => ['20 posteos por mes', '12 historias por mes', '4 videos cortos (Reels o TikTok)', 'Hasta 3 redes sociales'],
            'extra'  => ['Estrategia integral: redes, anuncios y contenidos', 'Campañas continuas en Google y Meta', 'Reunión mensual de estrategia', 'Atención prioritaria'],
        ],
    ],
    'comparar' => [
        // [fila, emprendedor, crecimiento, integral]
        ['Páginas de la web', '1 (landing)', 'Hasta 5', 'Hasta 10 + blog o catálogo'],
        ['Dominio, hosting y diseño', 'Incluidos', 'Incluidos', 'Incluidos'],
        ['Posteos por mes', '6', '12', '20'],
        ['Historias por mes', '4', '8', '12'],
        ['Videos cortos por mes', '—', '—', '4'],
        ['Redes sociales', '1', '2', 'Hasta 3'],
        ['Anuncios en redes', '—', 'Hasta 2 por mes', 'Campañas continuas'],
        ['Estrategia integral', '—', '—', 'Incluida'],
        ['Reporte', 'Simple', 'Mensual con recomendaciones', 'Completo + reunión mensual'],
    ],
    'siempre' => [
        ['Un solo equipo', 'Diseño, contenido y anuncios coordinados por una persona.'],
        ['Tus cuentas son tuyas', 'Trabajamos sobre tus perfiles y conservás siempre el acceso.'],
        ['Sin costos escondidos', 'Un precio mensual fijo. Los anuncios se pagan aparte, directo a Google o Meta.'],
        ['Cambiás de plan cuando quieras', 'Si tu negocio crece, subís de plan sin rehacer nada.'],
    ],
    'pasos' => [
        ['Reunión y brief', 'Nos contás de tu negocio, tu cliente y lo que querés lograr. Elegimos el plan que te conviene.', 'Plan acordado', 'Semana 1'],
        ['Diseño y puesta online', 'Diseñamos tu web con tu marca, la publicamos con dominio y hosting y la conectamos a tus redes.', 'Web online', 'Semanas 1 a 3'],
        ['Contenido y publicación', 'Armamos el calendario del mes, producimos las piezas y las publicamos.', 'Posteos e historias publicados', 'Cada mes'],
        ['Reporte y ajuste', 'Te mostramos qué funcionó y ajustamos el mes siguiente. Si hace falta, cambiás de plan.', 'Reporte mensual', 'Cierre de mes'],
    ],
    'faq' => [
        ['¿Qué significa contrato mínimo de 6 meses?', 'El pack se contrata por un mínimo de 6 meses y se paga mes a mes, con un precio fijo. Eso nos permite trabajar con constancia, que es lo que hace que las redes y la web den resultado.'],
        ['¿Qué incluye exactamente la web del plan Emprendedor?', 'Una landing page propia: una página clara con tu oferta, tus datos y un botón para que te escriban. Incluye dominio, hosting y diseño con tu marca. Si necesitás más páginas, el plan Crecimiento llega a 5.'],
        ['¿Los anuncios están incluidos?', 'La gestión de los anuncios sí, en los planes que los incluyen. La inversión publicitaria se paga aparte, directo a Google o Meta, y la definimos con vos.'],
        ['¿Puedo cambiar de plan?', 'Sí. Podés subir de plan cuando tu negocio lo necesite. Si buscás algo distinto a estos tres planes, armamos uno a medida.'],
        ['¿Quién es el dueño del dominio y de las cuentas?', 'Vos. Registramos el dominio a tu nombre y trabajamos sobre tus cuentas de redes.'],
    ],
    'extra' => [
        ['tiene_web', 'select', '¿Ya tenés web?', ['No', 'Sí']],
        ['redes_actuales', 'text', 'Redes que usás hoy (por ejemplo, @tunegocio)', []],
        ['rubro', 'text', '¿A qué se dedica tu negocio?', []],
    ],
];
