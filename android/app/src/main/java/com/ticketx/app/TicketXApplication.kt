package com.ticketx.app

import android.app.Application
import com.ticketx.app.data.remote.RetrofitClient
import com.ticketx.app.data.repository.HealthRepositoryImpl
import com.ticketx.app.domain.repository.HealthRepository
import com.ticketx.app.domain.repository.UnconfiguredHealthRepository

class TicketXApplication : Application() {
    val healthRepository: HealthRepository by lazy {
        val baseUrl = BuildConfig.API_BASE_URL
        if (baseUrl.isBlank()) {
            UnconfiguredHealthRepository()
        } else {
            val api = RetrofitClient.getApi(this)
            HealthRepositoryImpl(api)
        }
    }
}
