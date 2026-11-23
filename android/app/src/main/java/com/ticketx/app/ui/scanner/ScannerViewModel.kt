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
    val result: ScanDisplayResult = ScanDisplayResult.Ready,
)

class ScannerViewModel : ViewModel() {
    var state by mutableStateOf(ScannerUiState())
        private set

    fun updateQrCode(value: String) {
        state = state.copy(qrCode = value, result = ScanDisplayResult.Ready)
    }

    fun submit() {
        state = state.copy(
            result = if (state.qrCode.isBlank()) {
                ScanDisplayResult.MissingCode
            } else if (state.qrCode == "TICKET-VALIDO-001") {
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
