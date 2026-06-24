package com.compulsorycoach.ai.ui.viewmodels

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.compulsorycoach.ai.data.content.GymnasticsContent
import com.compulsorycoach.ai.data.models.HistoryEntry
import com.compulsorycoach.ai.data.models.Level
import com.compulsorycoach.ai.data.repository.EvaluationRepository
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import javax.inject.Inject

@HiltViewModel
class HomeViewModel @Inject constructor(
    private val repository: EvaluationRepository
) : ViewModel() {

    private val _levels = MutableStateFlow<List<Level>>(emptyList())
    val levels: StateFlow<List<Level>> = _levels.asStateFlow()

    private val _recentHistory = MutableStateFlow<List<HistoryEntry>>(emptyList())
    val recentHistory: StateFlow<List<HistoryEntry>> = _recentHistory.asStateFlow()

    init {
        _levels.value = GymnasticsContent.getAllLevels()
        viewModelScope.launch {
            repository.getRecentHistory(5).collect { _recentHistory.value = it }
        }
    }
}
