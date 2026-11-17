package com.ticketx.app.ui.login

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel

data class LoginUiState(
    val employeeId: String = "",
    val password: String = "",
    val message: String? = null,
)

class LoginViewModel : ViewModel() {
    var state by mutableStateOf(LoginUiState())
        private set

    fun updateEmployeeId(value: String) {
        state = state.copy(employeeId = value, message = null)
    }

    fun updatePassword(value: String) {
        state = state.copy(password = value, message = null)
    }

    fun submit() {
        state = state.copy(
            message = if (state.employeeId.isBlank() || state.password.isBlank()) {
                "Introduce tu usuario y contraseña."
            } else {
                "La API aún no dispone de un endpoint de inicio de sesión."
            },
        )
    }
}
