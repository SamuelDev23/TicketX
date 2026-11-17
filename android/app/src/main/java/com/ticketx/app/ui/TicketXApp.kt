package com.ticketx.app.ui

import androidx.compose.runtime.Composable
import com.ticketx.app.ui.navigation.TicketXNavigation
import com.ticketx.app.ui.theme.TicketXTheme

@Composable
fun TicketXApp() {
    TicketXTheme {
        TicketXNavigation()
    }
}
