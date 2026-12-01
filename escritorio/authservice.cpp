#include "authservice.h"

#include <QJsonDocument>
#include <QJsonObject>
#include <QJsonParseError>
#include <QNetworkReply>
#include <QNetworkRequest>
#include <QUrl>

AuthService::AuthService(QObject *parent)
    : QObject(parent)
{
}

bool AuthService::autenticado() const
{
    return !m_token.isEmpty();
}

bool AuthService::procesando() const
{
    return m_procesando;
}

QString AuthService::error() const
{
    return m_error;
}

QString AuthService::nombre() const
{
    return m_nombre;
}

QString AuthService::token() const
{
    return m_token;
}

void AuthService::iniciarSesion(
    const QString &correo,
    const QString &password
    ) {
    // Evitamos enviar varias peticiones por pulsaciones repetidas.
    if (m_procesando || autenticado())
        return;

    m_error.clear();

    if (correo.trimmed().isEmpty() || password.isEmpty()) {
        m_error = "Introduce el correo y la contraseña.";
        emit errorChanged();
        return;
    }

    m_procesando = true;

    emit errorChanged();
    emit procesandoChanged();

    QNetworkRequest request{
        QUrl(m_baseUrl + "/auth/login")
    };

    request.setHeader(
        QNetworkRequest::ContentTypeHeader,
        "application/json"
        );

    request.setRawHeader("Accept", "application/json");
    request.setTransferTimeout(10000);

    // Nombres exactos que espera el controlador Auth.
    QJsonObject datos;
    datos["correo"] = correo.trimmed();
    datos["password"] = password;

    QNetworkReply *reply = m_network.post(
        request,
        QJsonDocument(datos).toJson(QJsonDocument::Compact)
        );

    connect(reply, &QNetworkReply::finished, this, [this, reply]() {
        const int estado = reply->attribute(
                                    QNetworkRequest::HttpStatusCodeAttribute
                                    ).toInt();

        const auto errorRed = reply->error();
        const QString errorTexto = reply->errorString();
        const QByteArray contenido = reply->readAll();

        reply->deleteLater();

        QJsonParseError errorJson;
        const QJsonDocument documento =
            QJsonDocument::fromJson(contenido, &errorJson);

        const bool jsonValido =
            errorJson.error == QJsonParseError::NoError
            && documento.isObject();

        const QJsonObject respuesta =
            jsonValido ? documento.object() : QJsonObject();

        bool accesoCorrecto = false;

        if (errorRed != QNetworkReply::NoError
            || estado < 200
            || estado >= 300) {
            // El login devuelve "error"; otros endpoints usan "mensaje".
            m_error = respuesta.value("error").toString();

            if (m_error.isEmpty())
                m_error = respuesta.value("mensaje").toString();

            if (m_error.isEmpty()) {
                m_error = estado == 0
                              ? "No se pudo conectar con el servidor: " + errorTexto
                              : QString("No se pudo iniciar sesión. HTTP %1")
                                    .arg(estado);
            }
        } else if (!jsonValido) {
            m_error = "El servidor no devolvió un JSON válido.";
        } else {
            const QString tokenRecibido =
                respuesta.value("token").toString().trimmed();

            const QJsonObject usuario =
                respuesta.value("usuario").toObject();

            const QString rol = usuario.value("rol").toString();

            if (tokenRecibido.isEmpty()) {
                m_error = "La respuesta no contiene un token.";
            } else if (rol != "empleado" && rol != "administrador") {
                m_error = "La cuenta no tiene permisos para la taquilla.";
            } else {
                m_token = tokenRecibido;
                m_nombre = usuario.value("nombre").toString();
                accesoCorrecto = true;
            }
        }

        m_procesando = false;

        emit errorChanged();
        emit procesandoChanged();

        if (accesoCorrecto) {
            emit sesionChanged();
            emit sesionIniciada();
        }
    });
}
