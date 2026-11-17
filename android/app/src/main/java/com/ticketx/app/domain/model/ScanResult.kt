package com.ticketx.app.domain.model

data class ScanResult(
    val valida: Boolean,
    val mensaje: String,
    val entrada: Entrada?
)