package com.ticketx.app.ui.login

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel
import com.ticketx.app.BuildConfig

data class LoginUiState(
    val employeeId: String = "",
    val password: String = "",
    val message: String? = null,
    val localDemoCredentials: LocalDemoCredentials? = null,
)

data class LocalDemoCredentials(
    val username: String,
    val password: String,
)

class LoginViewModel : ViewModel() {
    var state by mutableStateOf(
        LoginUiState(
            localDemoCredentials = if (
                BuildConfig.DEBUG &&
                BuildConfig.LOCAL_DEMO_USERNAME.isNotBlank() &&
                BuildConfig.LOCAL_DEMO_PASSWORD.isNotBlank()
            ) {
                LocalDemoCredentials(
                    username = BuildConfig.LOCAL_DEMO_USERNAME,
                    password = BuildConfig.LOCAL_DEMO_PASSWORD,
                )
            } else {
                null
            },
        ),
    )
        private set

    fun updateEmployeeId(value: String) {
        state = state.copy(employeeId = value, message = null)
    }

    fun updatePassword(value: String) {
        state = state.copy(password = value, message = null)
    }

    fun submit(): Boolean {
        if (state.employeeId.isBlank() || state.password.isBlank()) {
            state = state.copy(message = "Introduce tu usuario y contraseña.")
            return false
        }

        val credentials = state.localDemoCredentials
        if (
            BuildConfig.DEBUG &&
            credentials != null &&
            state.employeeId.trim() == credentials.username &&
            state.password == credentials.password
        ) {
            state = state.copy(message = null)
            return true
        }

        state = state.copy(
            message = if (BuildConfig.DEBUG) {
                "Usuario o contraseña local incorrectos."
            } else {
                "El inicio de sesión real aún requiere el endpoint de la API."
            },
        )
        return false
    }
}
