package com.ticketx.app.ui.events

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel

data class EventsUiState(
    val isLoading: Boolean = false,
    val message: String = "El backend aún no ofrece un endpoint para consultar eventos.",
)

class EventsViewModel : ViewModel() {
    var state by mutableStateOf(EventsUiState())
        private set

    fun refresh() {
        state = EventsUiState()
    }
}
