package com.ticketx.app.domain.repository

import com.ticketx.app.domain.model.LoginResult

interface AuthRepository {
    suspend fun login(correo: String, password: String): Result<LoginResult>
    fun saveSession(loginResult: LoginResult)
    fun getToken(): String?
    fun clearSession()
}
