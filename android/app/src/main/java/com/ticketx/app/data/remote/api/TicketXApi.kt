package com.ticketx.app.data.remote.api

import com.ticketx.app.data.remote.dto.EventosResponse
import com.ticketx.app.data.remote.dto.HealthResponseDto
import com.ticketx.app.data.remote.dto.LoginRequestDto
import com.ticketx.app.data.remote.dto.LoginResponseDto
import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST
import com.ticketx.app.data.remote.dto.ValidacionEntradaRequestDto
import com.ticketx.app.data.remote.dto.ValidacionEntradaResponseDto

interface TicketXApi {
    @GET("api/v1/health")
    suspend fun getHealth(): Response<HealthResponseDto>

    @POST("api/v1/auth/login")
    suspend fun login(@Body request: LoginRequestDto): Response<LoginResponseDto>

    @GET("api/v1/eventos")
    suspend fun obtenerEventos(): EventosResponse

    @POST("api/v1/validacionentrada")
    suspend fun validarEntrada(
        @Body request: ValidacionEntradaRequestDto
    ): Response<ValidacionEntradaResponseDto>
}
