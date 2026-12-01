#include "usbprinter.h"
#include "qrgenerator.h"

#include <QByteArray>
#include <QDateTime>
#include <QImage>
#include <QtGlobal>

#include <exception>
#include <libusb.h>

UsbPrinter::UsbPrinter(QObject *parent)
    : QObject(parent)
{
}

QString UsbPrinter::imprimirEntrada(
    const QString &tipoEntrada,
    int precioCentimos,
    const QString &codigoQr
    ) {
    if (tipoEntrada.trimmed().isEmpty()
        || precioCentimos < 0
        || codigoQr.isEmpty()) {
        return "Error: los datos de la entrada no son válidos.";
    }

    // 1. Generamos la imagen con el código exacto del backend.
    QImage imagen;

    try {
        imagen = QrGenerator::crear(codigoQr);
    } catch (const std::exception &error) {
        return QString("Error: no se pudo generar el QR: %1")
        .arg(QString::fromUtf8(error.what()));
    }

    if (imagen.isNull()) {
        return "Error: la imagen del QR está vacía.";
    }

    // No redimensionamos el resultado:
    // QrGenerator ya calcula módulos de tamaño entero
    // y conserva el margen blanco alrededor del código.

    // 2. Convertimos la imagen a puntos ESC/POS.
    const int ancho = imagen.width();
    const int alto = imagen.height();
    const int bytesPorFila = (ancho + 7) / 8;

    QByteArray raster(bytesPorFila * alto, '\0');

    for (int y = 0; y < alto; ++y) {
        for (int x = 0; x < ancho; ++x) {
            if (qGray(imagen.pixel(x, y)) < 128) {
                const int posicion =
                    y * bytesPorFila + x / 8;

                const auto actual =
                    static_cast<unsigned char>(
                        raster.at(posicion)
                        );

                raster[posicion] = static_cast<char>(
                    actual | (0x80 >> (x % 8))
                    );
            }
        }
    }

    // 3. Convertimos el nombre de la tarifa a texto ASCII.
    // Evitamos enviar caracteres de control a la impresora.
    const QString tipoNormalizado =
        tipoEntrada.normalized(QString::NormalizationForm_D);

    QByteArray tipoAscii;

    for (const QChar caracter : tipoNormalizado) {
        const auto categoria = caracter.category();

        if (categoria == QChar::Mark_NonSpacing
            || categoria == QChar::Mark_SpacingCombining
            || categoria == QChar::Mark_Enclosing) {
            continue;
        }

        const ushort codigo = caracter.unicode();

        tipoAscii.append(
            codigo >= 32 && codigo <= 126
                ? static_cast<char>(codigo)
                : '?'
            );
    }

    // 4. Montamos el ticket.
    QByteArray datos;

    datos.append("\x1b\x40", 2);
    datos.append("\x1b\x61\x01", 3);

    datos.append("EVENTIK\nENTRADA\n\n");

    datos.append("Tipo: ");
    datos.append(tipoAscii);

    QString precioTexto =
        QString::number(precioCentimos / 100.0, 'f', 2);

    precioTexto.replace('.', ',');

    datos.append("\nPrecio: ");
    datos.append(precioTexto.toLatin1());
    datos.append(" EUR\n");

    // Esta es la fecha de impresión, no la fecha del evento.
    datos.append("Impresion: ");

    datos.append(
        QDateTime::currentDateTime()
            .toString("dd/MM/yyyy HH:mm")
            .toLatin1()
        );

    datos.append("\n\n");

    // Comando GS v 0 para imprimir la imagen.
    datos.append("\x1d\x76\x30\x00", 4);

    datos.append(
        static_cast<char>(bytesPorFila & 255)
        );

    datos.append(
        static_cast<char>((bytesPorFila >> 8) & 255)
        );

    datos.append(
        static_cast<char>(alto & 255)
        );

    datos.append(
        static_cast<char>((alto >> 8) & 255)
        );

    datos.append(raster);

    datos.append("\nConserva tu entrada\n\n\n\n");

    datos.append("\x1b\x61\x00", 3);

    // 5. Abrimos la impresora.
    libusb_context *contexto = nullptr;

    int resultado = libusb_init(&contexto);

    if (resultado != LIBUSB_SUCCESS) {
        return QString("Error: no se pudo iniciar libusb: %1")
        .arg(
            QString::fromLatin1(
                libusb_error_name(resultado)
                )
            );
    }

    libusb_device_handle *impresora =
        libusb_open_device_with_vid_pid(
            contexto,
            0x0416,
            0x5011
            );

    if (!impresora) {
        libusb_exit(contexto);

        return "Error: no se pudo abrir la impresora. "
               "Comprueba USB, alimentación y controlador.";
    }

    resultado = libusb_claim_interface(impresora, 0);

    if (resultado != LIBUSB_SUCCESS) {
        const QString detalle =
            QString::fromLatin1(
                libusb_error_name(resultado)
                );

        libusb_close(impresora);
        libusb_exit(contexto);

        return "Error: no se pudo acceder a la interfaz USB: "
               + detalle;
    }

    // 6. Enviamos una entrada, sin reintentos automáticos.
    qsizetype posicion = 0;
    QString errorEnvio;

    while (posicion < datos.size()) {
        const int longitud = static_cast<int>(
            qMin<qsizetype>(
                1024,
                datos.size() - posicion
                )
            );

        int enviados = 0;

        resultado = libusb_bulk_transfer(
            impresora,
            0x06,
            reinterpret_cast<unsigned char *>(
                datos.data() + posicion
                ),
            longitud,
            &enviados,
            5000
            );

        if (resultado != LIBUSB_SUCCESS) {
            errorEnvio = QString(
                             "Error: fallo durante el envío USB: %1. "
                             "La entrada podría haberse impreso parcialmente."
                             ).arg(
                                 QString::fromLatin1(
                                     libusb_error_name(resultado)
                                     )
                                 );

            break;
        }

        if (enviados <= 0) {
            errorEnvio =
                "Error: la impresora no aceptó más datos.";
            break;
        }

        posicion += enviados;
    }

    // 7. Liberamos los recursos.
    libusb_release_interface(impresora, 0);
    libusb_close(impresora);
    libusb_exit(contexto);

    if (!errorEnvio.isEmpty())
        return errorEnvio;

    return "Entrada enviada por USB. Comprueba el papel.";
}
