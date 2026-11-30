package com.ticketx.app.data.remote.dto

import com.google.gson.annotations.SerializedName

data class ApiErrorDto(
    @SerializedName("error") val error: String? = null,
    @SerializedName("mensaje") val mensaje: String? = null,
)
