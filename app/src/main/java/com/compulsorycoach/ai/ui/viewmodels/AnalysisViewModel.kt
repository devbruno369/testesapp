package com.compulsorycoach.ai.ui.viewmodels

import android.content.Context
import android.net.Uri
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.compulsorycoach.ai.ai.FeedbackGenerator
import com.compulsorycoach.ai.ai.PoseAnalyzer
import com.compulsorycoach.ai.ai.ScoringEngine
import com.compulsorycoach.ai.data.content.GymnasticsContent
import com.compulsorycoach.ai.data.models.AnalysisResult
import com.compulsorycoach.ai.data.models.AnalysisResultCache
import com.compulsorycoach.ai.data.models.AnalysisState
import com.compulsorycoach.ai.data.models.Element
import com.compulsorycoach.ai.data.repository.EvaluationRepository
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import javax.inject.Inject

@HiltViewModel
class AnalysisViewModel @Inject constructor(
    private val poseAnalyzer: PoseAnalyzer,
    private val scoringEngine: ScoringEngine,
    private val feedbackGenerator: FeedbackGenerator,
    private val repository: EvaluationRepository,
    private val context: Context,
    private val resultCache: AnalysisResultCache
) : ViewModel() {

    private val _analysisState = MutableStateFlow<AnalysisState>(AnalysisState.Idle)
    val analysisState: StateFlow<AnalysisState> = _analysisState.asStateFlow()

    private val _selectedElement = MutableStateFlow<Element?>(null)
    val selectedElement: StateFlow<Element?> = _selectedElement.asStateFlow()

    private val _selectedVideoUri = MutableStateFlow<Uri?>(null)
    val selectedVideoUri: StateFlow<Uri?> = _selectedVideoUri.asStateFlow()

    private val _evaluationId = MutableStateFlow<Long>(-1L)
    val evaluationId: StateFlow<Long> = _evaluationId.asStateFlow()

    fun selectElement(elementId: String) {
        _selectedElement.value = GymnasticsContent.getElementById(elementId)
    }

    fun onVideoSelected(uri: Uri) {
        _selectedVideoUri.value = uri
        _analysisState.value = AnalysisState.VideoSelected(uri.toString())
    }

    fun startAnalysis() {
        val uri = _selectedVideoUri.value ?: return
        val element = _selectedElement.value ?: return

        viewModelScope.launch {
            try {
                _analysisState.value = AnalysisState.Analyzing(0f, "Iniciando análisis de IA...")

                val isModelAvailable = poseAnalyzer.initialize()
                if (!isModelAvailable) {
                    _analysisState.value = AnalysisState.Analyzing(0.1f, "Usando motor de análisis de reglas...")
                }

                val frames = poseAnalyzer.analyzeVideo(uri) { progress, phase ->
                    _analysisState.value = AnalysisState.Analyzing(progress, phase)
                }

                _analysisState.value = AnalysisState.Analyzing(0.9f, "Calculando puntuación y correcciones...")

                val (score, errors) = scoringEngine.evaluate(
                    elementId = element.id,
                    levelId = element.levelId,
                    apparatusId = element.apparatusId,
                    frames = frames
                )

                val summary = feedbackGenerator.generateSummary(score, errors, element.name)

                val result = AnalysisResult(
                    elementId = element.id,
                    levelId = element.levelId,
                    apparatusId = element.apparatusId,
                    estimatedScore = score,
                    summary = summary,
                    detectedErrors = errors,
                    poseFrames = frames
                )

                val apparatusName = GymnasticsContent.getApparatusName(element.apparatusId)
                val savedId = repository.saveEvaluation(result, uri.toString(), element.name, apparatusName)

                resultCache.currentResult = result
                resultCache.currentEvaluationId = savedId
                _evaluationId.value = savedId

                _analysisState.value = AnalysisState.Completed(result)
            } catch (e: Exception) {
                _analysisState.value = AnalysisState.Error("Error durante el análisis: ${e.localizedMessage ?: "Error desconocido"}")
            }
        }
    }

    fun resetAnalysis() {
        _analysisState.value = AnalysisState.Idle
        _selectedVideoUri.value = null
    }

    override fun onCleared() {
        super.onCleared()
        poseAnalyzer.close()
    }
}
