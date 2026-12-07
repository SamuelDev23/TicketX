package com.ticketx.app.domain.model

data class LoginResult(
    val token: String,
    val expiresAt: String,
    val usuario: Usuario,
)
