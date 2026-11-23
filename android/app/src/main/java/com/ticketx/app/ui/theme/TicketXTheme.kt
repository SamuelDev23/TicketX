package com.ticketx.app.ui.theme

import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color

private val TicketXColors = lightColorScheme(
    primary = Color(0xFF5124E8),
    onPrimary = Color.White,
    secondary = Color(0xFF6A49E8),
    background = Color(0xFFF9F7FF),
    surface = Color.White,
    error = Color(0xFFB3261E),
)

@Composable
fun TicketXTheme(content: @Composable () -> Unit) {
    MaterialTheme(
        colorScheme = TicketXColors,
        content = content,
        typography = TicketXTypography
    )
}
