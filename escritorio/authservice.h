#pragma once

#include <QObject>
#include <QString>
#include <QNetworkAccessManager>
#include "apiconfig.h"

class AuthService : public QObject
{
    Q_OBJECT

    Q_PROPERTY(bool autenticado
                   READ autenticado
                       NOTIFY sesionChanged)

    Q_PROPERTY(bool procesando
                   READ procesando
                       NOTIFY procesandoChanged)

    Q_PROPERTY(QString error
                   READ error
                       NOTIFY errorChanged)

    Q_PROPERTY(QString nombre
                   READ nombre
                       NOTIFY sesionChanged)

public:
    explicit AuthService(QObject *parent = nullptr);

    bool autenticado() const;
    bool procesando() const;
    QString error() const;
    QString nombre() const;

    // Uso desde C++: no exponemos el token como propiedad de QML.
    QString token() const;
    void setToken(const QString &token);


    Q_INVOKABLE void iniciarSesion(
        const QString &correo,
        const QString &password
        );

signals:
    void sesionChanged();
    void procesandoChanged();
    void errorChanged();

    // Se emite cuando ya hemos recibido y guardado el token.
    void sesionIniciada();

private:
    QNetworkAccessManager m_network;

    QString m_token;
    QString m_nombre;
    QString m_error;

    bool m_procesando = false;

    QString m_baseUrl = ApiConfig::BASE_URL;
};