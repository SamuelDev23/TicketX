#pragma once

#include <QObject>
#include <QString>
#include <QVariantList>
#include <QNetworkAccessManager>

#include "apiconfig.h"

class SaleService : public QObject
{
    Q_OBJECT

    Q_PROPERTY(bool procesando
                   READ procesando
                       NOTIFY procesandoChanged)

public:
    explicit SaleService(QObject *parent = nullptr);

    bool procesando() const;
    void setToken(const QString &token);

    Q_INVOKABLE void vender(
        int eventoId,
        int tipoId,
        int cantidad
        );

signals:
    void procesandoChanged();
    void ventaCorrecta(QVariantList entradas);
    void ventaFallida(QString mensaje);

private:
    QNetworkAccessManager m_network;
    QString m_token;
    bool m_procesando = false;

    QString m_baseUrl = ApiConfig::BASE_URL;
};
