package com.compulsorycoach.ai.data.content

import com.compulsorycoach.ai.data.models.*

object GymnasticsContent {

    fun getAllLevels(): List<Level> = listOf(
        Level(
            id = 1,
            name = "Nivel 1",
            description = "Base técnica y control corporal. Fundamentos seguros: postura, empuje, alineación y coordinación simple.",
            isUnlocked = true,
            apparatuses = getLevel1Apparatuses()
        ),
        Level(
            id = 2,
            name = "Nivel 2",
            description = "Coordinación, amplitud inicial y enlaces simples. Más continuidad, ritmo y transiciones limpias.",
            isUnlocked = true,
            apparatuses = getLevel2Apparatuses()
        ),
        Level(
            id = 3,
            name = "Nivel 3",
            description = "Más dificultad, series y preparación para competencia formal.",
            isUnlocked = false,
            apparatuses = emptyList()
        ),
        Level(
            id = 4,
            name = "Nivel 4",
            description = "Rutina obligatoria competitiva y precisión de ejecución.",
            isUnlocked = false,
            apparatuses = emptyList()
        ),
        Level(
            id = 5,
            name = "Nivel 5",
            description = "Consolidación avanzada de obligatorios.",
            isUnlocked = false,
            apparatuses = emptyList()
        )
    )

    // ── NIVEL 1 ──────────────────────────────────────────────────────────────

    private fun getLevel1Apparatuses(): List<Apparatus> = listOf(
        Apparatus(
            id = "salto",
            name = "Salto",
            icon = "🤸",
            elements = getLevel1SaltoElements()
        ),
        Apparatus(
            id = "barras",
            name = "Barras",
            icon = "🏋️",
            elements = getLevel1BarrasElements()
        ),
        Apparatus(
            id = "viga",
            name = "Viga",
            icon = "🎯",
            elements = getLevel1VigaElements()
        ),
        Apparatus(
            id = "suelo",
            name = "Suelo",
            icon = "⭐",
            elements = getLevel1SueloElements()
        )
    )

    private fun getLevel1SaltoElements(): List<Element> = listOf(
        Element(
            id = "n1_salto_extendido",
            name = "Salto extendido hacia superficie elevada",
            levelId = 1,
            apparatusId = "salto",
            objective = "Ejecutar un salto con carrera corta, rebote vertical y aterrizaje controlado en demi-plié",
            prerequisites = listOf(
                "Control de carrera recta",
                "Capacidad de rebote vertical",
                "Control de aterrizaje en flexión"
            ),
            progressions = listOf(
                "Paso 1: Practicar carrera de 3 pasos hacia colchoneta elevada",
                "Paso 2: Añadir rebote a dos pies con cuerpo recto",
                "Paso 3: Ejecutar con brazos coordinados hacia arriba",
                "Paso 4: Aterrizar en demi-plié controlado con ambos pies",
                "Paso 5: Mantener línea hombros-cadera-pies durante vuelo",
                "Paso 6: Rutina completa con inicio y final marcados"
            ),
            commonErrors = listOf(
                ElementError("Piernas separadas durante el vuelo", ErrorSeverity.HIGH, "Ejercitar saltos con rodillas y tobillos juntos conscientemente. Colocar globo entre rodillas.", 0.5f),
                ElementError("Rodillas flexionadas en fase aérea", ErrorSeverity.HIGH, "Practicar hollow body jumps en el piso antes de saltar al aparato.", 0.5f),
                ElementError("Desalineación hombros-cadera", ErrorSeverity.MEDIUM, "Trabajar planchas en posición extendida para conciencia corporal.", 0.3f),
                ElementError("Aterrizaje sin control (pasos extra)", ErrorSeverity.HIGH, "Practicar aterrizajes en colchoneta blanda con énfasis en demi-plié.", 0.5f),
                ElementError("Carrera sin dirección estable", ErrorSeverity.MEDIUM, "Marcar línea en el piso y correr sobre ella 10 repeticiones.", 0.3f),
                ElementError("Brazos sin coordinación en el salto", ErrorSeverity.LOW, "Practicar coordinación de brazos parado antes de la carrera.", 0.2f)
            ),
            checklist = listOf(
                "La gimnasta inicia con postura preparada y segura",
                "Carrera corta con dirección estable (máx. 3-4 pasos)",
                "Rebote vertical con cuerpo recto",
                "Piernas juntas y rodillas extendidas durante el vuelo",
                "Hombros-cadera-pies alineados en fase aérea",
                "Aterrizaje en demi-plié con control (sin pasos extra)",
                "Brazos coordinados durante toda la ejecución"
            ),
            iaVariables = listOf(
                "Velocidad y continuidad de carrera",
                "Ángulo de alineación hombros-cadera-pies",
                "Separación angular entre rodillas (< 10° = correcto)",
                "Flexión de rodilla durante fase aérea (< 15° = correcto)",
                "Calidad del aterrizaje (flexión de cadera y rodillas)",
                "Desviación lateral del cuerpo"
            )
        ),
        Element(
            id = "n1_parada_manos_descenso",
            name = "Parada de manos con descenso a posición extendida acostada",
            levelId = 1,
            apparatusId = "salto",
            objective = "Lograr vertical con hombros abiertos, abdomen activo y piernas juntas, descendiendo a posición extendida acostada",
            prerequisites = listOf(
                "Fuerza básica de hombros",
                "Capacidad de inversión asistida",
                "Control de cadera en posición invertida"
            ),
            progressions = listOf(
                "Paso 1: Parada de manos contra pared (5 seg.)",
                "Paso 2: Parada de manos con partner en piernas",
                "Paso 3: Parada de manos libre breve",
                "Paso 4: Descenso controlado a posición extendida",
                "Paso 5: Rutina completa con carrera y aterrizaje"
            ),
            commonErrors = listOf(
                ElementError("Hombros cerrados en la vertical", ErrorSeverity.HIGH, "Ejercicios de apertura de hombros con palo. Elevaciones frontales.", 0.5f),
                ElementError("Piernas separadas o flexionadas", ErrorSeverity.HIGH, "Conciencia propioceptiva: practicar con banda elástica en tobillos.", 0.5f),
                ElementError("Caída descontrolada", ErrorSeverity.HIGH, "Practicar descenso asistido hasta dominar el control.", 0.5f),
                ElementError("Abdomen sin activación (arqueamiento)", ErrorSeverity.MEDIUM, "Hollow holds y planchas de hombros para conciencia corporal.", 0.3f)
            ),
            checklist = listOf(
                "Hombros abiertos en posición vertical",
                "Piernas juntas y tobillos en punta",
                "Abdomen activo (cuerpo recto, sin arquear)",
                "Descenso controlado hasta posición extendida acostada",
                "Posición final: cuerpo completamente extendido"
            ),
            iaVariables = listOf(
                "Ángulo de verticalidad del cuerpo (objetivo: 180°)",
                "Ángulo de apertura de hombros",
                "Separación entre piernas",
                "Alineación de cadera en vertical",
                "Control de descenso (velocidad angular)"
            )
        )
    )

    private fun getLevel1BarrasElements(): List<Element> = listOf(
        Element(
            id = "n1_subida_estomago",
            name = "Subida de estómago (Pullovers)",
            levelId = 1,
            apparatusId = "barras",
            objective = "Subir a la barra desde colgado mediante elevación de cadera con piernas juntas",
            prerequisites = listOf(
                "Fuerza de agarre",
                "Capacidad de elevación de piernas desde colgado",
                "Comprensión de posición de apoyo frontal"
            ),
            progressions = listOf(
                "Paso 1: Colgado con activación de hombros (10 seg.)",
                "Paso 2: Elevación de piernas juntas a 90° en colgado",
                "Paso 3: Pullover asistido por el entrenador",
                "Paso 4: Pullover con banda de ayuda",
                "Paso 5: Pullover independiente",
                "Paso 6: Apoyo frontal final estabilizado (2 seg.)"
            ),
            commonErrors = listOf(
                ElementError("Piernas separadas durante la subida", ErrorSeverity.HIGH, "Practicar elevación de piernas juntas en colgado (3x10 reps).", 0.5f),
                ElementError("Brazos flexionados al llegar al apoyo", ErrorSeverity.HIGH, "Fortalecimiento de tríceps y práctica de apoyo frontal en paralelas.", 0.5f),
                ElementError("Cuerpo sin hueco (arqueo de espalda)", ErrorSeverity.MEDIUM, "Hollow holds en el piso antes de practicar en barra.", 0.3f),
                ElementError("Cadera sin elevar lo suficiente", ErrorSeverity.MEDIUM, "Ejercicios de elevación de cadera en colgado con asistencia.", 0.3f)
            ),
            checklist = listOf(
                "Agarre firme con manos separadas al ancho de hombros",
                "Piernas suben juntas y simultáneamente",
                "Cadera se eleva por encima de la barra",
                "Llegada al apoyo con brazos extendidos",
                "Cuerpo ahuecado (hollow) durante la subida",
                "Apoyo frontal final estable (2 seg.)"
            ),
            iaVariables = listOf(
                "Separación angular entre piernas durante subida",
                "Ángulo de extensión de brazos en apoyo final",
                "Posición de cadera respecto a la barra",
                "Curvatura de columna (cuerpo ahuecado vs arqueado)"
            )
        ),
        Element(
            id = "n1_vuelta_atras",
            name = "Vuelta atrás (Back Hip Circle)",
            levelId = 1,
            apparatusId = "barras",
            objective = "Ejecutar rotación completa alrededor de la barra manteniendo contacto abdominal y llegando a apoyo frontal",
            prerequisites = listOf(
                "Dominio de apoyo frontal",
                "Fuerza abdominal básica",
                "Comprensión de la rotación"
            ),
            progressions = listOf(
                "Paso 1: Basculación desde apoyo frontal (adelante y atrás)",
                "Paso 2: Vuelta asistida completa con entrenador",
                "Paso 3: Vuelta con punto de referencia marcado",
                "Paso 4: Vuelta independiente con apuro de brazos"
            ),
            commonErrors = listOf(
                ElementError("Pérdida de contacto de cadera con la barra", ErrorSeverity.HIGH, "Practicar basculación manteniendo contacto abdominal. Usar cinta de señalización.", 0.5f),
                ElementError("Falta de impulso para completar la rotación", ErrorSeverity.HIGH, "Trabajar el impulso hacia atrás desde apoyo con brazos rectos.", 0.5f),
                ElementError("Piernas separadas durante la rotación", ErrorSeverity.MEDIUM, "Practicar rotación con pelota entre rodillas.", 0.3f),
                ElementError("Brazos flexionados al llegar al apoyo", ErrorSeverity.MEDIUM, "Fortalecer extensión de brazos en apoyo y practicar llegada.", 0.3f)
            ),
            checklist = listOf(
                "Inicio en apoyo frontal estable",
                "Contacto abdominal con barra durante toda la rotación",
                "Piernas juntas y extendidas",
                "Completar rotación de 360°",
                "Llegada a apoyo frontal con brazos extendidos"
            ),
            iaVariables = listOf(
                "Continuidad de la rotación (sin pausas)",
                "Distancia cadera-barra durante ejecución",
                "Extensión de piernas (ángulo de rodilla)",
                "Extensión de brazos en posición de apoyo"
            )
        )
    )

    private fun getLevel1VigaElements(): List<Element> = listOf(
        Element(
            id = "n1_equilibrio_passe",
            name = "Equilibrio en passé",
            levelId = 1,
            apparatusId = "viga",
            objective = "Mantener equilibrio en una pierna con rodilla de pierna libre a 90° en posición passé durante 2 segundos",
            prerequisites = listOf(
                "Equilibrio sobre una pierna en el piso (3 seg.)",
                "Conciencia de postura vertical",
                "Fuerza de tobillo básica"
            ),
            progressions = listOf(
                "Paso 1: Passé en barra de ballet (tierra)",
                "Paso 2: Passé en viga baja (cerca del suelo)",
                "Paso 3: Passé en viga con asistencia lateral",
                "Paso 4: Passé independiente en viga reglamentaria",
                "Paso 5: Passé con brazos en posición requerida (2 seg.)"
            ),
            commonErrors = listOf(
                ElementError("Oscilación lateral del tronco", ErrorSeverity.HIGH, "Practicar passé mirándose en espejo. Foco visual fijo en punto frente a ella.", 0.5f),
                ElementError("Pierna de passé sin llegar a 90°", ErrorSeverity.MEDIUM, "Estirar flexores de cadera. Practicar passé activo en tierra.", 0.3f),
                ElementError("Pie de apoyo sin elevación (sin relevé)", ErrorSeverity.MEDIUM, "Fortalecer tobillos con relevés en escalón.", 0.3f),
                ElementError("Brazos sin posición correcta", ErrorSeverity.LOW, "Practicar posición de brazos separadamente.", 0.2f)
            ),
            checklist = listOf(
                "Cuerpo alineado verticalmente sobre pierna de apoyo",
                "Rodilla de passé a altura de cadera (aprox. 90°)",
                "Punta del pie de passé tocando rodilla de apoyo",
                "Mirada fija al frente (punto estable)",
                "Brazos en posición correcta",
                "Equilibrio mantenido mínimo 2 segundos"
            ),
            iaVariables = listOf(
                "Desviación lateral del centro de masa",
                "Ángulo de elevación de rodilla en passé",
                "Oscilación del tronco",
                "Alineación vertical cadera-hombro"
            )
        ),
        Element(
            id = "n1_arabesca",
            name = "Arabesca",
            levelId = 1,
            apparatusId = "viga",
            objective = "Ejecutar arabesca con pierna libre a mínimo 45° con tronco erguido y equilibrio estable",
            prerequisites = listOf(
                "Flexibilidad de cadera posterior",
                "Fuerza de glúteo y espalda baja",
                "Equilibrio básico sobre una pierna"
            ),
            progressions = listOf(
                "Paso 1: Arabesca apoyada en barra (tierra)",
                "Paso 2: Arabesca libre en tierra con espejo",
                "Paso 3: Arabesca en viga baja",
                "Paso 4: Arabesca en viga con ángulo progresivo"
            ),
            commonErrors = listOf(
                ElementError("Tronco inclinado hacia adelante", ErrorSeverity.HIGH, "Trabajar arabesca con palo en la espalda. Fortalecer extensores de espalda.", 0.5f),
                ElementError("Pierna libre por debajo de 45°", ErrorSeverity.HIGH, "Ejercicios de movilidad de cadera posterior. Kicks al frente con pierna recta.", 0.5f),
                ElementError("Pie de la pierna libre sin punta", ErrorSeverity.MEDIUM, "Conciencia de extensión de tobillo. Practicar puntas en todas las posiciones.", 0.3f),
                ElementError("Pérdida de equilibrio lateral", ErrorSeverity.HIGH, "Más trabajo de passé y equilibrio básico previo.", 0.5f)
            ),
            checklist = listOf(
                "Tronco erguido (no inclinado al frente)",
                "Pierna libre elevada mínimo 45°",
                "Pierna de apoyo extendida",
                "Pies en punta en ambas piernas",
                "Mirada al frente",
                "Mantenida 2 segundos sin pérdida de equilibrio"
            ),
            iaVariables = listOf(
                "Ángulo de pierna libre respecto a horizontal",
                "Inclinación del tronco (hacia adelante/atrás)",
                "Extensión de pierna de apoyo",
                "Oscilación lateral"
            )
        )
    )

    private fun getLevel1SueloElements(): List<Element> = listOf(
        Element(
            id = "n1_inversion_lateral",
            name = "Inversión lateral (Vuelta de carro / Cartwheel)",
            levelId = 1,
            apparatusId = "suelo",
            objective = "Ejecutar inversión lateral con línea recta, piernas extendidas y manos en línea",
            prerequisites = listOf(
                "Soporte en manos (apoyo de manos mínimo 3 seg.)",
                "Flexibilidad de hombros básica",
                "Conciencia de línea corporal invertida"
            ),
            progressions = listOf(
                "Paso 1: Volcado lateral desde posición de cuclillas (asistido)",
                "Paso 2: Vuelta de carro en línea marcada en el piso",
                "Paso 3: Vuelta de carro libre con atención a piernas",
                "Paso 4: Vuelta de carro con piernas totalmente extendidas",
                "Paso 5: Ritmo continuo (2 seguidas)",
                "Paso 6: Integración a rutina"
            ),
            commonErrors = listOf(
                ElementError("Piernas flexionadas durante la inversión", ErrorSeverity.HIGH, "Practicar extensión de piernas en posición de apoyo contra pared. Saltos con piernas juntas previos.", 0.5f),
                ElementError("Línea no recta (desviación lateral)", ErrorSeverity.HIGH, "Practicar sobre línea marcada en el suelo. Usar cuerdas como guías laterales.", 0.5f),
                ElementError("Brazos sin extensión completa", ErrorSeverity.MEDIUM, "Fortalecer hombros con apoyos en paralelas. Verificar extensión en espejo.", 0.3f),
                ElementError("Paso de manos no en secuencia (ambas al mismo tiempo)", ErrorSeverity.HIGH, "Paso lento guiado por entrenador: mano-mano-pie-pie.", 0.5f)
            ),
            checklist = listOf(
                "Ejecución sobre línea recta (desviación < 20 cm)",
                "Piernas extendidas durante fase aérea",
                "Secuencia correcta: mano-mano-pie-pie",
                "Brazos extendidos en todo momento",
                "Llegada con postura erguida"
            ),
            iaVariables = listOf(
                "Alineación lateral (desviación respecto a línea de referencia)",
                "Ángulo de extensión de rodillas durante inversión",
                "Extensión de brazos en fase de apoyo",
                "Separación entre piernas en máxima apertura"
            )
        ),
        Element(
            id = "n1_rodada_atras",
            name = "Rodada atrás agrupada",
            levelId = 1,
            apparatusId = "suelo",
            objective = "Ejecutar rodada atrás con agrupación compacta y extensión de brazos al empujar",
            prerequisites = listOf(
                "Movilidad cervical adecuada",
                "Comprensión de la posición agrupada",
                "Fuerza básica de brazos para empuje"
            ),
            progressions = listOf(
                "Paso 1: Agrupación en el piso (rodando adelante-atrás)",
                "Paso 2: Rodada atrás en plano inclinado",
                "Paso 3: Rodada atrás con asistencia en cadera",
                "Paso 4: Rodada atrás independiente",
                "Paso 5: Llegar a posición de cuclillas o extendida"
            ),
            commonErrors = listOf(
                ElementError("Agrupación suelta (rodillas lejos del pecho)", ErrorSeverity.HIGH, "Practicar agrupación abdominal compacta. Marcar rodillas con cinta a tocar el pecho.", 0.5f),
                ElementError("No empujar con los brazos al pasar la cabeza", ErrorSeverity.HIGH, "Ejercitar empuje de brazos en posición invertida sobre rodillo.", 0.5f),
                ElementError("Inclinación lateral durante la rotación", ErrorSeverity.MEDIUM, "Practicar sobre línea central. Entrenador guía caderas.", 0.3f)
            ),
            checklist = listOf(
                "Inicio en posición de cuclillas con barbilla al pecho",
                "Agrupación compacta durante toda la rotación",
                "Empuje de brazos al pasar la cabeza",
                "Rotación en línea recta (sin desviación lateral)",
                "Final en posición de cuclillas controlada"
            ),
            iaVariables = listOf(
                "Compacidad de la agrupación (ángulo rodilla-cadera)",
                "Extensión de brazos en empuje",
                "Desviación lateral durante rotación",
                "Continuidad de la rotación (sin pausas)"
            )
        ),
        Element(
            id = "n1_salto_extendido_suelo",
            name = "Salto extendido (Straight jump)",
            levelId = 1,
            apparatusId = "suelo",
            objective = "Ejecutar salto vertical con cuerpo completamente extendido, piernas juntas y brazos coordinados",
            prerequisites = listOf(
                "Capacidad de salto vertical básico",
                "Conciencia de extensión corporal",
                "Coordinación de brazos"
            ),
            progressions = listOf(
                "Paso 1: Saltos en trampolín con cuerpo extendido",
                "Paso 2: Salto extendido en suelo con énfasis en altura",
                "Paso 3: Coordinación de brazos (arriba en despegue)",
                "Paso 4: Salto desde chassé o paso"
            ),
            commonErrors = listOf(
                ElementError("Piernas separadas en el aire", ErrorSeverity.HIGH, "Practicar con banda elástica en tobillos. Conciencia consciente de juntar pies.", 0.5f),
                ElementError("Rodillas flexionadas en fase aérea", ErrorSeverity.HIGH, "Trabajo de extensión en barras y trampolín. Hollow body jumps.", 0.5f),
                ElementError("Altura insuficiente", ErrorSeverity.MEDIUM, "Trabajo de potencia: sentadillas, skipping, saltos en cajón.", 0.3f),
                ElementError("Brazos no coordinados", ErrorSeverity.LOW, "Practicar coordinación sin salto primero.", 0.2f)
            ),
            checklist = listOf(
                "Despegue con ambos pies simultáneamente",
                "Cuerpo completamente extendido en fase aérea",
                "Piernas y tobillos juntos",
                "Brazos en posición correcta arriba",
                "Aterrizaje equilibrado en demi-plié"
            ),
            iaVariables = listOf(
                "Altura del salto",
                "Separación entre piernas en fase aérea",
                "Flexión de rodillas en fase aérea",
                "Alineación corporal vertical"
            )
        )
    )

    // ── NIVEL 2 ──────────────────────────────────────────────────────────────

    private fun getLevel2Apparatuses(): List<Apparatus> = listOf(
        Apparatus(
            id = "salto",
            name = "Salto",
            icon = "🤸",
            elements = getLevel2SaltoElements()
        ),
        Apparatus(
            id = "barras",
            name = "Barras",
            icon = "🏋️",
            elements = getLevel2BarrasElements()
        ),
        Apparatus(
            id = "viga",
            name = "Viga",
            icon = "🎯",
            elements = getLevel2VigaElements()
        ),
        Apparatus(
            id = "suelo",
            name = "Suelo",
            icon = "⭐",
            elements = getLevel2SueloElements()
        )
    )

    private fun getLevel2SaltoElements(): List<Element> = listOf(
        Element(
            id = "n2_carrera_acelerada",
            name = "Carrera acelerada al botador",
            levelId = 2,
            apparatusId = "salto",
            objective = "Ejecutar carrera con aceleración progresiva, contacto del botador con hombros abiertos y bloqueo fuerte de brazos",
            prerequisites = listOf(
                "Dominio de salto extendido de Nivel 1",
                "Coordinación de carrera sin zigzag",
                "Conciencia de impulso de brazos"
            ),
            progressions = listOf(
                "Paso 1: Carrera de aceleración sobre línea (sin salto)",
                "Paso 2: Contacto del botador con pie dominante - pausa",
                "Paso 3: Contacto + impulso de brazos al frente",
                "Paso 4: Carrera completa al botador con bloqueo",
                "Paso 5: Parada de manos a caída extendida completa"
            ),
            commonErrors = listOf(
                ElementError("Ritmo de carrera irregular", ErrorSeverity.HIGH, "Practicar carrera con conteos rítmicos. Marcar pasos en el suelo.", 0.5f),
                ElementError("Contacto del botador sin control (no en punto marcado)", ErrorSeverity.HIGH, "Practicar carrera al botador estático sin saltar (x10).", 0.5f),
                ElementError("Hombros cerrados en el bloqueo", ErrorSeverity.HIGH, "Ejercicios de apertura de hombros. Bloqueo contra pared.", 0.5f),
                ElementError("Brazos sin bloqueo (codos flexionados)", ErrorSeverity.HIGH, "Practicar bloqueo de brazos en suelo (posición de parada de manos).", 0.5f),
                ElementError("Pérdida de forma en descenso", ErrorSeverity.MEDIUM, "Caída controlada a colchoneta con cuerpo recto asistido.", 0.3f)
            ),
            checklist = listOf(
                "Carrera con aceleración progresiva (no plana)",
                "Contacto de botador en punto marcado con pie/ambos pies",
                "Hombros abiertos en el despegue",
                "Bloqueo fuerte de brazos (codos extendidos)",
                "Cuerpo recto desde el apoyo hasta la caída",
                "Recepción segura y controlada"
            ),
            iaVariables = listOf(
                "Ritmo de aceleración de carrera",
                "Ángulo de hombros en despegue del botador",
                "Extensión de codos en bloqueo",
                "Alineación corporal durante descenso",
                "Verticalidad de parada de manos"
            )
        )
    )

    private fun getLevel2BarrasElements(): List<Element> = listOf(
        Element(
            id = "n2_balanceo_kip",
            name = "Balanceo de kip y regreso",
            levelId = 2,
            apparatusId = "barras",
            objective = "Ejecutar balanceo hacia adelante y atrás con piernas extendidas y cadera extendida al final del balanceo",
            prerequisites = listOf(
                "Dominio de pullover de Nivel 1",
                "Fuerza de hombros en colgado",
                "Comprensión de la dinámica de balanceo"
            ),
            progressions = listOf(
                "Paso 1: Balanceo libre en colgado (2 ciclos)",
                "Paso 2: Balanceo con piernas extendidas conscientemente",
                "Paso 3: Extensión de cadera al final del balanceo",
                "Paso 4: Kip timing: jalón de caderas al bajar",
                "Paso 5: Kip completo a apoyo frontal"
            ),
            commonErrors = listOf(
                ElementError("Piernas flexionadas durante balanceo", ErrorSeverity.HIGH, "Practicar colgado con piernas extendidas estático. Hollow holds.", 0.5f),
                ElementError("Cadera no extendida al final del balanceo", ErrorSeverity.HIGH, "Trabajo de extensión de cadera: planchas en posición de arco, elevaciones de cadera.", 0.5f),
                ElementError("Despegue con un solo pie", ErrorSeverity.MEDIUM, "Practicar despegue con ambos pies en trampolín.", 0.3f),
                ElementError("Ritmo incorrecto en el kip", ErrorSeverity.MEDIUM, "Marcar el momento exacto del jalón con conteos.", 0.3f)
            ),
            checklist = listOf(
                "Despegue con ambos pies simultáneamente",
                "Piernas extendidas durante todo el balanceo",
                "Cadera extendida al final de cada balanceo",
                "Apoyo con brazos rectos",
                "Control del segundo impulso"
            ),
            iaVariables = listOf(
                "Extensión de rodillas durante balanceo",
                "Ángulo de cadera al final del balanceo",
                "Amplitud del balanceo",
                "Sincronía de ambas piernas",
                "Extensión de brazos en apoyo"
            )
        )
    )

    private fun getLevel2VigaElements(): List<Element> = listOf(
        Element(
            id = "n2_medio_giro_pivote",
            name = "Medio giro pivote (180°)",
            levelId = 2,
            apparatusId = "viga",
            objective = "Ejecutar medio giro sobre la viga con eje vertical estable y sin pérdida de dirección",
            prerequisites = listOf(
                "Equilibrio estable en la viga",
                "Comprensión del eje de giro",
                "Fuerza de tobillo para pivotear"
            ),
            progressions = listOf(
                "Paso 1: Medio giro en tierra (en un punto marcado)",
                "Paso 2: Medio giro en viga baja con asistencia",
                "Paso 3: Medio giro en viga con referencia visual",
                "Paso 4: Medio giro independiente en viga reglamentaria"
            ),
            commonErrors = listOf(
                ElementError("Oscilación del tronco durante el giro", ErrorSeverity.HIGH, "Fortalecer core. Practicar giro con brazos pegados al cuerpo.", 0.5f),
                ElementError("Pérdida de dirección (salirse de la viga)", ErrorSeverity.HIGH, "Practicar en viga baja. Entrenador guía el giro.", 0.5f),
                ElementError("Giro incompleto (menos de 180°)", ErrorSeverity.MEDIUM, "Usar marcas visuales de referencia delante y detrás.", 0.3f),
                ElementError("Bajan los brazos durante el giro", ErrorSeverity.LOW, "Practicar posición de brazos separadamente.", 0.2f)
            ),
            checklist = listOf(
                "Eje vertical limpio durante todo el giro",
                "Giro completo a 180° (frente queda hacia atrás)",
                "Sin oscilación lateral del tronco",
                "Brazos en posición correcta",
                "Aterrizaje de pie firme al completar"
            ),
            iaVariables = listOf(
                "Ángulo de rotación completado",
                "Oscilación del tronco (desviación lateral)",
                "Estabilidad post-giro",
                "Eje vertical (desviación de la vertical)"
            )
        )
    )

    private fun getLevel2SueloElements(): List<Element> = listOf(
        Element(
            id = "n2_salto_leap_split",
            name = "Salto leap split",
            levelId = 2,
            apparatusId = "suelo",
            objective = "Ejecutar salto leap con separación de piernas mínima de 120°, ambas piernas extendidas",
            prerequisites = listOf(
                "Flexibilidad: split al frente mínimo 90°",
                "Fuerza de despegue en una pierna",
                "Coordinación de salto desde chassé"
            ),
            progressions = listOf(
                "Paso 1: Split estático al frente (medir ángulo)",
                "Paso 2: Leap bajo desde un paso (sin vuelo alto)",
                "Paso 3: Leap desde chassé con altura progresiva",
                "Paso 4: Enfocarse en extensión de ambas piernas",
                "Paso 5: Leap completo con máximo split"
            ),
            commonErrors = listOf(
                ElementError("Split insuficiente (menor a 120°)", ErrorSeverity.HIGH, "Trabajo diario de flexibilidad: split estático y activo. Elevaciones de pierna.", 0.5f),
                ElementError("Pierna trasera flexionada", ErrorSeverity.HIGH, "Conciencia de extensión de la pierna trasera. Practicar con banda.", 0.5f),
                ElementError("Pierna delantera flexionada", ErrorSeverity.HIGH, "Enfatizar extensión de rodilla delantera en cada repetición.", 0.5f),
                ElementError("Altura insuficiente del salto", ErrorSeverity.MEDIUM, "Trabajo de potencia: saltos pliométricos, skipping.", 0.3f),
                ElementError("Brazos sin posición correcta", ErrorSeverity.LOW, "Practicar coordinación de brazos por separado.", 0.2f)
            ),
            checklist = listOf(
                "Despegue desde chassé con potencia",
                "Separación de piernas mínimo 120°",
                "Ambas piernas completamente extendidas",
                "Tronco erguido en el aire",
                "Brazos en posición correcta",
                "Aterrizaje controlado en demi-plié"
            ),
            iaVariables = listOf(
                "Ángulo de separación entre piernas en punto máximo",
                "Extensión de rodilla delantera (ángulo)",
                "Extensión de rodilla trasera (ángulo)",
                "Altura del salto",
                "Inclinación del tronco"
            )
        ),
        Element(
            id = "n2_rodada_atras_lagartija",
            name = "Rodada atrás a lagartija (Pike stand)",
            levelId = 2,
            apparatusId = "suelo",
            objective = "Ejecutar rodada atrás llegando a posición de lagartija con piernas extendidas",
            prerequisites = listOf(
                "Dominio de rodada atrás agrupada (Nivel 1)",
                "Flexibilidad de espalda",
                "Fuerza de hombros para extensión"
            ),
            progressions = listOf(
                "Paso 1: Rodada atrás agrupada con extensión final",
                "Paso 2: Practicar posición de lagartija (pike) aislada",
                "Paso 3: Rodada atrás llegando a lagartija asistida",
                "Paso 4: Rodada atrás a lagartija independiente"
            ),
            commonErrors = listOf(
                ElementError("No llegar a posición de lagartija (piernas no extendidas)", ErrorSeverity.HIGH, "Practicar extensión de piernas en la fase final. Trabajo de flexibilidad de isquiotibiales.", 0.5f),
                ElementError("Brazos que no empujan correctamente", ErrorSeverity.HIGH, "Fortalecer empuje de brazos. Practicar en plano inclinado.", 0.5f),
                ElementError("Rotación lateral durante rodada", ErrorSeverity.MEDIUM, "Practicar sobre línea marcada.", 0.3f)
            ),
            checklist = listOf(
                "Inicio en posición de cuclillas",
                "Agrupación compacta al inicio",
                "Empuje fuerte de brazos",
                "Llegada a posición de lagartija con piernas extendidas",
                "Posición final: cuerpo en ángulo con manos en suelo"
            ),
            iaVariables = listOf(
                "Ángulo de extensión de piernas en posición final",
                "Extensión de rodillas en pike",
                "Alineación durante rotación"
            )
        )
    )

    fun getElementById(elementId: String): Element? {
        return getAllLevels().flatMap { it.apparatuses }.flatMap { it.elements }.find { it.id == elementId }
    }

    fun getApparatusName(apparatusId: String): String = when (apparatusId) {
        "salto" -> "Salto"
        "barras" -> "Barras"
        "viga" -> "Viga"
        "suelo" -> "Suelo"
        else -> apparatusId
    }
}
