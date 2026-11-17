package com.ticketx.app.domain.model
import java.time.LocalDateTime

data class Evento(
    val id: Long,
    val nombre: String,
    val descripcion: String,
    val lugar: String,
    val fecha_inicio: LocalDateTime,
    val fecha_fin: LocalDateTime,
)