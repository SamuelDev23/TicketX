
package com.ticketx.app.ui.scanner

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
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
import androidx.compose.ui.Modifier
import androidx.compose.ui.res.stringResource
import androidx.compose.ui.text.input.ImeAction
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.unit.dp
import com.ticketx.app.R
import com.ticketx.app.ui.components.AppHeader
import com.ticketx.app.ui.components.PrimaryActionButton

@Composable
fun ScannerScreen(
    eventId: Long,
    state: ScannerUiState,
    onQrChanged: (String) -> Unit,
    onSubmit: () -> Unit,
    onNextScan: () -> Unit,
    onBack: () -> Unit,
) {
    Surface(modifier = Modifier.fillMaxSize()) {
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
                            ResultTone.Success
                        )

                    ScanDisplayResult.Invalid ->
                        ResultCard(
                            stringResource(R.string.scanner_invalid),
                            ResultTone.Error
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
            verticalArrangement = Arrangement.spacedBy(8.dp),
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
