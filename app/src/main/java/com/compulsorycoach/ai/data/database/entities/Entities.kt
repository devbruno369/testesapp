package com.compulsorycoach.ai.data.database.entities

import androidx.room.Entity
import androidx.room.ForeignKey
import androidx.room.Index
import androidx.room.PrimaryKey

@Entity(tableName = "evaluations")
data class EvaluationEntity(
    @PrimaryKey(autoGenerate = true) val id: Long = 0,
    val elementId: String,
    val elementName: String,
    val levelId: Int,
    val apparatusId: String,
    val apparatusName: String,
    val estimatedScore: Float,
    val summary: String,
    val videoUri: String,
    val timestamp: Long = System.currentTimeMillis()
)

@Entity(
    tableName = "evaluation_errors",
    foreignKeys = [ForeignKey(
        entity = EvaluationEntity::class,
        parentColumns = ["id"],
        childColumns = ["evaluationId"],
        onDelete = ForeignKey.CASCADE
    )],
    indices = [Index("evaluationId")]
)
data class EvaluationErrorEntity(
    @PrimaryKey(autoGenerate = true) val id: Long = 0,
    val evaluationId: Long,
    val description: String,
    val severity: String,
    val correction: String,
    val potentialScoreGain: Float,
    val orderIndex: Int
)
