#include <QGuiApplication>
#include <QQmlApplicationEngine>
#include <QQmlContext>
#include <QQuickStyle>


#include "authservice.h"
#include "eventservice.h"
#include "usbprinter.h"
#include "saleservice.h"
#include "apiconfig.h"

int main(int argc, char *argv[])
{

    QGuiApplication app(argc, argv);

    QQuickStyle::setStyle("Basic");

    AuthService authService;
    EventService eventService;
    UsbPrinter usbPrinter;
    SaleService saleService;


    QQmlApplicationEngine engine;

    // Primero recibimos el token y después consultamos los eventos.
    QObject::connect(
        &authService,
        &AuthService::sesionIniciada,
        &eventService,
        [&authService, &eventService, &saleService]() {
            eventService.setToken(authService.token());
            saleService.setToken(authService.token());

            eventService.cargarEventos();
        }
        );


    engine.rootContext()->setContextProperty(
        "authService",
        &authService
        );

    engine.rootContext()->setContextProperty(
        "eventService",
        &eventService
        );

    engine.rootContext()->setContextProperty(
        "usbPrinter",
        &usbPrinter
        );

    QObject::connect(
        &engine,
        &QQmlApplicationEngine::objectCreationFailed,
        &app,
        []() {
            QCoreApplication::exit(-1);
        },
        Qt::QueuedConnection
        );

    engine.rootContext()->setContextProperty(
        "saleService" ,
        &saleService
    );

    engine.loadFromModule("EventikDesktop", "Main");


    if (engine.rootObjects().isEmpty())
        return -1;

    return app.exec();
}
