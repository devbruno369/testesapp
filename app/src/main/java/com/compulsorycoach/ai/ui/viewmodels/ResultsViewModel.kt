package com.compulsorycoach.ai.ui.viewmodels

import androidx.lifecycle.SavedStateHandle
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.compulsorycoach.ai.data.content.GymnasticsContent
import com.compulsorycoach.ai.data.database.dao.EvaluationDao
import com.compulsorycoach.ai.data.models.AnalysisResult
import com.compulsorycoach.ai.data.models.AnalysisResultCache
import com.compulsorycoach.ai.data.models.DetectedError
import com.compulsorycoach.ai.data.models.ErrorSeverity
import com.compulsorycoach.ai.data.models.PracticeExercise
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import javax.inject.Inject

@HiltViewModel
class ResultsViewModel @Inject constructor(
    private val resultCache: AnalysisResultCache,
    private val dao: EvaluationDao,
    savedStateHandle: SavedStateHandle
) : ViewModel() {

    val evaluationId: Long = checkNotNull(savedStateHandle["evaluationId"])

    private val _result = MutableStateFlow<AnalysisResult?>(null)
    val result: StateFlow<AnalysisResult?> = _result.asStateFlow()

    init {
        if (resultCache.currentEvaluationId == evaluationId && resultCache.currentResult != null) {
            _result.value = resultCache.currentResult
        } else {
            viewModelScope.launch { loadFromDatabase() }
        }
    }

    private suspend fun loadFromDatabase() {
        val entity = dao.getEvaluationById(evaluationId) ?: return
        val errorEntities = dao.getErrorsForEvaluation(evaluationId)
        val element = GymnasticsContent.getElementById(entity.elementId)

        val detectedErrors = errorEntities.map { errorEntity ->
            val matchingError = element?.commonErrors?.find { it.description == errorEntity.description }
            DetectedError(
                description = errorEntity.description,
                severity = ErrorSeverity.valueOf(errorEntity.severity),
                correction = errorEntity.correction,
                potentialScoreGain = errorEntity.potentialScoreGain,
                practiceExercises = matchingError?.let { err ->
                    listOf(
                        PracticeExercise(
                            name = "Ejercicio de corrección",
                            description = err.correction,
                            sets = 3,
                            reps = "10 repeticiones",
                            targetCorrection = err.description
                        )
                    )
                } ?: emptyList()
            )
        }

        _result.value = AnalysisResult(
            elementId = entity.elementId,
            levelId = entity.levelId,
            apparatusId = entity.apparatusId,
            estimatedScore = entity.estimatedScore,
            summary = entity.summary,
            detectedErrors = detectedErrors,
            poseFrames = emptyList(),
            timestamp = entity.timestamp
        )
    }
}
