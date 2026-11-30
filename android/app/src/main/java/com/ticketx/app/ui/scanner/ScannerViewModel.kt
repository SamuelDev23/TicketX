package com.ticketx.app.ui.scanner

import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel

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
)

class ScannerViewModel : ViewModel() {
    var state: ScannerUiState by mutableStateOf(ScannerUiState())
        private set

    fun updateQrCode(value: String) {
        val cleanValue = value.replace("\n", "").replace("\r", "")
        state = state.copy(qrCode = cleanValue)

        if (value.contains("\n") || value.contains("\r")) {
            submit()
        }
    }

    fun submit() {
        val codeToValidate = state.qrCode.trim()
        if (codeToValidate.isBlank()) {
            state = state.copy(result = ScanDisplayResult.MissingCode)
            return
        }

        state = state.copy(
            lastScannedCode = codeToValidate,
            qrCode = "",
            result = if (codeToValidate == "TICKET-VALIDO-001") {
                ScanDisplayResult.Valid
            } else {
                ScanDisplayResult.Invalid
            },
        )
    }

    fun prepareNextScan() {
        state = ScannerUiState()
    }
}
