package com.ticketx.app.data.remote

import com.ticketx.app.BuildConfig
import com.ticketx.app.data.remote.api.TicketXApi
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory

object RetrofitClient {

    val api: TicketXApi by lazy {
        Retrofit.Builder()
            .baseUrl(BuildConfig.API_BASE_URL)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
            .create(TicketXApi::class.java)
    }
}
