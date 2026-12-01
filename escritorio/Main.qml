import QtQuick
import QtQuick.Controls
import QtQuick.Layouts

ApplicationWindow {
    id: app

    width: 1200
    height: 800
    minimumWidth: 1050
    minimumHeight: 740

    visible: true
    title: "Eventik · Taquilla"
    color: "#10131c"

    // 0: selección de evento. 1: venta.
    property int pantalla: 0

    property var eventoSeleccionado: null
    property var tipoSeleccionado: null
    property var entradasVendidas: []

    property int cantidad: 1
    property int siguienteEntrada: 0

    property bool ventaBloqueada: false
    property bool imprimiendo: false
    property bool impresionCompletada: false

    property string mensajeVenta: ""
    property bool errorVenta: false

    // Conservamos la tarifa de la operación que vamos a imprimir.
    property string tipoOperacion: ""
    property int precioOperacionCentimos: 0

    // ==========================================
    // SELECCIÓN DEL EVENTO
    // ==========================================

    function seleccionarEvento(evento) {
        if (ventaBloqueada
            || saleService.procesando
            || imprimiendo) {
            return
        }

        eventoSeleccionado = evento
        tipoSeleccionado = null
        cantidad = 1

        entradasVendidas = []
        siguienteEntrada = 0

        impresionCompletada = false
        mensajeVenta = ""
        errorVenta = false

        pantalla = 1
    }

    // ==========================================
    // REGISTRO DE LA VENTA
    // ==========================================

    function confirmarVenta() {
        if (!authService.autenticado
            || !eventoSeleccionado
            || !tipoSeleccionado
            || ventaBloqueada
            || saleService.procesando
            || imprimiendo) {
            return
        }

        const eventoId = Number(eventoSeleccionado.id)
        const tipoId = Number(tipoSeleccionado.id)
        const precio = Math.round(
            Number(tipoSeleccionado.precio) * 100
        )

        if (!Number.isSafeInteger(eventoId)
            || eventoId <= 0
            || eventoId > 2147483647
            || !Number.isSafeInteger(tipoId)
            || tipoId <= 0
            || tipoId > 2147483647
            || !Number.isSafeInteger(precio)
            || precio < 0
            || precio > 2147483647
            || cantidad < 1
            || cantidad > 10) {
            errorVenta = true
            mensajeVenta = "Los datos de la venta no son válidos."
            return
        }

        tipoOperacion = tipoSeleccionado.nombre
        precioOperacionCentimos = precio

        ventaBloqueada = true
        impresionCompletada = false
        entradasVendidas = []
        siguienteEntrada = 0

        mensajeVenta = "Registrando entradas…"
        errorVenta = false

        saleService.vender(
            eventoId,
            tipoId,
            cantidad
        )
    }

    // ==========================================
    // IMPRESIÓN DE LAS ENTRADAS RECIBIDAS
    // ==========================================

    function imprimirEntradas() {
        if (imprimiendo
            || entradasVendidas.length === 0
            || impresionCompletada) {
            return
        }

        imprimiendo = true
        mensajeVenta = "Enviando entradas a la impresora…"
        errorVenta = false

        // Permite actualizar la interfaz antes del envío USB.
        Qt.callLater(function() {
            try {
                while (
                    app.siguienteEntrada < app.entradasVendidas.length
                ) {
                    const entrada =
                        app.entradasVendidas[app.siguienteEntrada]

                    if (!entrada
                        || typeof entrada.codigo_qr !== "string"
                        || entrada.codigo_qr.length === 0) {
                        app.errorVenta = true
                        app.mensajeVenta =
                            "Una entrada no contiene un código QR."
                            + "\nLa venta ya está registrada."
                            + " No vuelvas a crearla."

                        return
                    }

                    const resultado = usbPrinter.imprimirEntrada(
                        app.tipoOperacion,
                        app.precioOperacionCentimos,
                        entrada.codigo_qr
                    )

                    if (resultado.indexOf("Error:") === 0) {
                        app.errorVenta = true

                        app.mensajeVenta = resultado
                            + "\nEntradas enviadas completamente: "
                            + app.siguienteEntrada
                            + ". La venta ya está registrada."
                            + " Comprueba el papel antes de repetir."

                        return
                    }

                    app.siguienteEntrada++
                }

                app.impresionCompletada = true

                app.mensajeVenta = app.entradasVendidas.length
                    + (app.entradasVendidas.length === 1
                       ? " entrada enviada."
                       : " entradas enviadas.")
                    + " Comprueba el papel."

                app.cantidad = 1
                app.impresionCompletada = false
                app.ventaBloqueada = false

            } catch (error) {
                app.errorVenta = true

                app.mensajeVenta =
                    "Error al preparar o enviar la impresión: "
                    + String(error)
                    + "\nLa venta ya está registrada."
                    + " No vuelvas a crearla."
            } finally {
                app.imprimiendo = false
            }
        })
    }

    // ==========================================
    // PREPARAR LA SIGUIENTE VENTA
    // ==========================================

    function nuevaVenta() {
        if (!impresionCompletada
            || imprimiendo
            || saleService.procesando) {
            return
        }

        // Conservamos el evento y la tarifa seleccionados.
        cantidad = 1

        entradasVendidas = []
        siguienteEntrada = 0

        tipoOperacion = ""
        precioOperacionCentimos = 0

        mensajeVenta = ""
        errorVenta = false

        impresionCompletada = false
        ventaBloqueada = false
    }

    // ==========================================
    // RESPUESTAS DEL SERVICIO DE VENTAS
    // ==========================================

    Connections {
        target: saleService

        function onVentaCorrecta(entradas) {
            app.entradasVendidas = entradas
            app.siguienteEntrada = 0
            app.errorVenta = false

            app.imprimirEntradas()
        }

        function onVentaFallida(mensaje) {
            app.errorVenta = true
            app.mensajeVenta = mensaje

            // Conservamos el bloqueo para evitar duplicar
            // una operación cuyo resultado debamos revisar.
        }
    }

    // ==========================================
    // LOGIN
    // ==========================================

    Dialog {
        id: loginDialog

        anchors.centerIn: parent
        width: Math.min(420, app.width - 40)

        title: "Acceso a taquilla"
        modal: true
        closePolicy: Popup.NoAutoClose

        visible: !authService.autenticado

        function enviarLogin() {
            if (authService.procesando
                || correoLogin.text.trim().length === 0
                || passwordLogin.text.length === 0) {
                return
            }

            authService.iniciarSesion(
                correoLogin.text,
                passwordLogin.text
            )

            passwordLogin.clear()
        }

        contentItem: ColumnLayout {
            spacing: 14

            Label {
                text: "Introduce tu cuenta de empleado o administrador."
                wrapMode: Text.WordWrap
                Layout.fillWidth: true
            }

            Label {
                text: "Correo"
            }

            TextField {
                id: correoLogin

                Layout.fillWidth: true

                placeholderText: "Correo del trabajador"
                inputMethodHints: Qt.ImhEmailCharactersOnly
                enabled: !authService.procesando

                onAccepted: passwordLogin.forceActiveFocus()
            }

            Label {
                text: "Contraseña"
            }

            TextField {
                id: passwordLogin

                Layout.fillWidth: true

                echoMode: TextInput.Password
                enabled: !authService.procesando

                onAccepted: {
                    if (botonEntrar.enabled)
                        loginDialog.enviarLogin()
                }
            }

            Label {
                text: authService.error
                visible: text.length > 0

                color: "#d64055"
                wrapMode: Text.WordWrap
                Layout.fillWidth: true
            }

            Button {
                id: botonEntrar

                Layout.fillWidth: true
                implicitHeight: 48

                text: authService.procesando
                      ? "Iniciando sesión…"
                      : "Entrar"

                enabled: !authService.procesando
                         && correoLogin.text.trim().length > 0
                         && passwordLogin.text.length > 0

                onClicked: loginDialog.enviarLogin()
            }
        }
    }

    // ==========================================
    // NAVEGACIÓN ENTRE PANTALLAS
    // ==========================================

    StackLayout {
        anchors.fill: parent

        currentIndex: app.pantalla
        enabled: authService.autenticado

        // Pantalla 0: selección de evento.
        EventsPage {
            eventos: eventService.eventos
            nombreEmpleado: authService.nombre

            cargando: eventService.cargando
            errorCarga: eventService.error

            onEventoElegido: function(evento) {
                app.seleccionarEvento(evento)
            }

            onActualizarSolicitado: {
                eventService.cargarEventos()
            }

            onHealthSolicitado: {
                eventService.comprobarHealth()
            }
        }

        // Pantalla 1: tarifas, cantidad y cobro.
        SalePage {
            evento: app.eventoSeleccionado
            tipoSeleccionado: app.tipoSeleccionado
            cantidad: app.cantidad

            procesando: saleService.procesando || app.imprimiendo
            bloqueada: app.ventaBloqueada
            impresionCompletada: app.impresionCompletada

            mensaje: app.mensajeVenta
            hayError: app.errorVenta

            onVolverSolicitado: {
                if (!app.ventaBloqueada
                    && !saleService.procesando
                    && !app.imprimiendo) {
                    app.pantalla = 0
                }
            }

            onTipoElegido: function(tipo) {
                if (app.ventaBloqueada
                    || saleService.procesando
                    || app.imprimiendo) {
                    return
                }

                app.tipoSeleccionado = tipo
                app.mensajeVenta = ""
                app.errorVenta = false
            }

            onCantidadElegida: function(numero) {
                if (app.ventaBloqueada
                    || saleService.procesando
                    || app.imprimiendo) {
                    return
                }

                app.cantidad = numero
            }

            onCobroConfirmado: {
                app.confirmarVenta()
            }

            onNuevaVentaSolicitada: {
                app.nuevaVenta()
            }
        }
    }
}
