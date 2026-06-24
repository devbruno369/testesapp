package com.compulsorycoach.ai.ui.viewmodels

import androidx.lifecycle.SavedStateHandle
import androidx.lifecycle.ViewModel
import com.compulsorycoach.ai.data.content.GymnasticsContent
import com.compulsorycoach.ai.data.models.Level
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import javax.inject.Inject

@HiltViewModel
class LibraryViewModel @Inject constructor(
    savedStateHandle: SavedStateHandle
) : ViewModel() {

    private val levelId: Int = checkNotNull(savedStateHandle["levelId"])

    private val _level = MutableStateFlow<Level?>(null)
    val level: StateFlow<Level?> = _level.asStateFlow()

    init {
        _level.value = GymnasticsContent.getAllLevels().find { it.id == levelId }
    }
}
