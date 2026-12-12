<?php

/*
 * Columnas de opinión. Cada una genera su página en /opinion/{id} (colección «opinion» de config.php)
 * y aparece sola en /opinion, en la portada y en el buscador. No hay que tocar nada más.
 *
 * - 'id'        dirección de la columna (minúsculas, números y guiones). No cambiarlo después de publicar.
 * - 'publicada' fecha en que se publicó aquí (AAAA-MM-DD): ordena la lista, la más nueva primero.
 * - 'escrita'   opcional: cuándo se escribió, si el texto habla de «esta semana» o de plazos que ya cambiaron.
 * - 'autor' y 'sobre_autor' (opcional: organización o una línea de presentación).
 * - 'foto'      nombre de una pieza de datos/galeria.php, sin carpeta ni extensión: de ahí salen la imagen y su descripción.
 * - 'nota'      opcional: nota de la redacción al pie, con lo que cambió desde que se escribió: 'fecha' (AAAA-MM-DD),
 *               'texto' y 'fuentes' (documentos de datos/documentos.php: 'texto' del enlace y 'doc').
 * - Al compartir se usa source/archivos/opinion/{id}.jpg (1200×630, menos de 300 KB); si no existe, la foto.
 * - 'texto'     párrafos separados por una línea en blanco; **texto** pone negrita. Va tal como lo firmó el autor:
 *               se corrigen erratas, no el contenido.
 */

return [
    [
        'id' => 'paseo-wheelwright-en-ruinas',
        'titulo' => 'Paseo Wheelwright en ruinas: la oportunidad de devolverle el mar a Valparaíso',
        'autor' => 'Francisco Vergara Vallejos',
        'sobre_autor' => 'Cuidemos el Paseo Wheelwright - Andes Chile ONG',
        'publicada' => '2026-12-12',
        'escrita' => 'fines de octubre de 2026',
        'foto' => '20260822_103432',
        'nota' => [
            'fecha' => '2026-12-12',
            'texto' => 'Esta columna se escribió a fines de octubre de 2026 y sus cifras son las de ese momento. Hoy la reparación del Paseo figura en **$4.001 millones**, con 467 metros de enrocado. El 20 de noviembre, el Ministerio de Desarrollo Social la dejó en reevaluación, y la Dirección de Obras Portuarias espera licitarla en el **primer semestre de 2027**.',
            'fuentes' => [
                ['texto' => 'ficha IDI 40068325-0', 'doc' => 'ficha-idi-2026'],
                ['texto' => 'Ord. N° 1061 de la DOP', 'doc' => 'ord-dop-1061'],
            ],
        ],
        'texto' => <<<'TEXTO'
        A once años de las marejadas del 2015, el Paseo Wheelwright está cerrado, socavado y en abandono absoluto. Y sin embargo, nunca habíamos tenido una oportunidad tan clara para re-pensar este espacio.

        La historia de Valparaíso con el mar ha sido de toda la vida. Las marejadas no son ajenas a nuestra costa. Pero lo que ha pasado en estos últimos años, nos deja una lección dura: **cada temporal ha dejado en evidencia que la capacidad de respuesta es prácticamente nula**.

        En el 2015 el mar se llevó las máquinas de ejercicio del borde costero. Lo que quedó, quedó ahí un tiempo. Después se reconstruyó. Y a poco andar, otro temporal con marejadas volvió a dejar daños. Y así la ciudad se acostumbró a un ciclo perverso: **reparación mínima, y cuando por fin se reparaba, entraba el siguiente evento del mar**. La reacción siempre lenta dejó un paseo cada vez en peor estado.

        Más adelante, cuando se ejecutó la obra de conservación del paseo (licitación 1267-22-O122), con su primera etapa entre la Universidad Técnica Federico Santa María y el sector de Portales, **se mantuvo la conectividad**. Y eso no es un detalle menor. Las obras se hicieron por fases para que en ningún momento quedara desconectado Barón con Portales, Valparaíso con Viña del Mar. Siempre se pensó en quienes se mueven de otra forma: **ciclistas, rollers, peatones, quienes no usan el vehículo motorizado**.

        Porque claro, hay un gusto en llamar a la Avenida España la segunda avenida más importante de Chile. ¿Cómo se le ocurre a alguien detenerla, cortarla alguna vez? Entonces su alternativa, el paseo, tampoco podía cortarse. Esa fue una buena decisión.

        Pero también hay que decirlo con franqueza porteña: esa primera etapa se entregó **sin participación ciudadana**. Se invitó a las organizaciones sociales, a la sociedad civil, a los vecinos a la inauguración, pero no a diseñarla. Y entre las sorpresas se encuentra, por ejemplo, una ciclovía verde —cuando las ciclovías normalmente se pintan de azul— que con un poco de humedad se vuelve muy resbaladiza. Detalles que no son del agrado de quienes usan todos los días el espacio. Al menos estaba ahí, estaba terminado. Y esa parte, que está un poco más en altura y no le llega directamente el oleaje, es lo que hasta ahora no se ha perdido.

        ¿Y qué pasa con el resto del paseo? **El Paseo Wheelwright, a excepción de ese tramo, está hoy en un abandono absoluto total**. Azotado por tantos temporales y marejadas, con socavones que ya se unen a la red de socavones del borde costero de Valparaíso. Cerrado por peligro.

        El Ministerio de Obras Públicas, a través de su Dirección de Obras Portuarias, se encuentra al debe con la ciudad en cuanto a borde costero. Y esta misma semana, este 27 de octubre, se anuncia una inversión de más de 3.000 millones de pesos para su recuperación. Suena a buena noticia, y en parte lo es. Pero miremos el calendario con responsabilidad: **la licitación se lanzaría recién el primer trimestre de 2027, y las obras partirían a fines de 2027 o derechamente en 2028**. Es decir, al menos un año más desconectados.

        Y esa desconexión duele en el cuerpo. Hoy estamos **totalmente desconectados entre Barón y Portales, entre Valparaíso y Viña del Mar, para la movilidad activa**. Y eso nos deja apenas tres opciones, todas malas:

        La primera, seguir usando el paseo en ruinas, que se sigue derrumbando, con hoyos que se siguen agrandando y que en cualquier momento se llevan a un ciclista o a un peatón. La segunda, esa vereda angosta que une Portales con Barón en sentido Viña-Valparaíso, muy insegura, con barreras de contención dobladas producto de los choques de motorizados, con hoyos que no permiten pasar, y con un peligro ciudadano que no se nombra pero existe: ahí ya se sabe que hay asaltos. Y la tercera, ir en bicicleta por Avenida España, diseñada entre comillas para 70 kilómetros por hora —donde es fácil llegar a los 100— pese a que siendo zona urbana debiese ser de 50 km/h. **Moverse en bicicleta por ahí es prácticamente un suicidio**.

        Como sociedad civil que pedalea, camina y habita el borde costero todos los días, lo digo en primera persona: no podemos seguir normalizando que la única conexión intercomunal no motorizada sea jugarse la vida.

        Pero, ya que se habla sobre el abandono y la destrucción total, quizás ha llegado el momento de **no reconstruir, no mantener, sino repensar**.

        Valparaíso tiene una historia en torno al mar, pero hoy el único acceso real al mar está en Playa Torpederas y San Mateo, al sur de la ciudad. El resto está totalmente cubierto por la acción portuaria. Sin eufemismos: **la identidad del porteño ya no está en el mar, está en los cerros. Y hay que recuperar esa identidad marítima, esa identidad de borde costero**.

        Y por otro lado, el paseo lleva el nombre de una persona muy importante que hemos olvidado: **Guillermo Wheelwright**, uno de los empresarios que fomenta e impulsa el desarrollo ferroviario en Chile. A José Bunster en La Araucanía se le rinden distintos homenajes en plazas principales del sur por su aporte al mundo ferroviario. Y acá no hay ni un solo tren que haga mención a Wheelwright. En vez de tener un cañón como monumento en el paseo, **debiese existir un ferrocarril, algún tipo de memoria que le recuerde a Valparaíso que desde Barón, por el costado del borde costero, existió un tren que unía al puerto con Santiago**.

        Hay que recuperar esa historia ferroviaria y también la historia marítima en torno al paseo: **la cantidad de naufragios que están en el sector, los restos del barco que aún quedan frente a la Tornamesa Barón, que se conozcan sus nombres y sus historias**.

        Esa es mi propuesta, desde Andes Chile ONG y desde tantas organizaciones que hemos sostenido la movilidad activa y la recuperación de espacios públicos en esta ciudad pendiente: que el Paseo Wheelwright tiene que ser **un espacio de encuentro familiar, de conectividad y de identidad del porteño y la porteña con el mar**.

        El Wheelwright ya tocó fondo. Ahora apenas comienza la oportunidad de devolverle el mar a Valparaíso.
        TEXTO,
    ],
];
