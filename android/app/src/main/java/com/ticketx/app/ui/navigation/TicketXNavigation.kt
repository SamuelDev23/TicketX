package com.ticketx.app.ui.navigation

import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.lifecycle.viewmodel.compose.viewModel
import androidx.navigation.NavType
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.rememberNavController
import androidx.navigation.navArgument
import com.ticketx.app.ui.events.EventsScreen
import com.ticketx.app.ui.events.EventsViewModel
import com.ticketx.app.ui.login.LoginScreen
import com.ticketx.app.ui.login.LoginViewModel
import com.ticketx.app.ui.scanner.ScannerScreen
import com.ticketx.app.ui.scanner.ScannerViewModel
import com.ticketx.app.ui.splash.SplashScreen
import com.ticketx.app.ui.welcome.WelcomeScreen
import com.ticketx.app.ui.welcome.WelcomeViewModel
import kotlinx.coroutines.delay

@Composable
fun TicketXNavigation() {
    val navController = rememberNavController()
    NavHost(
        navController = navController,
        startDestination = AppRoute.Splash,
    ) {
        composable(AppRoute.Splash) {
            LaunchedEffect(Unit) {
                delay(1_200)
                navController.navigate(AppRoute.Welcome) {
                    popUpTo(AppRoute.Splash) { inclusive = true }
                }
            }
            SplashScreen()
        }
        composable(AppRoute.Welcome) {
            val viewModel: WelcomeViewModel = viewModel()
            WelcomeScreen(
                state = viewModel.state,
                onCheckApi = viewModel::checkApi,
                onStaffLogin = { navController.navigate(AppRoute.Login) },
            )
        }
        composable(AppRoute.Login) {
            val viewModel: LoginViewModel = viewModel()
            LoginScreen(
                state = viewModel.state,
                onEmployeeIdChanged = viewModel::updateEmployeeId,
                onPasswordChanged = viewModel::updatePassword,
                onSubmit = {
                    if (viewModel.submit()) {
                        navController.navigate(AppRoute.Events) {
                            popUpTo(AppRoute.Login) { inclusive = true }
                        }
                    }
                },
                onBack = { navController.popBackStack() },
            )
        }
        composable(AppRoute.Events) {
            val viewModel: EventsViewModel = viewModel()
            EventsScreen(
                state = viewModel.state,
                onRefresh = viewModel::refresh,
                onEventSelected = { eventId ->
                    navController.navigate(AppRoute.scanner(eventId))
                },
                onBack = { navController.popBackStack() },
            )
        }
        composable(
            route = AppRoute.Scanner,
            arguments = listOf(navArgument("eventId") { type = NavType.LongType }),
        ) { entry ->
            val viewModel: ScannerViewModel = viewModel()
            ScannerScreen(
                eventId = entry.arguments?.getLong("eventId") ?: 0L,
                state = viewModel.state,
                onQrChanged = viewModel::updateQrCode,
                onSubmit = viewModel::submit,
                onNextScan = viewModel::prepareNextScan,
                onBack = { navController.popBackStack() },
            )
        }
    }
}
