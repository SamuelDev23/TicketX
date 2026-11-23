package com.ticketx.app.domain.model

data class ScanResult(
    val valida: Boolean,
    val tipoEntrada: String,
    val entradas_utilizadas:Int,
    val aforo_total: Int
)