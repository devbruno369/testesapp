package com.compulsorycoach.ai.di

import android.content.Context
import androidx.room.Room
import com.compulsorycoach.ai.data.database.AppDatabase
import com.compulsorycoach.ai.data.database.dao.EvaluationDao
import dagger.Module
import dagger.Provides
import dagger.hilt.InstallIn
import dagger.hilt.android.qualifiers.ApplicationContext
import dagger.hilt.components.SingletonComponent
import javax.inject.Singleton

@Module
@InstallIn(SingletonComponent::class)
object AppModule {

    @Provides
    @Singleton
    fun provideAppDatabase(@ApplicationContext context: Context): AppDatabase =
        Room.databaseBuilder(context, AppDatabase::class.java, "compulsory_coach_db")
            .fallbackToDestructiveMigration()
            .build()

    @Provides
    @Singleton
    fun provideEvaluationDao(db: AppDatabase): EvaluationDao = db.evaluationDao()

    @Provides
    @Singleton
    fun provideContext(@ApplicationContext context: Context): Context = context
}
