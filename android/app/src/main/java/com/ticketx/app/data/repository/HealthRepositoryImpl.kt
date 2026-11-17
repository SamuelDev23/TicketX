package com.ticketx.app.data.repository

import com.google.gson.JsonParseException
import com.ticketx.app.data.remote.api.TicketXApi
import com.ticketx.app.domain.repository.HealthCheckResult
import com.ticketx.app.domain.repository.HealthRepository
import java.io.IOException

class HealthRepositoryImpl(
    private val api: TicketXApi,
) : HealthRepository {
    override suspend fun check(): HealthCheckResult {
        return try {
            val response = api.getHealth()
            val body = response.body()
            if (
                response.isSuccessful &&
                body?.service == "TicketX" &&
                body.status == "ok"
            ) {
                HealthCheckResult.Available
            } else {
                HealthCheckResult.Unavailable("La API respondió con un estado no válido.")
            }
        } catch (error: IOException) {
            HealthCheckResult.Unavailable(
                error.localizedMessage ?: "No se pudo conectar con la API.",
            )
        } catch (error: JsonParseException) {
            HealthCheckResult.Unavailable("La API devolvió una respuesta no válida.")
        }
    }
}
