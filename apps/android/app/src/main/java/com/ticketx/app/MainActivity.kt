package com.ticketx.app

import android.app.Activity
import android.os.Bundle
import android.view.View
import android.widget.Button
import android.widget.LinearLayout
import android.widget.TextView
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL
import java.util.concurrent.Executors

class MainActivity : Activity() {
    private val network = Executors.newSingleThreadExecutor()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        val padding = (24 * resources.displayMetrics.density).toInt()
        val content = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(padding, padding, padding, padding)
            setOnApplyWindowInsetsListener { view, insets ->
                @Suppress("DEPRECATION")
                view.setPadding(
                    padding + insets.systemWindowInsetLeft,
                    padding + insets.systemWindowInsetTop,
                    padding + insets.systemWindowInsetRight,
                    padding + insets.systemWindowInsetBottom,
                )
                insets
            }
        }

        val title = TextView(this).apply {
            setText(R.string.app_name)
            textSize = 32f
            if (android.os.Build.VERSION.SDK_INT >= 28) isAccessibilityHeading = true
        }
        val status = TextView(this).apply {
            setText(R.string.connection_idle)
            accessibilityLiveRegion = View.ACCESSIBILITY_LIVE_REGION_POLITE
        }
        val check = Button(this).apply {
            setText(R.string.connection_check)
            setOnClickListener { checkConnection(status, this) }
        }
        content.addView(title)
        content.addView(status)
        content.addView(check)
        setContentView(content)
    }

    private fun checkConnection(status: TextView, button: Button) {
        if (BuildConfig.API_BASE_URL.isBlank()) {
            status.setText(R.string.connection_unconfigured)
            return
        }

        status.setText(R.string.connection_checking)
        button.isEnabled = false
        network.execute {
            val available = runCatching { isApiAvailable() }.getOrDefault(false)
            runOnUiThread {
                if (!isDestroyed && !isFinishing) {
                    status.setText(if (available) R.string.connection_ok else R.string.connection_error)
                    button.isEnabled = true
                }
            }
        }
    }

    private fun isApiAvailable(): Boolean {
        val url = URL(BuildConfig.API_BASE_URL.trimEnd('/') + "/api/v1/health")
        val connection = url.openConnection() as HttpURLConnection
        return try {
            connection.connectTimeout = 5_000
            connection.readTimeout = 5_000
            connection.instanceFollowRedirects = false
            connection.setRequestProperty("Accept", "application/json")
            if (connection.responseCode != HttpURLConnection.HTTP_OK) return false

            val payload = connection.inputStream.bufferedReader(Charsets.UTF_8).use { it.readText() }
            val health = JSONObject(payload)
            health.optString("service") == "TicketX" && health.optString("status") == "ok"
        } finally {
            connection.disconnect()
        }
    }

    override fun onDestroy() {
        network.shutdownNow()
        super.onDestroy()
    }
}
