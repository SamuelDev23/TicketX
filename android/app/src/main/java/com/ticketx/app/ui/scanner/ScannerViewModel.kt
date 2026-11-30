
package com.ticketx.app.ui.scanner

import android.app.Application
import androidx.compose.runtime.mutableStateOf
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.google.gson.Gson
import com.ticketx.app.data.remote.RetrofitClient
import com.ticketx.app.data.remote.dto.ApiErrorDto
import com.ticketx.app.data.remote.dto.ValidacionEntradaRequestDto
import kotlinx.coroutines.launch

sealed interface ScanDisplayResult {
    data object Ready : ScanDisplayResult
    data object MissingCode : ScanDisplayResult
    data object ApiPending : ScanDisplayResult
    data object Valid : ScanDisplayResult
    data object Invalid : ScanDisplayResult
}

data class ScannerUiState(
    val qrCode: String = "",
    val lastScannedCode: String = "",
    val result: ScanDisplayResult = ScanDisplayResult.Ready,
    val message: String? = null,
)

class ScannerViewModel(application: Application) :
    AndroidViewModel(application) {

    private val api = RetrofitClient.getApi(application)

    var state = mutableStateOf(ScannerUiState())
        private set

    fun updateQrCode(value: String, eventId: Long) {
        val cleanValue = value.replace("\n", "").replace("\r", "")

        state.value = state.value.copy(qrCode = cleanValue)

        if (value.contains("\n") || value.contains("\r")) {
            submit(eventId)
        }
    }

    fun submit(eventId: Long) {
        val codeToValidate = state.value.qrCode.trim()

        if (codeToValidate.isBlank()) {
            state.value = state.value.copy(
                result = ScanDisplayResult.MissingCode,
                message = null
            )
            return
        }

        if (state.value.result == ScanDisplayResult.ApiPending) {
            return
        }

        state.value = state.value.copy(
            lastScannedCode = codeToValidate,
            qrCode = "",
            result = ScanDisplayResult.ApiPending,
            message = null
        )

        viewModelScope.launch {
            try {
                val response = api.validarEntrada(
                    ValidacionEntradaRequestDto(
                        codigoQr = codeToValidate,
                        idEvento = eventId
                    )
                )

                if (response.isSuccessful) {
                    val body = response.body()

                    if (body?.correcto == true) {
                        state.value = state.value.copy(
                            result = ScanDisplayResult.Valid,
                            message = buildString {
                                append("Entrada válida")

                                body.tipoEntrada?.let {
                                    append("\nTipo: $it")
                                }

                                body.entradasUtilizadas?.let {
                                    append("\nEntradas utilizadas: $it")
                                }

                                body.aforoTotal?.let {
                                    append("\nAforo total: $it")
                                }
                            }
                        )
                    } else {
                        state.value = state.value.copy(
                            result = ScanDisplayResult.Invalid,
                            message = body?.mensaje ?: "Entrada no válida"
                        )
                    }
                } else {
                    val errorJson = response.errorBody()?.string()

                    val apiError = try {
                        Gson().fromJson(
                            errorJson,
                            ApiErrorDto::class.java
                        )
                    } catch (e: Exception) {
                        null
                    }

                    state.value = state.value.copy(
                        result = ScanDisplayResult.Invalid,
                        message = apiError?.mensaje
                            ?: apiError?.error
                            ?: "Error al validar la entrada (${response.code()})"
                    )
                }

            } catch (e: Exception) {
                state.value = state.value.copy(
                    result = ScanDisplayResult.Invalid,
                    message = "Error de conexión: ${e.message}"
                )
            }
        }
    }

    fun prepareNextScan() {
        state.value = ScannerUiState()
    }
}
