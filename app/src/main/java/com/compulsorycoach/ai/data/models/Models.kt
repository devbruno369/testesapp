package com.compulsorycoach.ai.data.models

data class Level(
    val id: Int,
    val name: String,
    val description: String,
    val isUnlocked: Boolean,
    val apparatuses: List<Apparatus>
)

data class Apparatus(
    val id: String,
    val name: String,
    val icon: String,
    val elements: List<Element>
)

data class Element(
    val id: String,
    val name: String,
    val levelId: Int,
    val apparatusId: String,
    val objective: String,
    val prerequisites: List<String>,
    val progressions: List<String>,
    val commonErrors: List<ElementError>,
    val checklist: List<String>,
    val iaVariables: List<String>
)

data class ElementError(
    val description: String,
    val severity: ErrorSeverity,
    val correction: String,
    val scoreImpact: Float
)

enum class ErrorSeverity { HIGH, MEDIUM, LOW }

data class AnalysisResult(
    val elementId: String,
    val levelId: Int,
    val apparatusId: String,
    val estimatedScore: Float,
    val summary: String,
    val detectedErrors: List<DetectedError>,
    val poseFrames: List<PoseFrame>,
    val timestamp: Long = System.currentTimeMillis()
)

data class DetectedError(
    val description: String,
    val severity: ErrorSeverity,
    val correction: String,
    val potentialScoreGain: Float,
    val practiceExercises: List<PracticeExercise>
)

data class PracticeExercise(
    val name: String,
    val description: String,
    val sets: Int,
    val reps: String,
    val targetCorrection: String
)

data class PoseFrame(
    val frameIndex: Int,
    val timestampMs: Long,
    val landmarks: List<PoseLandmark>,
    val keyAngles: Map<String, Float>
)

data class PoseLandmark(
    val index: Int,
    val x: Float,
    val y: Float,
    val z: Float,
    val visibility: Float
)

data class HistoryEntry(
    val id: Long,
    val elementId: String,
    val elementName: String,
    val apparatusName: String,
    val levelId: Int,
    val score: Float,
    val timestamp: Long,
    val errorCount: Int
)

sealed class AnalysisState {
    object Idle : AnalysisState()
    object SelectingVideo : AnalysisState()
    data class VideoSelected(val videoUri: String) : AnalysisState()
    data class Analyzing(val progress: Float, val phase: String) : AnalysisState()
    data class Completed(val result: AnalysisResult) : AnalysisState()
    data class Error(val message: String) : AnalysisState()
}
