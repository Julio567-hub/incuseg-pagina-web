<?php

/*
|--------------------------------------------------------------------------
| INCUSEG — contenido y datos del sitio
|--------------------------------------------------------------------------
| Datos de contacto: se leen del .env (INCUSEG_*).
| Cifras y textos de servicios: edítalos aquí abajo.
| Tras cambiar este archivo en producción: php artisan config:clear
*/

return [

    'site_name'  => 'INCUSEG',
    'legal_name' => 'Incuseg Cía. Ltda',
    'tagline'    => 'Seguridad · Tecnología · Inteligencia',

    'contact' => [
        'email'    => env('INCUSEG_EMAIL', 'info@incuseg.com'),
        'phone'    => env('INCUSEG_PHONE', ''),
        'whatsapp' => env('INCUSEG_WHATSAPP', ''),   // solo dígitos: 593999999999
        'city'     => 'Guayaquil, Ecuador',
        'address'  => env('INCUSEG_ADDRESS', ''),
        'lat'      => (float) env('INCUSEG_LAT', -2.1709),
        'lng'      => (float) env('INCUSEG_LNG', -79.9224),
    ],


    // Correo que recibe los mensajes del formulario
    'mail_to' => env('INCUSEG_MAIL_TO', 'info@incuseg.com'),


    // ⚠ VALIDAR con gerencia antes de publicar. Pon 'show' => false para ocultar una cifra.
    'stats' => [
        ['icon' => 'shield',    'value' => '+13',     'label' => 'Años de trayectoria',     'text' => 'Protegiendo lo que mueve al país.',        'show' => true],
        ['icon' => 'truck',     'value' => '+20.000', 'label' => 'Custodias realizadas',    'text' => 'Operaciones gestionadas con éxito.',       'show' => true],
        ['icon' => 'container', 'value' => '+25.000', 'label' => 'Contenedores y camiones', 'text' => 'Movilizados y monitoreados en Ecuador.',   'show' => true],
        ['icon' => 'clock',     'value' => '24/7',    'label' => 'Central de operaciones',  'text' => 'Monitoreo permanente y respuesta inmediata.', 'show' => true],
    ],

    'pillars' => [
        ['icon' => 'head',      'title' => 'Información', 'sub' => 'para decidir'],
        ['icon' => 'satellite', 'title' => 'Tecnología',  'sub' => 'para controlar'],
        ['icon' => 'shield',    'title' => 'Seguridad',   'sub' => 'para proteger'],
    ],

    'process' => [
        ['n' => '01', 'title' => 'Identificamos', 'text' => 'Analizamos rutas, actores y riesgos antes de cada operación.'],
        ['n' => '02', 'title' => 'Controlamos',   'text' => 'Trazabilidad satelital y monitoreo de cada activo en tiempo real.'],
        ['n' => '03', 'title' => 'Protegemos',    'text' => 'Personal acreditado y custodia en campo durante todo el trayecto.'],
        ['n' => '04', 'title' => 'Respondemos',   'text' => 'Central 24/7 con protocolos de reacción y reporte de novedades.'],
    ],

    'services' => [

        'custodia-armada' => [
            'featured'    => true,
            'category'    => 'Seguridad física',
            'title'       => 'Custodia Armada',
            'short'       => 'Protección especializada para mercancías y operaciones logísticas en rutas nacionales.',
            'hero'        => 'Su carga acompañada de principio a fin.',
            'intro'       => 'Escoltamos mercancías de alto valor y operaciones logísticas por las rutas del país con personal acreditado, vehículos equipados y enlace permanente con nuestra central de operaciones.',
            'photo'       => 'custodia-armada',  // public/assets/img/fotos/custodia-armada.jpg
            'placeholder' => 'ph-custodia.svg',
            'features'    => [
                ['user',   'Personal acreditado'],
                ['radar',  'Monitoreo permanente'],
                ['pin',    'Cobertura nacional'],
            ],
            'details' => [
                ['shield', 'Custodia de carga', 'Acompañamiento armado de contenedores y camiones en rutas urbanas e interprovinciales.'],
                ['flag',   'Planificación de ruta', 'Evaluación previa de la ruta, puntos críticos, paradas y horarios.'],
                ['monitor','Enlace con central', 'Reportes de posición y novedades durante todo el trayecto.'],
                ['alert',  'Protocolos de reacción', 'Procedimientos definidos ante incidentes, coordinados desde la central.'],
            ],
        ],

        'sellos-satelitales' => [
            'featured'    => true,
            'category'    => 'Tecnología',
            'title'       => 'Sellos Satelitales',
            'short'       => 'Control y trazabilidad de su carga durante toda la operación.',
            'hero'        => 'Trazabilidad real de cada contenedor.',
            'intro'       => 'Dispositivos de sellado electrónico con posicionamiento satelital que reportan la ubicación y el estado de su carga, y alertan ante aperturas o desvíos no autorizados.',
            'photo'       => 'sellos-satelitales',
            'placeholder' => 'ph-sellos.svg',
            'features'    => [
                ['gps',     'GPS en tiempo real'],
                ['pin',     'Geocercas y alertas'],
                ['battery', 'Autonomía extendida'],
                ['monitor', 'Plataforma 24/7'],
            ],
            'details' => [
                ['gps',     'Posición en tiempo real', 'Ubicación del contenedor visible desde la plataforma en todo momento.'],
                ['lock',    'Alerta de apertura', 'Notificación inmediata si el sello es manipulado o abierto.'],
                ['pin',     'Geocercas', 'Alertas por salida de ruta, paradas no autorizadas o ingreso a zonas de riesgo.'],
                ['file',    'Reportes', 'Historial de recorrido y eventos de cada operación.'],
            ],
        ],

        'verificacion360' => [
            'featured'    => true,
            'category'    => 'Inteligencia 360',
            'title'       => 'VERIFICACIÓN360',
            'short'       => 'Información para conocer a las personas antes de tomar una decisión.',
            'hero'        => 'Conozca a quién incorpora antes de decidir.',
            'intro'       => 'Verificación de antecedentes y perfiles de personas para procesos de contratación, conductores, proveedores y aliados, con informes claros y oportunos.',
            'photo'       => 'verificacion360',
            'placeholder' => 'ph-verificacion.svg',
            'dark'        => true,
            'features'    => [
                ['user',  'Múltiples fuentes de información'],
                ['chip',  'Análisis asistido por tecnología'],
                ['flag',  'Red flags y riesgos'],
                ['file',  'Reportes ágiles'],
            ],
            'details' => [
                ['user',  'Perfil de la persona', 'Consolidación de información relevante para su decisión.'],
                ['flag',  'Señales de alerta', 'Identificación de inconsistencias y factores de riesgo.'],
                ['data',  'Fuentes verificadas', 'Consulta de fuentes públicas y autorizadas, conforme a la normativa vigente.'],
                ['file',  'Informe ejecutivo', 'Resultado claro, listo para el área de talento humano o seguridad.'],
            ],
        ],

        'corporacion360' => [
            'featured'    => true,
            'category'    => 'Inteligencia 360',
            'title'       => 'CORPORACIÓN360',
            'short'       => 'Inteligencia empresarial para conocer con quién hace negocios.',
            'hero'        => 'Conozca con quién hace negocios.',
            'intro'       => 'Análisis de empresas, representantes y vínculos societarios para reducir el riesgo al elegir clientes, proveedores o socios comerciales.',
            'photo'       => 'corporacion360',
            'placeholder' => 'ph-corporacion.svg',
            'dark'        => true,
            'features'    => [
                ['building', 'Empresa'],
                ['user',     'Representante legal'],
                ['network',  'Accionistas y vínculos'],
                ['alert',    'Riesgos corporativos'],
            ],
            'details' => [
                ['building', 'Situación de la empresa', 'Información societaria y de cumplimiento de la compañía.'],
                ['user',     'Representantes', 'Revisión del representante legal y administradores.'],
                ['network',  'Vínculos', 'Mapa de accionistas y relaciones con otras empresas.'],
                ['scale',    'Riesgo corporativo', 'Señales de alerta para su debida diligencia.'],
            ],
        ],

        'seguridad-fisica' => [
            'featured'    => false,
            'category'    => 'Seguridad física',
            'title'       => 'Seguridad Física y VIP',
            'short'       => 'Custodia de punto fijo, despacho sellado y protección de personas.',
            'hero'        => 'Presencia y protección donde la necesita.',
            'intro'       => 'Servicios de custodia de punto fijo en instalaciones, despacho sellado de mercadería y protección a ejecutivos, con supervisión y enlace con la central.',
            'photo'       => 'seguridad-fisica',
            'placeholder' => 'ph-custodia.svg',
            'features'    => [
                ['building', 'Punto fijo'],
                ['lock',     'Despacho sellado'],
                ['user',     'Protección VIP'],
            ],
            'details' => [
                ['building', 'Custodia de punto fijo', 'Personal en instalaciones, bodegas y patios de carga.'],
                ['lock',     'Despacho sellado', 'Control de la carga desde el despacho hasta el sellado del contenedor.'],
                ['user',     'Protección a ejecutivos', 'Acompañamiento y traslados seguros de personas.'],
                ['monitor',  'Supervisión', 'Rondas, reportes y coordinación con la central de operaciones.'],
            ],
        ],
    ],
];
