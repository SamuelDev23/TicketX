package com.ticketx.app.domain.model

data class Usuario(
    val id: Long,
    val nombre: String,
    val apellidos: String,
    val correo: String,
    val rol: String,
)
