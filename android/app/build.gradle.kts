
import java.net.URI

plugins {
    id("com.android.application") version "8.13.2"
    id("org.jetbrains.kotlin.android") version "2.2.20"
    id("org.jetbrains.kotlin.plugin.compose") version "2.2.20"
}

val configuredBaseUrl = providers.gradleProperty("TICKETX_API_BASE_URL").orNull

if (configuredBaseUrl != null) {
    val uri = URI.create(configuredBaseUrl)
    require(
        uri.scheme in listOf("http", "https") &&
                uri.host != null &&
                uri.userInfo == null &&
                uri.query == null &&
                uri.fragment == null &&
                configuredBaseUrl.none { it == '"' || it == '\\' }
    ) {
        "TICKETX_API_BASE_URL debe ser una URL HTTP o HTTPS válida."
    }
}

android {
    namespace = "com.ticketx.app"
    compileSdk = 36

    defaultConfig {
        applicationId = "com.ticketx.app"
        minSdk = 24
        targetSdk = 36
        versionCode = 1
        versionName = "0.1.0"
    }

    buildFeatures {
        buildConfig = true
        compose = true
    }

    buildTypes {
        debug {
            applicationIdSuffix = ".debug"

            val baseUrl = configuredBaseUrl
                ?: "http://10.0.2.2:8080/"

            buildConfigField("String", "API_BASE_URL", "\"$baseUrl\"")
            buildConfigField("String", "LOCAL_DEMO_USERNAME", "\"empleado\"")
            buildConfigField("String", "LOCAL_DEMO_PASSWORD", "\"TicketXLocal2026!\"")
        }

        release {
            val baseUrl = configuredBaseUrl.orEmpty()

            buildConfigField("String", "API_BASE_URL", "\"$baseUrl\"")
            buildConfigField("String", "LOCAL_DEMO_USERNAME", "\"\"")
            buildConfigField("String", "LOCAL_DEMO_PASSWORD", "\"\"")
        }
    }

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
        isCoreLibraryDesugaringEnabled = true
    }
}

kotlin {
    compilerOptions {
        jvmTarget.set(org.jetbrains.kotlin.gradle.dsl.JvmTarget.JVM_17)
    }
}

dependencies {
    // Compose
    implementation(platform("androidx.compose:compose-bom:2025.10.00"))
    implementation("androidx.activity:activity-compose:1.11.0")
    implementation("androidx.core:core-ktx:1.17.0")
    implementation("androidx.compose.ui:ui")
    implementation("androidx.compose.ui:ui-tooling-preview")
    implementation("androidx.compose.material3:material3")
    implementation("androidx.compose.material:material-icons-extended")
    debugImplementation("androidx.compose.ui:ui-tooling")
    coreLibraryDesugaring("com.android.tools:desugar_jdk_libs:2.1.5")

    // Navegación y ViewModel
    implementation("androidx.navigation:navigation-compose:2.8.9")
    implementation("androidx.lifecycle:lifecycle-viewmodel-compose:2.8.7")
    implementation("androidx.lifecycle:lifecycle-viewmodel-ktx:2.8.7")
    implementation("androidx.lifecycle:lifecycle-runtime-compose:2.8.7")

    // API
    implementation("com.squareup.retrofit2:retrofit:2.11.0")
    implementation("com.squareup.retrofit2:converter-gson:2.11.0")
    implementation("com.squareup.okhttp3:logging-interceptor:4.12.0")

    // Sesión
    implementation("androidx.datastore:datastore-preferences:1.1.1")
}
