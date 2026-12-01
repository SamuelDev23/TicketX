#pragma once

#include <QObject>
#include <QString>
#include <QVariantList>
#include <QJsonObject>
#include <QNetworkAccessManager>

#include "apiconfig.h"

#include <functional>

class EventService : public QObject
{
    Q_OBJECT

    Q_PROPERTY(QVariantList eventos
                   READ eventos
                       NOTIFY eventosChanged)

    Q_PROPERTY(bool cargando
                   READ cargando
                       NOTIFY cargandoChanged)

    Q_PROPERTY(QString error
                   READ error
                       NOTIFY errorChanged)

public:
    explicit EventService(QObject *parent = nullptr);

    QVariantList eventos() const;
    bool cargando() const;
    QString error() const;
    void setToken(const QString &token);

    Q_INVOKABLE void cargarEventos();
    Q_INVOKABLE void comprobarHealth();

signals:
    void eventosChanged();
    void cargandoChanged();
    void errorChanged();

    void healthResultado(bool correcto, QString mensaje);

private:
    void obtenerJson(
        const QString &ruta,
        std::function<void(QJsonObject)> alRecibir
        );

    void cargarSiguienteTarifa();
    void finalizarConError(const QString &mensaje);

    QNetworkAccessManager m_network;

    QVariantList m_eventos;
    QVariantList m_eventosEnCarga;

    int m_indiceEvento = 0;
    bool m_cargando = false;
    QString m_error;
    QString m_token;

    QString m_baseUrl = ApiConfig::BASE_URL;
};