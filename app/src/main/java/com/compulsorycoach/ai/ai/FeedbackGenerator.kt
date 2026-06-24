package com.compulsorycoach.ai.ai

import com.compulsorycoach.ai.data.models.AnalysisResult
import com.compulsorycoach.ai.data.models.DetectedError
import com.compulsorycoach.ai.data.models.ErrorSeverity
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class FeedbackGenerator @Inject constructor() {

    fun generateSummary(score: Float, errors: List<DetectedError>, elementName: String): String {
        val highErrors = errors.count { it.severity == ErrorSeverity.HIGH }
        val mediumErrors = errors.count { it.severity == ErrorSeverity.MEDIUM }

        return when {
            score >= 9.0f -> "Excelente ejecución de $elementName. La técnica está muy bien desarrollada."
            score >= 8.0f -> "Buena ejecución de $elementName. Hay ${errors.size} punto(s) de mejora para llegar a excelente."
            score >= 7.0f -> "Ejecución aceptable de $elementName. Se detectaron $highErrors error(es) prioritario(s) a corregir."
            score >= 6.0f -> "Ejecución en desarrollo de $elementName. Corregir los $highErrors error(es) de alta prioridad mejorará la nota significativamente."
            score >= 5.0f -> "La técnica de $elementName necesita trabajo. Se detectaron múltiples errores: enfocarse primero en los de prioridad ALTA."
            else -> "El elemento $elementName está en etapa inicial. Revisar los fundamentos técnicos antes de avanzar."
        }
    }

    fun generatePriorityMessage(errors: List<DetectedError>): String {
        val highPriority = errors.filter { it.severity == ErrorSeverity.HIGH }
        if (highPriority.isEmpty()) return "Continuar perfeccionando los detalles técnicos."

        val firstError = highPriority.first()
        return "Prioridad: Corregir '${firstError.description.take(40)}...' porque ${getWhyFirstMessage(firstError)}"
    }

    private fun getWhyFirstMessage(error: DetectedError): String {
        return when {
            error.description.contains("piernas") || error.description.contains("rodillas") ->
                "afecta la forma de todo el elemento y la puntuación de cada juez."
            error.description.contains("hombros") ->
                "compromete la seguridad y la eficiencia del movimiento completo."
            error.description.contains("aterrizaje") || error.description.contains("recepción") ->
                "es el punto más visible para los jueces y el de mayor deducción."
            error.description.contains("alineación") || error.description.contains("tronco") ->
                "la línea corporal es el criterio principal de puntuación en este aparato."
            else -> "es el error con mayor impacto en la nota final."
        }
    }

    fun formatScoreLabel(score: Float): String = when {
        score >= 9.0f -> "Sobresaliente"
        score >= 8.0f -> "Bueno"
        score >= 7.0f -> "Aceptable"
        score >= 6.0f -> "En desarrollo"
        score >= 5.0f -> "Básico"
        else -> "Inicial"
    }

    fun getImprovementEstimate(errors: List<DetectedError>): String {
        val totalGain = errors.sumOf { it.potentialScoreGain.toDouble() }
        return if (totalGain >= 1.0) {
            "Con estas correcciones podrías ganar hasta +${String.format("%.1f", totalGain)} puntos"
        } else {
            "Con estas correcciones podrías ganar hasta +${String.format("%.1f", totalGain)} puntos"
        }
    }
}
