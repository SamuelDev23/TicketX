
package com.ticketx.app.ui.scanner

import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.text.KeyboardActions
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.CheckCircle
import androidx.compose.material.icons.filled.Error
import androidx.compose.material.icons.filled.QrCodeScanner
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.focus.FocusRequester
import androidx.compose.ui.focus.focusRequester
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.res.stringResource
import androidx.compose.ui.text.input.ImeAction
import androidx.compose.ui.unit.dp
import com.ticketx.app.R
import com.ticketx.app.ui.components.AppHeader
import com.ticketx.app.ui.components.PrimaryActionButton
import kotlinx.coroutines.delay

@Composable
fun ScannerScreen(
    eventId: Long,
    state: ScannerUiState,
    onQrChanged: (String) -> Unit,
    onSubmit: () -> Unit,
    onBack: () -> Unit,
) {
    val focusRequester = remember { FocusRequester() }
    var flashColor by remember { mutableStateOf<Color?>(null) }

    LaunchedEffect(state.result) {
        when (state.result) {
            ScanDisplayResult.Invalid, ScanDisplayResult.MissingCode -> {
                flashColor = Color.Red.copy(alpha = 0.35f)
                delay(500)
                flashColor = null
            }
            ScanDisplayResult.Valid -> {
                flashColor = Color(0xFF168443).copy(alpha = 0.35f)
                delay(500)
                flashColor = null
            }
            else -> {
                flashColor = null
            }
        }
    }

    LaunchedEffect(Unit) {
        focusRequester.requestFocus()
    }

    val borderColor = when (state.result) {
        ScanDisplayResult.Valid -> Color(0xFF168443)
        ScanDisplayResult.Invalid, ScanDisplayResult.MissingCode -> MaterialTheme.colorScheme.error
        else -> Color.Transparent
    }

    val borderWidth = 12.dp

    Surface(modifier = Modifier.fillMaxSize()) {
        Box(modifier = Modifier.fillMaxSize()) {
            Column(
                modifier = Modifier.fillMaxSize()
            ) {
                AppHeader(
                    title = "Lector de QR",
                    subtitle = "Escanea la entrada"
                )

                Column(
                    modifier = Modifier
                        .fillMaxSize()
                        .padding(horizontal = 20.dp, vertical = 16.dp),
                    verticalArrangement = Arrangement.spacedBy(16.dp),
                ) {
                    IconButton(onClick = onBack) {
                        Icon(
                            Icons.AutoMirrored.Filled.ArrowBack,
                            contentDescription = stringResource(R.string.back)
                        )
                    }

                    Text(
                        text = stringResource(R.string.scanner_title),
                        style = MaterialTheme.typography.headlineSmall,
                    )

                    Text(
                        text = stringResource(R.string.scanner_event, eventId),
                        color = MaterialTheme.colorScheme.onSurfaceVariant,
                    )

                    OutlinedTextField(
                        value = state.qrCode,
                        onValueChange = onQrChanged,
                        modifier = Modifier
                            .fillMaxWidth()
                            .focusRequester(focusRequester),
                        label = {
                            Text(stringResource(R.string.scanner_input))
                        },
                        leadingIcon = {
                            Icon(
                                Icons.Default.QrCodeScanner,
                                contentDescription = null
                            )
                        },
                        singleLine = true,
                        keyboardOptions = KeyboardOptions(
                            imeAction = ImeAction.Done
                        ),
                        keyboardActions = KeyboardActions(
                            onDone = { onSubmit() }
                        ),
                    )

                    PrimaryActionButton(
                        text = stringResource(R.string.scanner_validate),
                        onClick = onSubmit,
                    )

                    when (state.result) {
                        ScanDisplayResult.Ready -> {
                            Text(
                                text = stringResource(R.string.scanner_ready),
                                color = MaterialTheme.colorScheme.onSurfaceVariant,
                            )
                        }

                        ScanDisplayResult.MissingCode -> {
                            ResultCard(
                                text = stringResource(R.string.scanner_missing),
                                tone = ResultTone.Error
                            )
                        }

                        ScanDisplayResult.ApiPending -> {
                            ResultCard(
                                text = "Código escaneado: ${state.lastScannedCode}\n" +
                                        stringResource(R.string.scanner_api_pending),
                                tone = ResultTone.Info
                            )
                        }

                        ScanDisplayResult.Valid -> {
                            ResultCard(
                                text = (state.message
                                    ?: stringResource(R.string.scanner_valid)) +
                                        "\nCódigo: ${state.lastScannedCode}",
                                tone = ResultTone.Success
                            )
                        }

                        ScanDisplayResult.Invalid -> {
                            ResultCard(
                                text = (state.message
                                    ?: stringResource(R.string.scanner_invalid)) +
                                        "\nCódigo: ${state.lastScannedCode}",
                                tone = ResultTone.Error
                            )
                        }
                    }

                    if (state.result != ScanDisplayResult.Ready) {
                        Text(
                            text = "Listo para escanear el siguiente código QR...",
                            style = MaterialTheme.typography.bodySmall,
                            color = MaterialTheme.colorScheme.primary,
                            modifier = Modifier.padding(top = 4.dp)
                        )
                    }
                }
            }

            flashColor?.let { color ->
                Box(
                    modifier = Modifier
                        .fillMaxSize()
                        .background(color)
                )
            }

            if (borderColor != Color.Transparent) {
                Box(
                    modifier = Modifier
                        .fillMaxSize()
                        .border(width = borderWidth, color = borderColor)
                )
            }
        }
    }
}

private enum class ResultTone {
    Success,
    Error,
    Info,
}

@Composable
private fun ResultCard(
    text: String,
    tone: ResultTone,
) {
    val color = when (tone) {
        ResultTone.Success -> Color(0xFF168443)
        ResultTone.Error -> MaterialTheme.colorScheme.error
        ResultTone.Info -> MaterialTheme.colorScheme.secondary
    }

    Card(
        modifier = Modifier.fillMaxWidth(),
        colors = CardDefaults.cardColors(
            containerColor = color.copy(alpha = 0.08f),
        ),
    ) {
        Column(
            modifier = Modifier.padding(20.dp),
            verticalArrangement = Arrangement.spacedBy(20.dp),
        ) {
            Icon(
                imageVector = when (tone) {
                    ResultTone.Success -> Icons.Default.CheckCircle
                    ResultTone.Error -> Icons.Default.Error
                    ResultTone.Info -> Icons.Default.QrCodeScanner
                },
                contentDescription = null,
                tint = color,
            )

            Text(
                text = text,
                color = color,
                style = MaterialTheme.typography.titleMedium,
            )
        }
    }
}
