<?php

return [
    // Completar con datos confirmados. Los campos opcionales vacíos no se muestran.
    'identity' => [
        'logo' => null, // Ruta en public, por ejemplo images/marca/logo.svg.
        'logo_dark' => null, // Variante para fondos oscuros.
        'logo_light' => null,
        'brand_colors' => [],
        'brand_fonts' => [],
        'brand_guide' => null,
    ],
    'company' => [
        'description' => 'Somos VBS Infraestructura y Diseño. Acompañamos a nuestros clientes desde las primeras decisiones de diseño hasta la ejecución, integrando distribución, materiales y presupuesto en cada etapa.',
        'tagline' => null,
        'mission' => null,
        'vision' => null,
        'values' => [],
        'experience_years' => null,
        'differentiators' => [],
        'coverage' => [],
    ],
    'contact' => [
        'location' => 'Bucaramanga, Santander',
        'email' => 'Gerenciavbsid@gmail.com',
        'phone' => '+57 304 3900398',
        'telephone' => '+573043900398',
        'whatsapp' => 'https://wa.me/573043900398',
        'instagram' => 'https://www.instagram.com/vbs.infraestructuraydiseno/',
        'address' => null,
        'hours' => null,
        'social_links' => [], // ['Nombre de la red' => 'https://…'].
    ],
    'services' => [
        'Arquitectura' => 'Diseñamos espacios residenciales, comerciales e institucionales según las necesidades de cada proyecto.',
        'Diseño de interiores' => 'Definimos materiales, iluminación y distribución para aprovechar mejor cada espacio.',
        'Remodelaciones' => 'Renovamos cocinas, patios y otros espacios para adaptarlos a nuevas formas de uso.',
        'Presupuestos y construcción' => 'Te acompañamos con la planeación del presupuesto y la ejecución de la obra.',
    ],
    'service_photos' => [], // ['Nombre del servicio' => ['path' => 'images/servicio.webp', 'alt' => 'Descripción']].
    'testimonials' => [], // Solo autorizados: [['name' => 'Nombre público', 'quote' => 'Testimonio']].
    'privacy_paragraphs' => [], // Texto aprobado que sustituye el aviso provisional.
    'quote_extra_fields' => [], // ['identificador' => 'Etiqueta'] para campos opcionales de texto.
    'domain_preference' => null,
];
