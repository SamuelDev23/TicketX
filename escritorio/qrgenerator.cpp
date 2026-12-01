#include "qrgenerator.h"
#include "qrcodegen.hpp"

#include <QByteArray>
#include <QPainter>

#include <stdexcept>

QImage QrGenerator::crear(const QString &codigo)
{
    if(codigo.isEmpty()) {
        throw std::invalid_argument(
            "El código de la entrada está vacío."
            );
    }

    const QByteArray contenido = codigo.toUtf8();

    if (contenido.contains('\0')) {
        throw std::invalid_argument(
            "El código contine caracteres no admitidos."
            );
    }

    const qrcodegen::QrCode qr =
        qrcodegen::QrCode::encodeText(
            contenido.constData(),
        qrcodegen::QrCode::Ecc::MEDIUM
        );

    const int modulos = qr.getSize();

    const int margen = 4;
    const int modulosTotales = modulos + margen * 2;
    const int anchoMaximo = 280;

    const int escala = anchoMaximo / modulosTotales;

    if (escala < 3){
        throw std::runtime_error(
            "El código es demasiado grande para imprimirlo"
            "con esta configuración"
            );
    }

    const int lado = modulosTotales * escala;

    QImage imagen(lado, lado, QImage::Format_RGB32);

    if(imagen.isNull()) {
        throw std::runtime_error(
            "No se ha podido crear el QR"
            );
    }

    imagen.fill(Qt::white);

    QPainter painter(&imagen);
    painter.setRenderHint(QPainter::Antialiasing, false);

    for(int y = 0; y < modulos; ++y){
        for(int x = 0; x < modulos; ++x){
            if(qr.getModule(x,y)){
                painter.fillRect(
                    (x+margen) * escala,
                    (y+margen) * escala,
                    escala,
                    escala,
                    Qt::black
                    );
            }
        }
    }

    painter.end();

    return imagen;

}

