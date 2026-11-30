
package com.ticketx.app.data.repository

import com.google.gson.Gson
import com.ticketx.app.data.local.SessionManager
import com.ticketx.app.data.remote.api.TicketXApi
import com.ticketx.app.data.remote.dto.ApiErrorDto
import com.ticketx.app.data.remote.dto.LoginRequestDto
import com.ticketx.app.domain.model.LoginResult
import com.ticketx.app.domain.model.Usuario
import com.ticketx.app.domain.repository.AuthRepository
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext

class AuthRepositoryImpl(
    private val api: TicketXApi,
    private val sessionManager: SessionManager,
) : AuthRepository {

    override suspend fun login(
        correo: String,
        password: String
    ): Result<LoginResult> =
        withContext(Dispatchers.IO) {
            try {
                val response = api.login(LoginRequestDto(correo, password))

                if (response.isSuccessful) {
                    val body = response.body()
                    val userDto = body?.usuario

                    if (body != null && body.token != null && userDto != null) {
                        val usuario = Usuario(
                            id = userDto.id,
                            nombre = userDto.nombre,
                            apellidos = userDto.apellidos,
                            correo = userDto.correo,
                            rol = userDto.rol,
                        )

                        val result = LoginResult(
                            token = body.token,
                            expiresAt = body.expiresAt.orEmpty(),
                            usuario = usuario,
                        )

                        saveSession(result)

                        Result.success(result)
                    } else {
                        Result.failure(
                            Exception(body?.error ?: "Respuesta de servidor inválida")
                        )
                    }
                } else {
                    val errorBodyStr = response.errorBody()?.string()

                    val errorMsg = try {
                        val errorDto = Gson().fromJson(
                            errorBodyStr,
                            ApiErrorDto::class.java
                        )

                        errorDto?.error
                            ?: errorDto?.mensaje
                            ?: "Credenciales incorrectas o usuario sin permisos"
                    } catch (e: Exception) {
                        "Credenciales incorrectas o usuario sin permisos"
                    }

                    Result.failure(Exception(errorMsg))
                }
            } catch (e: Exception) {
                Result.failure(
                    Exception(
                        "Error de conexión: ${e.localizedMessage ?: "Servidor inaccesible"}"
                    )
                )
            }
        }

    override fun saveSession(loginResult: LoginResult) {
        sessionManager.saveAuthToken(loginResult.token)
        sessionManager.saveUser(loginResult.usuario)
    }

    override fun getToken(): String? {
        return sessionManager.getAuthToken()
    }

    override fun clearSession() {
        sessionManager.clear()
    }
}
