package com.ticketx.app

import android.app.Application
import com.google.gson.Gson
import com.google.gson.GsonBuilder
import com.ticketx.app.data.remote.api.TicketXApi
import com.ticketx.app.data.repository.HealthRepositoryImpl
import com.ticketx.app.domain.repository.HealthRepository
import com.ticketx.app.domain.repository.UnconfiguredHealthRepository
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory

class TicketXApplication : Application() {
    val healthRepository: HealthRepository by lazy {
        val baseUrl = BuildConfig.API_BASE_URL
        if (baseUrl.isBlank()) {
            UnconfiguredHealthRepository()
        } else {
            val gson: Gson = GsonBuilder().create()
            val api = Retrofit.Builder()
                .baseUrl("${baseUrl.trimEnd('/')}/")
                .addConverterFactory(GsonConverterFactory.create(gson))
                .build()
                .create(TicketXApi::class.java)
            HealthRepositoryImpl(api)
        }
    }
}
