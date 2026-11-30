package com.ticketx.app.data.remote.dto

import com.google.gson.annotations.SerializedName

data class ValidacionEntradaRequestDto(
    @SerializedName("codigo_qr")
    val codigoQr: String,

    @SerializedName("id_evento")
    val idEvento: Long
)

data class ValidacionEntradaResponseDto(
    @SerializedName("correcto")
    val correcto: Boolean,

    @SerializedName("mensaje")
    val mensaje: String? = null,

    @SerializedName("tipo_entrada")
    val tipoEntrada: String? = null,

    @SerializedName("entradas_utilizadas")
    val entradasUtilizadas: Int? = null,

    @SerializedName("aforo_total")
    val aforoTotal: Int? = null
)