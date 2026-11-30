package com.ticketx.app.ui.events

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel
import com.ticketx.app.BuildConfig
import java.time.LocalDateTime
import java.time.LocalTime

data class EventOption(
    val id: Long,
    val name: String,
    val date: LocalDateTime,
    val place: String,
    val entryTime: LocalTime?,
)

data class EventsUiState(
    val events: List<EventOption> = emptyList(),
    val message: String? = null,
)

class EventsViewModel : ViewModel() {
    var state: EventsUiState by mutableStateOf(EventsUiState())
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
                name = "Concierto de verano",
                date = LocalDateTime.of(2027, 6, 20, 21, 30),
                place = "Zaragoza",
                entryTime = LocalTime.of(20, 0),
            ),
            EventOption(
                id = 2L,
                name = "Festival de música",
                date = LocalDateTime.of(2027, 7, 15, 19, 0),
                place = "Huesca",
                entryTime = LocalTime.of(18, 0),
            ),
            EventOption(
                id = 3L,
                name = "Festival de cine",
                date = LocalDateTime.of(2027, 7, 22, 20, 30),
                place = "Teruel",
                entryTime = null,
            ),
            EventOption(
                id = 4L,
                name = "Evento deportivo",
                date = LocalDateTime.of(2027, 7, 30, 17, 0),
                place = "Zaragoza",
                entryTime = LocalTime.of(16, 0),
            ),
        ),
    )
}
