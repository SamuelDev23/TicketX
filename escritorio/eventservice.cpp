#include "eventservice.h"

#include <QJsonArray>
#include <QJsonDocument>
#include <QJsonParseError>
#include <QNetworkReply>
#include <QNetworkRequest>
#include <QUrl>
#include <QtNumeric>

EventService::EventService(QObject *parent)
    : QObject(parent)
{
}

QVariantList EventService::eventos() const
{
    return m_eventos;
}

bool EventService::cargando() const
{
    return m_cargando;
}

QString EventService::error() const
{
    return m_error;
}

void EventService::finalizarConError(const QString &mensaje)
{
    m_error = mensaje;
    m_cargando = false;
    m_eventosEnCarga.clear();

    emit errorChanged();
    emit cargandoChanged();
}

// Realiza una petición GET y comprueba la respuesta del backend.
void EventService::obtenerJson(
    const QString &ruta,
    std::function<void(QJsonObject)> alRecibir
    ) {
    QNetworkRequest request{
        QUrl(m_baseUrl + ruta)
    };

    request.setRawHeader("Accept", "application/json");
    request.setRawHeader("Authorization" ,
                         QByteArray("Bearer ") + m_token.toUtf8()
                         );
    request.setTransferTimeout(10000);

    QNetworkReply *reply = m_network.get(request);

    connect(
        reply,
        &QNetworkReply::finished,
        this,
        [this, reply, alRecibir]() {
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

            if (errorRed != QNetworkReply::NoError
                || estado < 200
                || estado >= 300) {
                QString detalle =
                    respuesta.value("mensaje").toString();

                if (detalle.isEmpty())
                    detalle = errorTexto;

                finalizarConError(
                    QString("Error HTTP %1: %2")
                        .arg(estado)
                        .arg(detalle)
                    );
                return;
            }

            if (!jsonValido) {
                finalizarConError(
                    "La API no devolvió un objeto JSON válido."
                    );
                return;
            }

            if (!respuesta.value("correcto").toBool()) {
                finalizarConError(
                    respuesta.value("mensaje").toString(
                        "La API indicó que la operación falló."
                        )
                    );
                return;
            }

            alRecibir(respuesta);
        }
        );
}

void EventService::cargarEventos()
{
    if (m_cargando)
        return;

    m_cargando = true;
    m_error.clear();
    m_eventosEnCarga.clear();
    m_indiceEvento = 0;

    emit cargandoChanged();
    emit errorChanged();

    obtenerJson("/eventos", [this](QJsonObject respuesta) {
        if (!respuesta.value("eventos").isArray()) {
            finalizarConError(
                "La respuesta no contiene la lista de eventos."
                );
            return;
        }

        const QJsonArray eventos =
            respuesta.value("eventos").toArray();

        for (const QJsonValue &valor : eventos) {
            if (!valor.isObject()) {
                finalizarConError("Un evento no es válido.");
                return;
            }

            QVariantMap evento = valor.toObject().toVariantMap();

            // Los IDs pueden llegar como números o como texto.
            bool idValido = false;
            const qulonglong id =
                evento.value("id").toString().toULongLong(&idValido);

            if (!idValido
                || id == 0
                || evento.value("nombre").toString().isEmpty()) {
                finalizarConError(
                    "Un evento no contiene un ID o nombre válido."
                    );
                return;
            }

            // Conservamos los IDs como texto para no perder precisión.
            evento["id"] = QString::number(id);
            evento["tipos_entrada"] = QVariantList();

            m_eventosEnCarga.append(evento);
        }

        cargarSiguienteTarifa();
    });
}

void EventService::cargarSiguienteTarifa()
{
    // Solo publicamos la nueva lista cuando tiene todas sus tarifas.
    if (m_indiceEvento >= m_eventosEnCarga.size()) {
        m_eventos = m_eventosEnCarga;
        m_eventosEnCarga.clear();
        m_cargando = false;

        emit eventosChanged();
        emit cargandoChanged();
        return;
    }

    const QVariantMap evento =
        m_eventosEnCarga.at(m_indiceEvento).toMap();

    const QString eventoId = evento.value("id").toString();

    obtenerJson(
        "/eventos/" + eventoId + "/tipos-entrada",
        [this, eventoId](QJsonObject respuesta) {
            if (!respuesta.value("tipos_entrada").isArray()) {
                finalizarConError(
                    "La respuesta no contiene los tipos de entrada."
                    );
                return;
            }

            QVariantList tipos;

            for (const QJsonValue &valor :
                 respuesta.value("tipos_entrada").toArray()) {
                if (!valor.isObject()) {
                    finalizarConError(
                        "Un tipo de entrada no es válido."
                        );
                    return;
                }

                QVariantMap tipo = valor.toObject().toVariantMap();

                bool idValido = false;
                const qulonglong id =
                    tipo.value("id").toString().toULongLong(&idValido);

                bool precioValido = false;
                const double precio =
                    tipo.value("precio").toString()
                        .toDouble(&precioValido);

                if (!idValido
                    || id == 0
                    || tipo.value("nombre").toString().isEmpty()
                    || !precioValido
                    || !qIsFinite(precio)
                    || precio < 0
                    || tipo.value("evento_id").toString() != eventoId) {
                    finalizarConError(
                        "Un tipo de entrada contiene datos incorrectos."
                        );
                    return;
                }

                tipo["id"] = QString::number(id);
                tipo["evento_id"] = eventoId;

                tipos.append(tipo);
            }

            QVariantMap evento =
                m_eventosEnCarga.at(m_indiceEvento).toMap();

            evento["tipos_entrada"] = tipos;
            m_eventosEnCarga[m_indiceEvento] = evento;

            ++m_indiceEvento;
            cargarSiguienteTarifa();
        }
        );
}

void EventService::comprobarHealth()
{
    QNetworkRequest request{
        QUrl(m_baseUrl + "/health")
    };

    request.setRawHeader("Accept", "application/json");
    request.setTransferTimeout(5000);

    QNetworkReply *reply = m_network.get(request);

    connect(reply, &QNetworkReply::finished, this, [this, reply]() {
        const int estado = reply->attribute(
                                    QNetworkRequest::HttpStatusCodeAttribute
                                    ).toInt();

        const auto errorRed = reply->error();
        const QString errorTexto = reply->errorString();
        const QString cuerpo =
            QString::fromUtf8(reply->readAll());

        reply->deleteLater();

        const bool correcto =
            errorRed == QNetworkReply::NoError
            && estado >= 200
            && estado < 300;

        QString mensaje;

        if (estado > 0) {
            mensaje = QString("HTTP %1\n%2")
            .arg(estado)
                .arg(cuerpo.left(500));
        } else {
            mensaje = "No se pudo conectar: " + errorTexto;
        }

        emit healthResultado(correcto, mensaje);
    });
}

void EventService::setToken(const QString &token)
{
    m_token = token;
}