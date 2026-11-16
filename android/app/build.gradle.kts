import java.net.URI

plugins {
    id("com.android.application") version "8.13.2"
    id("org.jetbrains.kotlin.android") version "2.2.20"
}

val configuredBaseUrl = providers.gradleProperty("TICKETX_API_BASE_URL").orNull
if (configuredBaseUrl != null) {
    val uri = URI.create(configuredBaseUrl)
    require(
        uri.scheme == "https" && uri.host != null && uri.userInfo == null &&
            uri.query == null && uri.fragment == null &&
            configuredBaseUrl.none { it == '"' || it == '\\' }
    ) { "TICKETX_API_BASE_URL debe ser una URL HTTPS sin credenciales, consulta ni fragmento." }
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
    }

    buildTypes {
        debug {
            applicationIdSuffix = ".debug"
            val baseUrl = configuredBaseUrl ?: "http://10.0.2.2:8080"
            buildConfigField("String", "API_BASE_URL", "\"$baseUrl\"")
        }
        release {
            val baseUrl = configuredBaseUrl.orEmpty()
            buildConfigField("String", "API_BASE_URL", "\"$baseUrl\"")
        }
    }

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }
}

kotlin {
    compilerOptions {
        jvmTarget.set(org.jetbrains.kotlin.gradle.dsl.JvmTarget.JVM_17)
    }
}
