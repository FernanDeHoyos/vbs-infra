<?php

return [
    'quote' => [
        'recipient' => env('VBS_QUOTE_RECIPIENT'),
        'mailer' => 'smtp',
    ],
    'categories' => [
        'interiores' => 'Interiores',
        'exteriores' => 'Exteriores',
    ],
    'slides' => [
        [
            'image' => 'hero-arquitectura',
            'alt' => 'Volúmenes de concreto y madera frente a un paisaje de montaña',
            'caption' => 'Arquitectura',
            'eyebrow' => 'Arquitectura y diseño en Bucaramanga',
            'lead' => 'Espacios que',
            'emphasis' => 'toman forma.',
            'summary' => 'Diseñamos, remodelamos y construimos para hogares, comercios e instituciones en Santander.',
        ],
        [
            'image' => 'hero-interiores',
            'alt' => 'Cocina con una isla curva de piedra y mobiliario en madera',
            'caption' => 'Interiores',
            'eyebrow' => 'Diseño de interiores',
            'lead' => 'Interiores para',
            'emphasis' => 'vivir mejor.',
            'summary' => 'Integramos luz, materiales y distribución con la forma en que usas cada espacio.',
        ],
        [
            'image' => 'hero-exteriores',
            'alt' => 'Patio contemporáneo con vegetación tropical e iluminación cálida',
            'caption' => 'Exteriores',
            'eyebrow' => 'Remodelación y construcción',
            'lead' => 'Otra forma de',
            'emphasis' => 'habitar afuera.',
            'summary' => 'Renovamos patios, terrazas y cubiertas para conectarlos con la vida cotidiana.',
        ],
    ],
    'projects' => [
        'remodelacion-de-cocina' => [
            'title' => 'Remodelación de cocina',
            'category' => 'interiores',
            'published' => true,
            'description' => 'Una cocina renovada con mobiliario en madera y verde, una barra abierta hacia el ambiente contiguo e iluminación con riel.',
            'before' => 'cocina-antes',
            'after' => 'cocina-despues',
            'before_alt' => 'Cocina con gabinetes de madera y mesón en baldosa blanca',
            'after_alt' => 'Cocina renovada con barra abierta, gabinetes verdes e iluminación de riel',
        ],
        'renovacion-de-patio' => [
            'title' => 'Renovación de patio',
            'category' => 'exteriores',
            'published' => true,
            'description' => 'Un patio renovado con revestimiento texturizado, iluminación de muro y nuevos acabados de piso.',
            'before' => 'patio-antes',
            'after' => 'patio-despues',
            'before_alt' => 'Patio con piso de baldosas cuadriculadas y lavadero al fondo',
            'after_alt' => 'Patio renovado con apliques de luz y pared revestida',
        ],
        'renovacion-de-cubierta' => [
            'title' => 'Renovación de cubierta',
            'category' => 'exteriores',
            'published' => true,
            'description' => 'Sustitución de la cubierta del patio por una estructura curva con paneles traslúcidos.',
            'before' => 'cubierta-antes',
            'after' => 'cubierta-despues',
            'before_alt' => 'Cubierta anterior de patio con cuadrícula de metal',
            'after_alt' => 'Cubierta curva renovada con estructura oscura y paneles traslúcidos',
        ],
    ],
];
