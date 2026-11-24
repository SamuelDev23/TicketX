package com.ticketx.app.domain.repository

interface HealthRepository {
    suspend fun check(): HealthCheckResult
}

sealed interface HealthCheckResult {
    data object Available : HealthCheckResult
    data class Unavailable(val message: String) : HealthCheckResult
}

class UnconfiguredHealthRepository : HealthRepository {
    override suspend fun check(): HealthCheckResult =
        HealthCheckResult.Unavailable("Configura la URL de la API para comprobar la conexión.")
}
