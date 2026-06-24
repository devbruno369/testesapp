package com.compulsorycoach.ai.data.database

import androidx.room.Database
import androidx.room.RoomDatabase
import com.compulsorycoach.ai.data.database.dao.EvaluationDao
import com.compulsorycoach.ai.data.database.entities.EvaluationEntity
import com.compulsorycoach.ai.data.database.entities.EvaluationErrorEntity

@Database(
    entities = [EvaluationEntity::class, EvaluationErrorEntity::class],
    version = 1,
    exportSchema = false
)
abstract class AppDatabase : RoomDatabase() {
    abstract fun evaluationDao(): EvaluationDao
}
