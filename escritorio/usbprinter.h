#pragma once

#include <QObject>
#include <QString>

class UsbPrinter : public QObject
{
    Q_OBJECT

public:
    explicit UsbPrinter(QObject *parent = nullptr);

    Q_INVOKABLE QString imprimirEntrada(
        const QString &tipoEntrada,
        int precioCentimos,
        const QString &codigoQr
    );
};
