package com.compulsorycoach.ai.ai

import com.compulsorycoach.ai.data.models.*
import javax.inject.Inject
import javax.inject.Singleton
import kotlin.math.abs
import kotlin.math.min

@Singleton
class ScoringEngine @Inject constructor() {

    fun evaluate(
        elementId: String,
        levelId: Int,
        apparatusId: String,
        frames: List<PoseFrame>
    ): Pair<Float, List<DetectedError>> {

        val errors = when {
            elementId.startsWith("n1_salto") -> evaluateVault(frames, 1)
            elementId.startsWith("n2_salto") -> evaluateVault(frames, 2)
            elementId.startsWith("n1_") && apparatusId == "barras" -> evaluateBars(frames, 1)
            elementId.startsWith("n2_") && apparatusId == "barras" -> evaluateBars(frames, 2)
            elementId.startsWith("n1_") && apparatusId == "viga" -> evaluateBeam(frames, 1)
            elementId.startsWith("n2_") && apparatusId == "viga" -> evaluateBeam(frames, 2)
            elementId.startsWith("n1_") && apparatusId == "suelo" -> evaluateFloor(frames, 1)
            elementId.startsWith("n2_") && apparatusId == "suelo" -> evaluateFloor(frames, 2)
            else -> evaluateGeneric(frames)
        }

        val totalDeduction = errors.sumOf { it.potentialScoreGain.toDouble() }.toFloat()
        val score = (10f - totalDeduction).coerceIn(0f, 10f)

        return Pair(score, errors)
    }

    private fun evaluateVault(frames: List<PoseFrame>, level: Int): List<DetectedError> {
        val errors = mutableListOf<DetectedError>()
        if (frames.isEmpty()) return getDefaultVaultFeedback(level)

        val avgKneeAngle = frames.mapNotNull { it.keyAngles["left_knee"] }.average().toFloat()
        val avgLegSep = frames.mapNotNull { it.keyAngles["leg_separation"] }.average().toFloat()
        val avgShoulderAngle = frames.mapNotNull { it.keyAngles["left_shoulder"] }.average().toFloat()
        val avgBodyVertical = frames.mapNotNull { it.keyAngles["body_vertical"] }.average().toFloat()

        // Check knee extension (ideal > 160°)
        if (avgKneeAngle < 155f) {
            val deduction = if (avgKneeAngle < 140f) 0.5f else 0.3f
            errors.add(DetectedError(
                description = "Rodillas flexionadas durante la fase aérea (${avgKneeAngle.toInt()}°)",
                severity = if (deduction >= 0.5f) ErrorSeverity.HIGH else ErrorSeverity.MEDIUM,
                correction = "Practicar hollow body jumps y saltos con énfasis en extensión total de piernas. El objetivo es mantener las rodillas a 180°.",
                potentialScoreGain = deduction,
                practiceExercises = listOf(
                    PracticeExercise("Hollow body jumps", "Saltar en posición extendida sin flexionar rodillas", 3, "10 reps", "Extensión de rodillas"),
                    PracticeExercise("Sentado a extendido", "Desde sentado en el suelo, extender piernas rápidamente (imitando fase aérea)", 3, "15 reps", "Conciencia de extensión")
                )
            ))
        }

        // Check leg separation (ideal < 15°)
        if (avgLegSep > 20f) {
            val deduction = if (avgLegSep > 35f) 0.5f else 0.3f
            errors.add(DetectedError(
                description = "Piernas separadas en el aire (${avgLegSep.toInt()}° de apertura)",
                severity = if (deduction >= 0.5f) ErrorSeverity.HIGH else ErrorSeverity.MEDIUM,
                correction = "Usar banda elástica entre tobillos durante práctica. Conscientemente juntar rodillas y tobillos en el despegue.",
                potentialScoreGain = deduction,
                practiceExercises = listOf(
                    PracticeExercise("Saltos con pelota entre rodillas", "Saltar sosteniendo pelota pequeña entre rodillas sin dejarla caer", 3, "10 reps", "Piernas juntas"),
                    PracticeExercise("Saltos con banda en tobillos", "Colocar banda elástica ligera entre tobillos y practicar saltos extendidos", 3, "8 reps", "Conciencia de tobillos")
                )
            ))
        }

        // Check shoulder opening
        if (avgShoulderAngle < 160f && level >= 1) {
            errors.add(DetectedError(
                description = "Hombros sin apertura completa en el bloqueo (${avgShoulderAngle.toInt()}°)",
                severity = ErrorSeverity.HIGH,
                correction = "Trabajar apertura de hombros con palo. Practicar bloqueo de brazos contra pared. Los hombros deben estar completamente abiertos (180°) en el momento del bloqueo.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Apertura de hombros con palo", "Sostener palo detrás y elevar sobre la cabeza 20 veces", 3, "20 reps", "Apertura de hombros"),
                    PracticeExercise("Bloqueo contra pared", "En posición de parada de manos contra pared, empujar activamente hombros", 3, "30 seg", "Activación de hombros")
                )
            ))
        }

        // Check body alignment
        if (avgBodyVertical > 10f) {
            errors.add(DetectedError(
                description = "Desalineación corporal en el vuelo (${avgBodyVertical.toInt()}° de desviación)",
                severity = ErrorSeverity.MEDIUM,
                correction = "Practicar planchas corporales en el suelo. La línea del cuerpo debe ser perfectamente recta desde pies hasta hombros durante el vuelo.",
                potentialScoreGain = 0.3f,
                practiceExercises = listOf(
                    PracticeExercise("Hollow body hold", "Posición corporal ahuecada en el suelo: espalda plana, brazos y piernas elevados", 3, "20 seg", "Alineación corporal"),
                    PracticeExercise("Caídas controladas en colchoneta", "Desde apoyo de manos, caer en posición extendida sobre colchoneta blanda", 5, "5 reps", "Forma en descenso")
                )
            ))
        }

        if (level == 2 && errors.isEmpty()) {
            errors.add(DetectedError(
                description = "Ritmo de carrera puede mejorar (aceleración progresiva requerida)",
                severity = ErrorSeverity.LOW,
                correction = "La carrera debe mostrar aceleración progresiva: pasos cortos rápidos al inicio, más largos y potentes al final.",
                potentialScoreGain = 0.1f,
                practiceExercises = listOf(
                    PracticeExercise("Carrera acelerada en marcas", "Colocar conos cada vez más separados y correr acelerando entre ellos", 5, "5 repeticiones", "Aceleración")
                )
            ))
        }

        return errors
    }

    private fun evaluateBars(frames: List<PoseFrame>, level: Int): List<DetectedError> {
        val errors = mutableListOf<DetectedError>()
        if (frames.isEmpty()) return getDefaultBarsFeedback(level)

        val avgKneeAngle = frames.mapNotNull { it.keyAngles["left_knee"] }.average().toFloat()
        val avgHipAngle = frames.mapNotNull { it.keyAngles["left_hip"] }.average().toFloat()
        val avgLegSep = frames.mapNotNull { it.keyAngles["leg_separation"] }.average().toFloat()

        if (avgKneeAngle < 160f) {
            errors.add(DetectedError(
                description = "Piernas sin extensión completa durante el balanceo (${avgKneeAngle.toInt()}°)",
                severity = ErrorSeverity.HIGH,
                correction = "Las piernas deben estar completamente extendidas durante todo el balanceo. Practicar colgado con piernas extendidas 30 segundos.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Colgado con piernas extendidas", "Colgarse de la barra y mantener piernas completamente extendidas", 3, "30 seg", "Extensión de piernas"),
                    PracticeExercise("L-hang", "Desde colgado, elevar piernas a 90° y mantener extendidas", 3, "10 seg", "Fuerza abdominal con extensión")
                )
            ))
        }

        if (avgLegSep > 15f) {
            errors.add(DetectedError(
                description = "Piernas separadas durante la ejecución (${avgLegSep.toInt()}° de apertura)",
                severity = ErrorSeverity.HIGH,
                correction = "Las piernas deben permanecer juntas en todo momento. Practicar con pelota entre rodillas.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Colgado con pelota entre rodillas", "Colgar de la barra con pelota pequeña entre rodillas, sin dejarla caer", 3, "15 seg", "Piernas juntas")
                )
            ))
        }

        if (avgHipAngle < 155f) {
            errors.add(DetectedError(
                description = "Cadera sin extensión al final del balanceo (${avgHipAngle.toInt()}°)",
                severity = if (level == 2) ErrorSeverity.HIGH else ErrorSeverity.MEDIUM,
                correction = "Al llegar al punto más alto del balanceo, extender completamente la cadera. Practicar extensión activa de cadera.",
                potentialScoreGain = if (level == 2) 0.5f else 0.3f,
                practiceExercises = listOf(
                    PracticeExercise("Extensión de cadera en colgado", "Desde colgado, impulsar caderas hacia adelante y arriba 10 veces", 3, "10 reps", "Extensión de cadera"),
                    PracticeExercise("Hip circles en suelo", "Tumbada boca abajo, elevar piernas rectas hacia arriba 10 veces", 3, "10 reps", "Fuerza de extensores de cadera")
                )
            ))
        }

        return errors.ifEmpty { getMinimalPositiveFeedback(level) }
    }

    private fun evaluateBeam(frames: List<PoseFrame>, level: Int): List<DetectedError> {
        val errors = mutableListOf<DetectedError>()
        if (frames.isEmpty()) return getDefaultBeamFeedback(level)

        val avgLegSep = frames.mapNotNull { it.keyAngles["leg_separation"] }.average().toFloat()
        val avgBodyVertical = frames.mapNotNull { it.keyAngles["body_vertical"] }.average().toFloat()
        val avgHipAngle = frames.mapNotNull { it.keyAngles["left_hip"] }.average().toFloat()

        if (avgBodyVertical > 8f) {
            errors.add(DetectedError(
                description = "Oscilación lateral del tronco (${avgBodyVertical.toInt()}° de desviación)",
                severity = ErrorSeverity.HIGH,
                correction = "Fijar la mirada en un punto fijo al frente. Activar el core antes de cada elemento. El tronco debe permanecer vertical en todo momento.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Caminar en línea con libro", "Caminar sobre línea en el suelo con libro en la cabeza", 3, "10 metros", "Estabilidad de tronco"),
                    PracticeExercise("Passé en viga baja", "Practicar passé en viga de 20cm de altura, 30 segundos cada lado", 3, "30 seg", "Equilibrio")
                )
            ))
        }

        if (avgHipAngle < 100f && avgHipAngle > 0f) {
            errors.add(DetectedError(
                description = "Inclinación del tronco hacia adelante durante el equilibrio",
                severity = ErrorSeverity.MEDIUM,
                correction = "Elevar el tronco antes de cada elemento. Los hombros deben estar directamente sobre la cadera.",
                potentialScoreGain = 0.3f,
                practiceExercises = listOf(
                    PracticeExercise("Postura en pared", "Pararse de espaldas a la pared, mantener postura 1 minuto", 5, "1 min", "Postura")
                )
            ))
        }

        if (level == 2 && avgLegSep > 15f) {
            errors.add(DetectedError(
                description = "Pérdida de dirección detectada en giro (${avgBodyVertical.toInt()}°)",
                severity = ErrorSeverity.HIGH,
                correction = "Practicar giro completo en viga baja con marca visual. El eje de giro debe ser perfectamente vertical.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Giro con referencia visual", "Practicar medio giro en tierra usando dos puntos de referencia visual", 5, "10 reps", "Orientación espacial")
                )
            ))
        }

        return errors.ifEmpty { getMinimalPositiveFeedback(level) }
    }

    private fun evaluateFloor(frames: List<PoseFrame>, level: Int): List<DetectedError> {
        val errors = mutableListOf<DetectedError>()
        if (frames.isEmpty()) return getDefaultFloorFeedback(level)

        val avgKneeAngle = frames.mapNotNull { it.keyAngles["left_knee"] }.average().toFloat()
        val avgLegSep = frames.mapNotNull { it.keyAngles["leg_separation"] }.average().toFloat()
        val avgHipAngle = frames.mapNotNull { it.keyAngles["left_hip"] }.average().toFloat()
        val avgBodyVertical = frames.mapNotNull { it.keyAngles["body_vertical"] }.average().toFloat()

        if (avgKneeAngle < 155f) {
            errors.add(DetectedError(
                description = "Pierna de apoyo flexionada durante inversiones/saltos (${avgKneeAngle.toInt()}°)",
                severity = ErrorSeverity.HIGH,
                correction = "La pierna de apoyo debe estar completamente extendida. Practicar extensión activa en cada despegue.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Relevés en escalón", "Pararse en borde de escalón, subir y bajar sobre los dedos del pie con pierna extendida", 3, "15 reps", "Extensión y fuerza de pierna"),
                    PracticeExercise("Saltos de puntillas", "Saltar sobre puntillas sin flexionar rodillas", 3, "10 reps", "Extensión de rodilla")
                )
            ))
        }

        if (avgBodyVertical > 12f) {
            errors.add(DetectedError(
                description = "Desalineación en inversiones (${avgBodyVertical.toInt()}° de desviación lateral)",
                severity = ErrorSeverity.HIGH,
                correction = "Practicar sobre línea marcada en el suelo. La inversión lateral debe seguir una línea perfectamente recta.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Inversión sobre línea", "Practicar vuelta de carro sobre línea marcada en el suelo (cinta adhesiva)", 5, "5 reps", "Alineación"),
                    PracticeExercise("Inversión entre cuerdas", "Colocar cuerdas paralelas a 40cm de distancia y practicar vuelta de carro entre ellas", 3, "5 reps", "Precisión de línea")
                )
            ))
        }

        if (level == 2 && avgLegSep < 80f) {
            errors.add(DetectedError(
                description = "Split insuficiente en salto leap (apertura ${avgLegSep.toInt()}°, objetivo mínimo 120°)",
                severity = ErrorSeverity.HIGH,
                correction = "La separación de piernas en el leap debe ser mínimo 120°. Trabajar flexibilidad diariamente: split estático y dinámico.",
                potentialScoreGain = 0.5f,
                practiceExercises = listOf(
                    PracticeExercise("Split estático diario", "Mantener split al frente derecho e izquierdo, 60 segundos cada uno", 1, "60 seg cada lado", "Flexibilidad"),
                    PracticeExercise("Elevaciones de pierna activa", "De pie, elevar pierna delantera con fuerza propia 20 veces cada lado", 3, "20 reps", "Flexibilidad activa"),
                    PracticeExercise("Leap bajo desde un paso", "Practicar leap sin altura, enfocándose en separación máxima de piernas", 5, "8 reps", "Técnica de split en leap")
                )
            ))
        }

        if (avgHipAngle < 150f && avgHipAngle > 60f) {
            errors.add(DetectedError(
                description = "Agrupación en rodadas puede ser más compacta",
                severity = ErrorSeverity.MEDIUM,
                correction = "En las rodadas, llevar las rodillas bien al pecho para agrupación compacta.",
                potentialScoreGain = 0.3f,
                practiceExercises = listOf(
                    PracticeExercise("Agrupación abdominal", "Desde posición tumbada, subir rodillas al pecho y mantener 3 segundos", 3, "15 reps", "Compacidad de agrupación")
                )
            ))
        }

        return errors.ifEmpty { getMinimalPositiveFeedback(level) }
    }

    private fun evaluateGeneric(frames: List<PoseFrame>): List<DetectedError> {
        return listOf(
            DetectedError(
                description = "Continuidad de la ejecución puede mejorar",
                severity = ErrorSeverity.LOW,
                correction = "Practicar el elemento completo sin pausas para mejorar la fluidez.",
                potentialScoreGain = 0.2f,
                practiceExercises = listOf(
                    PracticeExercise("Repetición fluida", "Ejecutar el elemento 5 veces seguidas sin detenerse", 3, "5 reps continuas", "Continuidad")
                )
            )
        )
    }

    // ── Default feedback when frames are unavailable ──────────────────────────

    private fun getDefaultVaultFeedback(level: Int) = listOf(
        DetectedError(
            description = "Evalúa la alineación hombros-cadera-pies durante el vuelo",
            severity = ErrorSeverity.MEDIUM,
            correction = "Mantener cuerpo completamente recto desde el bloqueo hasta el aterrizaje.",
            potentialScoreGain = 0.3f,
            practiceExercises = listOf(
                PracticeExercise("Hollow body hold", "Posición ahuecada en suelo: espalda plana, 20 segundos", 3, "20 seg", "Conciencia corporal")
            )
        ),
        DetectedError(
            description = "Verifica el control del aterrizaje (demi-plié)",
            severity = ErrorSeverity.MEDIUM,
            correction = "Aterrizar flexionando rodillas y caderas (demi-plié) para absorber el impacto sin pasos extra.",
            potentialScoreGain = 0.3f,
            practiceExercises = listOf(
                PracticeExercise("Aterrizajes desde cajón", "Caer de cajón pequeño en demi-plié controlado", 5, "8 reps", "Control de aterrizaje")
            )
        )
    )

    private fun getDefaultBarsFeedback(level: Int) = listOf(
        DetectedError(
            description = "Verifica la extensión de piernas durante el balanceo",
            severity = ErrorSeverity.HIGH,
            correction = "Las piernas deben estar 100% extendidas durante todo el balanceo. Este es el error más común.",
            potentialScoreGain = 0.5f,
            practiceExercises = listOf(
                PracticeExercise("L-hang en barra", "Colgar de la barra con piernas a 90° extendidas, 10 segundos", 3, "10 seg", "Extensión de piernas")
            )
        )
    )

    private fun getDefaultBeamFeedback(level: Int) = listOf(
        DetectedError(
            description = "Evalúa la estabilidad del tronco sobre la viga",
            severity = ErrorSeverity.HIGH,
            correction = "El tronco debe permanecer vertical y estable. Fijar la mirada en un punto fijo al frente.",
            potentialScoreGain = 0.5f,
            practiceExercises = listOf(
                PracticeExercise("Passé en línea en suelo", "Practicar passé sobre línea en el suelo con foco visual fijo", 3, "30 seg cada lado", "Equilibrio y foco")
            )
        )
    )

    private fun getDefaultFloorFeedback(level: Int) = listOf(
        DetectedError(
            description = "Verifica la alineación en las inversiones laterales",
            severity = ErrorSeverity.HIGH,
            correction = "La vuelta de carro debe seguir una línea perfectamente recta. Practicar sobre línea marcada.",
            potentialScoreGain = 0.5f,
            practiceExercises = listOf(
                PracticeExercise("Vuelta de carro en línea", "Marcar línea con cinta en el suelo y practicar vuelta de carro sobre ella", 3, "5 reps", "Alineación de inversión")
            )
        )
    )

    private fun getMinimalPositiveFeedback(level: Int) = listOf(
        DetectedError(
            description = "Mejorar continuidad y ritmo entre elementos",
            severity = ErrorSeverity.LOW,
            correction = "La rutina se ve bien técnicamente. Trabajar la continuidad entre elementos para mejorar el flujo y la nota.",
            potentialScoreGain = 0.1f,
            practiceExercises = listOf(
                PracticeExercise("Rutina completa sin pausas", "Ejecutar la rutina completa de corrido, enfocándose en no detenerse entre elementos", 3, "1 rutina completa", "Continuidad")
            )
        )
    )
}
