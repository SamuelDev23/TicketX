package com.ticketx.app.data.remote.api

import com.ticketx.app.data.remote.dto.HealthResponseDto
import retrofit2.Response
import retrofit2.http.GET

interface TicketXApi {
    @GET("api/v1/health")
    suspend fun getHealth(): Response<HealthResponseDto>
}
