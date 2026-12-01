#include "saleservice.h"

#include <QJsonArray>
#include <QJsonDocument>
#include <QJsonObject>
#include <QJsonParseError>
#include <QNetworkReply>
#include <QNetworkRequest>
#include <QSet>
#include <QUrl>

SaleService::SaleService(QObject *parent)
    : QObject(parent)
{
}

bool SaleService::procesando() const
{
    return m_procesando;
}

void SaleService::setToken(const QString &token)
{
    m_token = token;
}

void SaleService::vender(
    int eventoId,
    int tipoId,
    int cantidad
    ) {
    if (m_procesando)
        return;

    if (m_token.isEmpty()
        || eventoId <= 0
        || tipoId <= 0
        || cantidad < 1
        || cantidad > 10) {
        emit ventaFallida(
            "Falta la sesión o los datos de venta no son válidos."
            );
        return;
    }

    QNetworkRequest request{
        QUrl(m_baseUrl + "/entradas/vender")
    };

    request.setHeader(
        QNetworkRequest::ContentTypeHeader,
        "application/json"
        );

    request.setRawHeader("Accept", "application/json");

    request.setRawHeader(
        "Authorization",
        QByteArray("Bearer ") + m_token.toUtf8()
        );

    request.setTransferTimeout(15000);

    // Estructura exacta que espera Entradas::vender().
    QJsonObject tipo;
    tipo["tipo_id"] = tipoId;
    tipo["cantidad"] = cantidad;

    QJsonArray entradas;
    entradas.append(tipo);

    QJsonObject datos;
    datos["id_evento"] = eventoId;
    datos["entradas"] = entradas;

    m_procesando = true;
    emit procesandoChanged();

    QNetworkReply *reply = m_network.post(
        request,
        QJsonDocument(datos).toJson(QJsonDocument::Compact)
        );

    connect(
        reply,
        &QNetworkReply::finished,
        this,
        [this, reply, eventoId, tipoId, cantidad]() {
            const int estado = reply->attribute(
                                        QNetworkRequest::HttpStatusCodeAttribute
                                        ).toInt();

            const auto errorRed = reply->error();
            const QByteArray contenido = reply->readAll();

            reply->deleteLater();

            m_procesando = false;
            emit procesandoChanged();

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
                    respuesta.value("error").toString();

                if (detalle.isEmpty())
                    detalle = respuesta.value("mensaje").toString();

                if (detalle.isEmpty())
                    detalle = "No se pudo confirmar el resultado.";

                emit ventaFallida(
                    QString("HTTP %1: %2\n"
                            "Comprueba la operación en el backend "
                            "antes de repetirla.")
                        .arg(estado)
                        .arg(detalle)
                    );
                return;
            }

            if (!jsonValido
                || !respuesta.value("correcto").toBool()
                || !respuesta.value("entradas").isObject()) {
                emit ventaFallida(
                    "Respuesta de venta no válida. "
                    "Comprueba si se crearon entradas antes de repetir."
                    );
                return;
            }

            // La lista está dentro de entradas.entradas.
            const QJsonObject resultado =
                respuesta.value("entradas").toObject();

            const QJsonArray lista =
                resultado.value("entradas").toArray();

            if (resultado.value("id_evento").toVariant().toInt()
                    != eventoId
                || resultado.value("total_entradas").toVariant().toInt()
                       != cantidad
                || lista.size() != cantidad) {
                emit ventaFallida(
                    "La respuesta no coincide con la venta solicitada. "
                    "Comprueba la operación en el backend."
                    );
                return;
            }

            QVariantList entradasRecibidas;
            QSet<QString> codigos;

            for (const QJsonValue &valor : lista) {
                const QJsonObject entrada = valor.toObject();
                const QString codigo =
                    entrada.value("codigo_qr").toString();

                if (!valor.isObject()
                    || codigo.isEmpty()
                    || codigos.contains(codigo)
                    || entrada.value("tipo_id").toVariant().toInt()
                           != tipoId) {
                    emit ventaFallida(
                        "Una entrada recibida no es válida. "
                        "Comprueba la operación en el backend."
                        );
                    return;
                }

                codigos.insert(codigo);
                entradasRecibidas.append(entrada.toVariantMap());
            }

            emit ventaCorrecta(entradasRecibidas);
        }
        );
}
