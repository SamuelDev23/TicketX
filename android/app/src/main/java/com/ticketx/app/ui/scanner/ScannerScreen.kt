
package com.ticketx.app.ui.scanner

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.border
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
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
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.res.stringResource
import androidx.compose.ui.text.input.ImeAction
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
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
    onNextScan: () -> Unit,
    onBack: () -> Unit,
) {
    var showResultTint by remember { mutableStateOf(false) }

    LaunchedEffect(state.result, state.qrCode) {
        if (state.result is ScanDisplayResult.Valid ||
            state.result is ScanDisplayResult.Invalid
        ) {
            showResultTint = true
            delay(500)
            showResultTint = false
        } else {
            showResultTint = false
        }
    }

    val screenBorderColor = when (state.result) {
        ScanDisplayResult.Valid -> Color(0xFF168443)
        ScanDisplayResult.Invalid -> MaterialTheme.colorScheme.error
        else -> Color.Transparent
    }

    val screenModifier = if (screenBorderColor == Color.Transparent) {
        Modifier.fillMaxSize()
    } else {
        Modifier
            .fillMaxSize()
            .border(
                width = 10.dp,
                color = screenBorderColor,
                shape = RoundedCornerShape(55.dp),
            )
    }

    Box(modifier = Modifier.fillMaxSize()) {
        Surface(
            modifier = screenModifier,
            shape = RoundedCornerShape(24.dp),
        ) {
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
                    modifier = Modifier.fillMaxWidth(),
                    label = { Text(stringResource(R.string.scanner_input)) },
                    leadingIcon = {
                        Icon(Icons.Default.QrCodeScanner, contentDescription = null)
                    },
                    singleLine = true,
                    keyboardOptions = KeyboardOptions(imeAction = ImeAction.Done),
                    keyboardActions = KeyboardActions(onDone = { onSubmit() }),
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
                            stringResource(R.string.scanner_missing),
                            ResultTone.Error
                        )
                    }

                    ScanDisplayResult.ApiPending -> {
                        ResultCard(
                            stringResource(R.string.scanner_api_pending),
                            ResultTone.Info
                        )
                    }

                    ScanDisplayResult.Valid ->
                        ResultCard(
                            stringResource(R.string.scanner_valid),
                            ResultTone.Success,
                            state.qrCode,
                        )

                    ScanDisplayResult.Invalid ->
                        ResultCard(
                            stringResource(R.string.scanner_invalid),
                            ResultTone.Error,
                            state.qrCode,
                        )
                }

                if (state.result != ScanDisplayResult.Ready &&
                    state.result != ScanDisplayResult.MissingCode
                ) {
                    Spacer(Modifier.height(4.dp))

                    PrimaryActionButton(
                        text = stringResource(R.string.scanner_next),
                        onClick = onNextScan,
                    )
                    }
                }
            }

            if (showResultTint) {
                val tintColor = when (state.result) {
                    ScanDisplayResult.Valid -> Color(0xFF168443)
                    ScanDisplayResult.Invalid -> Color(0xFFE53935)
                    else -> Color.Transparent
                }

                Surface(
                    modifier = Modifier.fillMaxSize(),
                    color = tintColor.copy(alpha = 0.35f),
                ) {}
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
    code: String = "",
) {
    val color = when (tone) {
        ResultTone.Success -> Color(0xFF168443)
        ResultTone.Error -> MaterialTheme.colorScheme.error
        ResultTone.Info -> MaterialTheme.colorScheme.secondary
    }

    val badge = when (tone) {
        ResultTone.Success -> "ACCESO PERMITIDO"
        ResultTone.Error -> "ACCESO DENEGADO"
        ResultTone.Info -> "INFORMACION"
    }

    val status = when (tone) {
        ResultTone.Success -> "Entrada activa"
        ResultTone.Error -> "Entrada rechazada"
        ResultTone.Info -> "Validacion pendiente"
    }

    Card(
        modifier = Modifier.fillMaxWidth(),
        colors = CardDefaults.cardColors(
            containerColor = color.copy(alpha = 0.07f),
        ),
        elevation = CardDefaults.cardElevation(defaultElevation = 1.dp),
    ) {
        Column(
            modifier = Modifier.padding(20.dp),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.spacedBy(12.dp),
        ) {
            Text(
                text = badge,
                color = color,
                style = MaterialTheme.typography.labelSmall,
                fontWeight = FontWeight.Bold,
            )

            Surface(
                modifier = Modifier.size(76.dp),
                shape = androidx.compose.foundation.shape.CircleShape,
                color = color,
            ) {
                androidx.compose.foundation.layout.Box(
                    contentAlignment = Alignment.Center,
                ) {
                    Icon(
                        imageVector = when (tone) {
                            ResultTone.Success -> Icons.Default.CheckCircle
                            ResultTone.Error -> Icons.Default.Error
                            ResultTone.Info -> Icons.Default.QrCodeScanner
                        },
                        contentDescription = null,
                        tint = Color.White,
                        modifier = Modifier.size(42.dp),
                    )
                }
            }

            Text(
                text = text,
                color = color,
                style = MaterialTheme.typography.titleLarge,
                fontWeight = FontWeight.Bold,
            )

            Text(
                text = if (tone == ResultTone.Success) {
                    "Adelante · Disfruta del evento"
                } else if (tone == ResultTone.Error) {
                    "No permitas el acceso al recinto"
                } else {
                    "Esperando confirmacion"
                },
                color = MaterialTheme.colorScheme.onSurfaceVariant,
                style = MaterialTheme.typography.bodySmall,
            )

            if (code.isNotBlank()) {
                Spacer(Modifier.height(4.dp))

                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                ) {
                    Text(
                        text = "Entrada",
                        style = MaterialTheme.typography.labelMedium,
                    )
                    Text(
                        text = code,
                        style = MaterialTheme.typography.labelMedium,
                        fontWeight = FontWeight.Medium,
                    )
                }

                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                ) {
                    Text(
                        text = "Estado",
                        style = MaterialTheme.typography.labelMedium,
                    )
                    Text(
                        text = status,
                        color = color,
                        style = MaterialTheme.typography.labelMedium,
                        fontWeight = FontWeight.Medium,
                    )
                }
            }
        }
    }
}
