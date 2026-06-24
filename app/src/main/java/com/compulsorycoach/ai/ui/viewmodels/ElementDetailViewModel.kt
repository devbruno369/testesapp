package com.compulsorycoach.ai.ui.viewmodels

import androidx.lifecycle.SavedStateHandle
import androidx.lifecycle.ViewModel
import com.compulsorycoach.ai.data.content.GymnasticsContent
import com.compulsorycoach.ai.data.models.Element
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import javax.inject.Inject

@HiltViewModel
class ElementDetailViewModel @Inject constructor(
    savedStateHandle: SavedStateHandle
) : ViewModel() {

    private val elementId: String = checkNotNull(savedStateHandle["elementId"])

    private val _element = MutableStateFlow<Element?>(null)
    val element: StateFlow<Element?> = _element.asStateFlow()

    init {
        _element.value = GymnasticsContent.getElementById(elementId)
    }
}
