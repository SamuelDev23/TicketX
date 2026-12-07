
package com.ticketx.app.ui.login

import android.app.Application
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.ticketx.app.BuildConfig
import com.ticketx.app.data.local.SessionManager
import com.ticketx.app.data.remote.RetrofitClient
import com.ticketx.app.data.repository.AuthRepositoryImpl
import com.ticketx.app.domain.repository.AuthRepository
import kotlinx.coroutines.launch

data class LoginUiState(
    val email: String = "",
    val password: String = "",
    val isLoading: Boolean = false,
    val message: String? = null,
    val localDemoCredentials: LocalDemoCredentials? = null,
)

data class LocalDemoCredentials(
    val username: String,
    val password: String,
)

class LoginViewModel(
    application: Application,
) : AndroidViewModel(application) {

    private val authRepository: AuthRepository =
        AuthRepositoryImpl(
            api = RetrofitClient.getApi(application),
            sessionManager = SessionManager(application),
        )

    var state: LoginUiState by mutableStateOf(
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

    fun updateEmail(value: String) {
        state = state.copy(email = value, message = null)
    }

    fun updatePassword(value: String) {
        state = state.copy(password = value, message = null)
    }

    fun submit(onSuccess: () -> Unit) {
        val email = state.email.trim()
        val password = state.password.trim()

        if (email.isBlank() || password.isBlank()) {
            state = state.copy(
                message = "Introduce tu correo y contraseña.",
            )
            return
        }

        state = state.copy(
            isLoading = true,
            message = null,
        )

        viewModelScope.launch {
            val result = authRepository.login(email, password)

            if (result.isSuccess) {
                state = state.copy(
                    isLoading = false,
                    message = null,
                )
                onSuccess()
            } else {
                val demo = state.localDemoCredentials

                if (
                    BuildConfig.DEBUG &&
                    demo != null &&
                    email == demo.username &&
                    password == demo.password
                ) {
                    state = state.copy(
                        isLoading = false,
                        message = null,
                    )
                    onSuccess()
                } else {
                    state = state.copy(
                        isLoading = false,
                        message = result.exceptionOrNull()?.message
                            ?: "Credenciales incorrectas o usuario sin permisos.",
                    )
                }
            }
        }
    }
}
