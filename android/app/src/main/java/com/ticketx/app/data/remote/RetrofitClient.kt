package com.ticketx.app.data.remote

import android.content.Context
import com.ticketx.app.BuildConfig
import com.ticketx.app.data.local.SessionManager
import com.ticketx.app.data.remote.api.TicketXApi
import okhttp3.ConnectionSpec
import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory

object RetrofitClient {

    @Volatile
    private var apiInstance: TicketXApi? = null

    fun getApi(context: Context): TicketXApi {
        apiInstance?.let {
            return it
        }

        return synchronized(this) {
            apiInstance ?: createApi(context.applicationContext).also {
                apiInstance = it
            }
        }
    }

    private fun createApi(context: Context): TicketXApi {
        val sessionManager = SessionManager(context)

        val okHttpClient = OkHttpClient.Builder()
            .connectionSpecs(listOf(ConnectionSpec.CLEARTEXT, ConnectionSpec.MODERN_TLS))
            .addInterceptor { chain ->
                val token = sessionManager.getAuthToken()

                val request = chain.request()
                    .newBuilder()
                    .apply {
                        if (!token.isNullOrBlank()) {
                            header("Authorization", "Bearer $token")
                        }
                    }
                    .build()

                chain.proceed(request)
            }
            .build()

        return Retrofit.Builder()
            .baseUrl(BuildConfig.API_BASE_URL)
            .client(okHttpClient)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
            .create(TicketXApi::class.java)
    }
}
