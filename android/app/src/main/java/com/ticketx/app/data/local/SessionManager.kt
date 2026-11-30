package com.ticketx.app.data.local

import android.content.Context
import android.content.SharedPreferences
import com.ticketx.app.domain.model.Usuario

class SessionManager(context: Context) {

    private val prefs: SharedPreferences =
        context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE)

    companion object {
        private const val PREF_NAME = "ticketx_session"
        private const val KEY_TOKEN = "auth_token"
        private const val KEY_USER_ID = "user_id"
        private const val KEY_USER_NAME = "user_name"
        private const val KEY_USER_EMAIL = "user_email"
        private const val KEY_USER_ROLE = "user_role"
    }

    fun saveAuthToken(token: String) {
        prefs.edit().putString(KEY_TOKEN, token).apply()
    }

    fun getAuthToken(): String? {
        return prefs.getString(KEY_TOKEN, null)
    }

    fun saveUser(usuario: Usuario) {
        prefs.edit()
            .putLong(KEY_USER_ID, usuario.id)
            .putString(KEY_USER_NAME, "${usuario.nombre} ${usuario.apellidos}")
            .putString(KEY_USER_EMAIL, usuario.correo)
            .putString(KEY_USER_ROLE, usuario.rol)
            .apply()
    }

    fun getUser(): Usuario? {
        val id = prefs.getLong(KEY_USER_ID, -1L)
        if (id == -1L) return null
        val fullName = prefs.getString(KEY_USER_NAME, "") ?: ""
        val parts = fullName.split(" ", limit = 2)
        val nombre = parts.getOrNull(0) ?: ""
        val apellidos = parts.getOrNull(1) ?: ""
        val correo = prefs.getString(KEY_USER_EMAIL, "") ?: ""
        val rol = prefs.getString(KEY_USER_ROLE, "") ?: ""
        return Usuario(id, nombre, apellidos, correo, rol)
    }

    fun clear() {
        prefs.edit().clear().apply()
    }
}
