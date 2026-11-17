package com.ticketx.app.domain.usecase

import com.ticketx.app.domain.repository.HealthCheckResult
import com.ticketx.app.domain.repository.HealthRepository

class CheckApiHealth(
    private val repository: HealthRepository,
) {
    suspend operator fun invoke(): HealthCheckResult = repository.check()
}
