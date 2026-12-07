package com.ticketx.app.data.remote.dto

data class EventosResponse(
    val correcto: Boolean,
    val eventos: List<EventoDto>
)

data class EventoDto(
    val id: Long,
    val nombre: String,
    val descripcion: String?,
    val lugar: String,
    val fecha_inicio: String,
    val fecha_fin: String,
    val imagenes: List<EventoImagenDto> = emptyList()
)

data class EventoImagenDto(
    val id: Long,
    val evento_id: Long,
    val ruta: String,
    val orden: Int,
    val url: String
)