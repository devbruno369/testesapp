package com.compulsorycoach.ai.data.database.dao

import androidx.room.*
import com.compulsorycoach.ai.data.database.entities.EvaluationEntity
import com.compulsorycoach.ai.data.database.entities.EvaluationErrorEntity
import kotlinx.coroutines.flow.Flow

@Dao
interface EvaluationDao {

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertEvaluation(evaluation: EvaluationEntity): Long

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertErrors(errors: List<EvaluationErrorEntity>)

    @Query("SELECT * FROM evaluations ORDER BY timestamp DESC")
    fun getAllEvaluations(): Flow<List<EvaluationEntity>>

    @Query("SELECT * FROM evaluations WHERE elementId = :elementId ORDER BY timestamp DESC")
    fun getEvaluationsByElement(elementId: String): Flow<List<EvaluationEntity>>

    @Query("SELECT * FROM evaluations WHERE levelId = :levelId ORDER BY timestamp DESC")
    fun getEvaluationsByLevel(levelId: Int): Flow<List<EvaluationEntity>>

    @Query("SELECT * FROM evaluations WHERE id = :id")
    suspend fun getEvaluationById(id: Long): EvaluationEntity?

    @Query("SELECT * FROM evaluation_errors WHERE evaluationId = :evaluationId ORDER BY orderIndex")
    suspend fun getErrorsForEvaluation(evaluationId: Long): List<EvaluationErrorEntity>

    @Query("SELECT * FROM evaluations ORDER BY timestamp DESC LIMIT :limit")
    fun getRecentEvaluations(limit: Int = 10): Flow<List<EvaluationEntity>>

    @Delete
    suspend fun deleteEvaluation(evaluation: EvaluationEntity)
}
