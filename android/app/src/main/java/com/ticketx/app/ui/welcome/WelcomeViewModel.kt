package com.ticketx.app.ui.welcome

import android.app.Application
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.ticketx.app.TicketXApplication
import com.ticketx.app.domain.repository.HealthCheckResult
import com.ticketx.app.domain.usecase.CheckApiHealth
import kotlinx.coroutines.launch

data class WelcomeUiState(
    val isCheckingApi: Boolean = false,
    val apiMessage: String? = null,
    val apiAvailable: Boolean? = null,
)

class WelcomeViewModel(application: Application) : AndroidViewModel(application) {
    var state by mutableStateOf(WelcomeUiState())
        private set

    private val checkApiHealth =
        CheckApiHealth((application as TicketXApplication).healthRepository)

    fun checkApi() {
        if (state.isCheckingApi) return
        state = state.copy(isCheckingApi = true, apiMessage = null)
        viewModelScope.launch {
            when (val result = checkApiHealth()) {
                HealthCheckResult.Available -> {
                    state = state.copy(
                        isCheckingApi = false,
                        apiAvailable = true,
                        apiMessage = "API disponible",
                    )
                }
                is HealthCheckResult.Unavailable -> {
                    state = state.copy(
                        isCheckingApi = false,
                        apiAvailable = false,
                        apiMessage = result.message,
                    )
                }
            }
        }
    }
}
