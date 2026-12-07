
package com.ticketx.app.ui.events

import android.app.Application
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.ticketx.app.data.remote.RetrofitClient
import com.ticketx.app.data.remote.dto.EventoDto
import kotlinx.coroutines.launch
import java.time.LocalDateTime
import java.time.LocalTime
import java.time.format.DateTimeFormatter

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
    val loading: Boolean = false,
)

class EventsViewModel(
    application: Application,
) : AndroidViewModel(application) {

    private val api = RetrofitClient.getApi(application)

    var state: EventsUiState by mutableStateOf(EventsUiState())
        private set

    init {
        refresh()
    }

    fun refresh() {
        viewModelScope.launch {
            state = state.copy(
                loading = true,
                message = null,
            )

            try {
                val response = api.obtenerEventos()

                if (response.correcto) {
                    state = EventsUiState(
                        events = response.eventos.map {
                            it.toEventOption()
                        },
                    )
                } else {
                    state = EventsUiState(
                        message = "No se han podido cargar los eventos.",
                    )
                }

            } catch (e: Exception) {
                state = EventsUiState(
                    message = "Error al conectar con el servidor: ${e.message}",
                )
            }
        }
    }

    private fun EventoDto.toEventOption(): EventOption {
        val formatter = DateTimeFormatter.ofPattern("yyyy-MM-dd HH:mm:ss")

        return EventOption(
            id = id,
            name = nombre,
            date = LocalDateTime.parse(fecha_inicio, formatter),
            place = lugar,
            entryTime = null,
        )
    }
}
