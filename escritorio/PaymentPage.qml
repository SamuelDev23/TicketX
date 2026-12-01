import QtQuick
import QtQuick.Controls
import QtQuick.Layouts

Item {
    id: root

    property var evento: null
    property string metodo: ""
    property bool procesando: false
    property bool completado: false

    readonly property var tiposEntrada:
        evento && evento.tipos_entrada
        ? evento.tipos_entrada
        : []

    readonly property var tipoSeleccionado:
        selectorTipo.currentIndex >= 0
        && selectorTipo.currentIndex < tiposEntrada.length
        ? tiposEntrada[selectorTipo.currentIndex]
        : null

    readonly property real precioUnitario:
        tipoSeleccionado ? Number(tipoSeleccionado.precio) : 0

    readonly property real total:
        precioUnitario * cantidad.value

    signal volver()

    signal pagoConfirmado(
        var evento,
        var tipoEntrada,
        int cantidad,
        string metodo
    )

    function reiniciar() {
        simulacion.stop()

        metodo = ""
        procesando = false
        completado = false

        cantidad.value = 1
        selectorTipo.currentIndex = tiposEntrada.length > 0 ? 0 : -1
    }

    function confirmarPago() {
        if (completado
            || !tipoSeleccionado
            || (metodo !== "cash" && metodo !== "card")) {
            return
        }

        completado = true

        pagoConfirmado(
            evento,
            tipoSeleccionado,
            cantidad.value,
            metodo
        )
    }

    ButtonGroup {
        id: grupoPago
        exclusive: true
    }

    Timer {
        id: simulacion
        interval: 1800
        repeat: false

        onTriggered: {
            root.procesando = false
            root.confirmarPago()
        }
    }

    ScrollView {
        id: scroll

        anchors.fill: parent
        clip: true

        contentWidth: availableWidth
        contentHeight: contenido.implicitHeight + 64

        ColumnLayout {
            id: contenido

            x: 32
            y: 32
            width: scroll.availableWidth - 64
            spacing: 20

            RowLayout {
                Layout.fillWidth: true

                Button {
                    text: "← Eventos"
                    enabled: !root.procesando

                    onClicked: root.volver()
                }

                Item {
                    Layout.fillWidth: true
                }

                Label {
                    text: "VENTA DE ENTRADAS"
                    color: "#aab3c9"
                    font.pixelSize: 12
                }
            }

            Label {
                text: root.evento ? root.evento.nombre : ""
                color: "white"
                font.pixelSize: 28
                font.bold: true
                wrapMode: Text.WordWrap

                Layout.fillWidth: true
            }

            Label {
                text: root.evento ? root.evento.lugar : ""
                color: "#aab3c9"
                wrapMode: Text.WordWrap

                Layout.fillWidth: true
            }

            Label {
                text: "Tipo de entrada"
                color: "white"
                font.pixelSize: 18
            }

            ComboBox {
                id: selectorTipo

                Layout.fillWidth: true

                model: root.tiposEntrada
                textRole: "nombre"

                enabled: root.tiposEntrada.length > 0
                         && !root.procesando
                         && !root.completado
            }

            Label {
                visible: root.tiposEntrada.length === 0
                text: "Este evento no tiene tipos de entrada disponibles."
                color: "#ff9caa"
                wrapMode: Text.WordWrap

                Layout.fillWidth: true
            }

            Rectangle {
                Layout.fillWidth: true
                implicitHeight: resumen.implicitHeight + 40

                radius: 16
                color: "#1c2232"

                RowLayout {
                    id: resumen

                    anchors {
                        left: parent.left
                        right: parent.right
                        top: parent.top
                        margins: 20
                    }

                    spacing: 24

                    ColumnLayout {
                        spacing: 8

                        Label {
                            text: "Cantidad"
                            color: "#aab3c9"
                        }

                        SpinBox {
                            id: cantidad

                            from: 1
                            to: 20
                            value: 1

                            enabled: root.tipoSeleccionado !== null
                                     && !root.procesando
                                     && !root.completado
                        }

                        Label {
                            text: "Precio por entrada: "
                                  + root.precioUnitario.toFixed(2)
                                  + " €"

                            color: "#aab3c9"
                        }
                    }

                    Item {
                        Layout.fillWidth: true
                    }

                    ColumnLayout {
                        Label {
                            text: "TOTAL"
                            color: "#aab3c9"
                        }

                        Label {
                            text: root.total.toFixed(2) + " €"
                            color: "white"
                            font.pixelSize: 32
                            font.bold: true
                        }
                    }
                }
            }

            Label {
                text: "Método de pago"
                color: "white"
                font.pixelSize: 20
                font.bold: true
            }

            RowLayout {
                Layout.fillWidth: true
                spacing: 16

                enabled: root.tipoSeleccionado !== null
                         && !root.procesando
                         && !root.completado

                Button {
                    Layout.fillWidth: true
                    implicitHeight: 70

                    text: "Metálico"
                    checkable: true

                    ButtonGroup.group: grupoPago

                    // El estado se mantiene vinculado a root.metodo.

                    checked: root.metodo === "cash"
                    highlighted: checked

                    onClicked: root.metodo = "cash"
                }

                Button {
                    Layout.fillWidth: true
                    implicitHeight: 70

                    text: "Tarjeta · Datáfono"
                    checkable: true

                    ButtonGroup.group: grupoPago

                    checked: root.metodo === "card"
                    highlighted: checked

                    onClicked: root.metodo = "card"
                }
            }

            Label {
                Layout.fillWidth: true
                wrapMode: Text.WordWrap

                color: root.completado ? "#83e6b5" : "#aab3c9"

                text: {
                    if (root.completado) {
                        return "Pago simulado confirmado con "
                               + (root.metodo === "card"
                                  ? "tarjeta."
                                  : "metálico.")
                    }

                    if (root.procesando)
                        return "Datáfono simulado: esperando autorización…"

                    if (root.metodo === "cash")
                        return "Recibe el efectivo antes de confirmar."

                    if (root.metodo === "card")
                        return "Simularemos la autorización del datáfono."

                    return "Selecciona un método de pago."
                }
            }

            BusyIndicator {
                running: root.procesando
                visible: running

                Layout.alignment: Qt.AlignHCenter
            }

            Button {
                Layout.fillWidth: true
                implicitHeight: 52

                visible: !root.completado

                enabled: root.tipoSeleccionado !== null
                         && (root.metodo === "cash"
                             || root.metodo === "card")
                         && !root.procesando

                text: root.metodo === "card"
                      ? "Simular pago con tarjeta"
                      : root.metodo === "cash"
                        ? "Confirmar efectivo recibido"
                        : "Selecciona un método de pago"

                onClicked: {
                    if (root.metodo === "card") {
                        root.procesando = true
                        simulacion.start()
                    } else if (root.metodo === "cash") {
                        root.confirmarPago()
                    }
                }
            }

            Button {
                Layout.fillWidth: true
                implicitHeight: 52

                visible: root.completado
                text: "Nueva venta"

                onClicked: root.volver()
            }
        }
    }
}