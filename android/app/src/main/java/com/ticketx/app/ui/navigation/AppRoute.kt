package com.ticketx.app.ui.navigation

object AppRoute {
    const val Splash = "splash"
    const val Welcome = "welcome"
    const val Login = "login"
    const val Events = "events"
    const val Scanner = "scanner/{eventId}"

    fun scanner(eventId: Long): String = "scanner/$eventId"
}
