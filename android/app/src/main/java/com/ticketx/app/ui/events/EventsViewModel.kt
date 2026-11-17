package com.ticketx.app.ui.events

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel
import com.ticketx.app.BuildConfig

data class EventOption(
    val id: Long,
    val name: String,
    val details: String,
)

data class EventsUiState(
    val events: List<EventOption> = emptyList(),
    val message: String? = null,
)

class EventsViewModel : ViewModel() {
    var state by mutableStateOf(EventsUiState())
        private set

    fun refresh() {
        state = if (BuildConfig.DEBUG) {
            demoState()
        } else {
            EventsUiState(message = "El backend aún no ofrece un endpoint para consultar eventos.")
        }
    }

    init {
        refresh()
    }

    private fun demoState() = EventsUiState(
        events = listOf(
            EventOption(
                id = 1L,
                name = "Evento de prueba local",
                details = "Demostración sin conexión a la API",
            ),
        ),
    )
}
