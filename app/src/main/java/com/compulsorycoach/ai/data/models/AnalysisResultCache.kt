package com.compulsorycoach.ai.data.models

import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class AnalysisResultCache @Inject constructor() {
    var currentResult: AnalysisResult? = null
    var currentEvaluationId: Long = -1L
}
