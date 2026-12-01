<?php
/**
 * Zest — herramientas gratuitas de diagnóstico, agrupadas por categoría.
 * tipo 'url'  → se revisa una web en el servidor (diagnostico-api.php, modo = clave 'modo').
 * tipo 'quiz' → test de opciones que se resuelve en el navegador.
 * Cada quiz: preguntas [texto, [[opción, puntos 0-3], ...]] y áreas [nombre, consejo, [índices de preguntas]].
 */

return [
    'categorias' => ['todas' => ['Herramientas gratuitas', 'web', 'Diagnósticos, calculadora y guía descargable.']],
    'herramientas' => [
        'guia-lanzamiento' => [
            'cat' => 'todas', 'icono' => 'planear', 'tipo' => 'guia', 'destacada' => true, 'tiempo' => '16 páginas',
            'titulo' => 'Guía: lanzá tu negocio online en 30 días', 'corto' => 'Un plan paso a paso, con casos de ejemplo y checklists, para tener web, redes, Google y consultas.',
            'h1' => 'Lanzá tu negocio *online* en 30 días', 'lead' => 'Una guía práctica de 16 páginas con checklists, casos de ejemplo y un plan semana por semana: desde definir a tu cliente hasta tu primer anuncio y el seguimiento de ventas. Descargala gratis.',
            'extra' => [
                ['rubro', 'select', 'Rubro', ['Gastronomía', 'Comercio o tienda', 'Salud y bienestar', 'Belleza y estética', 'Inmobiliaria', 'Servicios profesionales', 'Educación o cursos', 'Turismo u hotelería', 'Otro']],
                ['etapa', 'select', '¿En qué etapa estás?', ['Estoy por empezar', 'Ya tengo negocio y poca presencia online', 'Tengo presencia pero no me trae clientes']],
            ],
        ],
        'diagnostico-web' => [
            'cat' => 'todas', 'icono' => 'web', 'tipo' => 'url', 'modo' => 'web', 'tiempo' => '30 segundos',
            'titulo' => 'Diagnóstico de tu web', 'corto' => 'Revisamos 11 puntos: Google, celular, medición y contacto.',
            'h1' => 'Revisá tu web en *segundos*', 'lead' => 'Pegá la dirección y te decimos cómo la ve Google, cómo se comporta en el celular y qué le falta para traerte consultas.',
            'placeholder' => 'minegocio.com.uy', 'boton' => 'Revisar mi web',
            'pasos' => ['Conectando con tu web…', 'Midiendo la velocidad…', 'Revisando cómo la ve Google…', 'Buscando medición y contacto…'],
        ],
        'chequeo-seo' => [
            'cat' => 'todas', 'icono' => 'planear', 'tipo' => 'url', 'modo' => 'seo', 'tiempo' => '30 segundos',
            'titulo' => 'Chequeo SEO', 'corto' => 'Pegá el link de cualquier página y mirá cómo está para Google.',
            'h1' => '¿Qué tan bien está tu página para *Google*?', 'lead' => 'Pegá el link de tu web (o de cualquier página puntual) y revisamos 12 puntos de posicionamiento: título, descripción, contenido, indexación y más.',
            'placeholder' => 'minegocio.com.uy/servicios', 'boton' => 'Revisar mi SEO',
            'pasos' => ['Conectando con tu web…', 'Leyendo títulos y contenido…', 'Revisando la indexación…', 'Armando el puntaje…'],
        ],
        'seguridad-web' => [
            'cat' => 'todas', 'icono' => 'consultoria', 'tipo' => 'url', 'modo' => 'seguridad', 'tiempo' => '30 segundos',
            'titulo' => 'Chequeo de seguridad', 'corto' => 'Candado, protecciones del navegador y datos que tu web deja a la vista.',
            'h1' => '¿Qué tan *segura* es tu web?', 'lead' => 'Revisamos las protecciones básicas que tu sitio le pide al navegador. Una web insegura pierde confianza y posicionamiento.',
            'placeholder' => 'minegocio.com.uy', 'boton' => 'Revisar seguridad',
            'pasos' => ['Conectando con tu web…', 'Revisando el certificado…', 'Leyendo las protecciones…', 'Armando el puntaje…'],
        ],
        'calculadora-anuncios' => [
            'cat' => 'todas', 'icono' => 'medir', 'tipo' => 'calc', 'tiempo' => '1 minuto',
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
        'auditoria-gratis' => [
            'cat' => 'todas', 'icono' => 'consultoria', 'tipo' => 'auditoria', 'tiempo' => '2 minutos',
            'titulo' => 'Auditoría gratis del mes', 'corto' => 'Auditamos gratis la web, las redes y la ficha de Google de 3 negocios por mes.',
            'h1' => 'Auditamos *gratis* tu presencia online', 'lead' => 'Cada mes elegimos 3 negocios y revisamos a fondo su web, sus redes y su ficha de Google. Te entregamos un informe con qué mejorar y en qué orden.',
            'extra' => [
                ['web', 'text', 'Link de tu web (si tenés)', []],
                ['redes', 'text', 'Tu Instagram o Facebook', []],
                ['rubro', 'select', 'Rubro', ['Gastronomía', 'Comercio o tienda', 'Salud y bienestar', 'Belleza y estética', 'Inmobiliaria', 'Servicios profesionales', 'Educación o cursos', 'Turismo u hotelería', 'Otro']],
                ['mejorar', 'select', '¿Qué querés mejorar primero?', ['Mi web', 'Mis redes sociales', 'Aparecer en Google y Maps', 'Hacer anuncios', 'No sé, quiero un panorama general']],
            ],
        ],
    ],
];
