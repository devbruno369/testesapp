package com.compulsorycoach.ai.data.repository

import com.compulsorycoach.ai.data.database.dao.EvaluationDao
import com.compulsorycoach.ai.data.database.entities.EvaluationEntity
import com.compulsorycoach.ai.data.database.entities.EvaluationErrorEntity
import com.compulsorycoach.ai.data.models.AnalysisResult
import com.compulsorycoach.ai.data.models.HistoryEntry
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.map
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class EvaluationRepository @Inject constructor(
    private val dao: EvaluationDao
) {
    suspend fun saveEvaluation(result: AnalysisResult, videoUri: String, elementName: String, apparatusName: String): Long {
        val evalEntity = EvaluationEntity(
            elementId = result.elementId,
            elementName = elementName,
            levelId = result.levelId,
            apparatusId = result.apparatusId,
            apparatusName = apparatusName,
            estimatedScore = result.estimatedScore,
            summary = result.summary,
            videoUri = videoUri,
            timestamp = result.timestamp
        )
        val id = dao.insertEvaluation(evalEntity)

        val errorEntities = result.detectedErrors.mapIndexed { index, error ->
            EvaluationErrorEntity(
                evaluationId = id,
                description = error.description,
                severity = error.severity.name,
                correction = error.correction,
                potentialScoreGain = error.potentialScoreGain,
                orderIndex = index
            )
        }
        dao.insertErrors(errorEntities)
        return id
    }

    fun getRecentHistory(limit: Int = 10): Flow<List<HistoryEntry>> =
        dao.getRecentEvaluations(limit).map { list ->
            list.map { entity ->
                HistoryEntry(
                    id = entity.id,
                    elementId = entity.elementId,
                    elementName = entity.elementName,
                    apparatusName = entity.apparatusName,
                    levelId = entity.levelId,
                    score = entity.estimatedScore,
                    timestamp = entity.timestamp,
                    errorCount = 0
                )
            }
        }

    fun getHistoryByElement(elementId: String): Flow<List<HistoryEntry>> =
        dao.getEvaluationsByElement(elementId).map { list ->
            list.map { entity ->
                HistoryEntry(
                    id = entity.id,
                    elementId = entity.elementId,
                    elementName = entity.elementName,
                    apparatusName = entity.apparatusName,
                    levelId = entity.levelId,
                    score = entity.estimatedScore,
                    timestamp = entity.timestamp,
                    errorCount = 0
                )
            }
        }
}
