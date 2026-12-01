import QtQuick
import QtQuick.Controls
import QtQuick.Layouts

Item {
    id: root

    property var evento: null
    property var tipoSeleccionado: null

    property int cantidad: 1

    property bool procesando: false
    property bool bloqueada: false
    property bool impresionCompletada: false

    property string mensaje: ""
    property bool hayError: false

    readonly property var tiposEntrada:
        evento && evento.tipos_entrada
        ? evento.tipos_entrada
        : []

    readonly property int precioCentimos: tipoSeleccionado
        ? Math.round(Number(tipoSeleccionado.precio) * 100)
        : 0

    readonly property int totalCentimos:
        precioCentimos * cantidad

    signal volverSolicitado()
    signal tipoElegido(var tipo)
    signal cantidadElegida(int numero)
    signal cobroConfirmado()
    signal nuevaVentaSolicitada()

    function euros(centimos) {
        return (centimos / 100).toLocaleString(
            Qt.locale("es_ES"), "f", 2
        ) + " €"
    }

    ColumnLayout {
        anchors.fill: parent
        anchors.margins: 24
        spacing: 24

        // ==========================================
        // CABECERA
        // ==========================================

        RowLayout {
            Layout.fillWidth: true
            spacing: 20

            Button {
                text: "← Eventos"

                enabled: !root.procesando && !root.bloqueada

                onClicked: root.volverSolicitado()
            }

            Label {
                text: root.evento ? root.evento.nombre : ""

                color: "white"
                font.pixelSize: 28
                font.bold: true

                Layout.fillWidth: true
                wrapMode: Text.WordWrap
            }

            Label {
                text: "SOLO EFECTIVO"
                color: "#aab3c9"
            }
        }

        RowLayout {
            Layout.fillWidth: true
            Layout.fillHeight: true
            spacing: 24

            // ==========================================
            // TARIFAS DEL EVENTO
            // ==========================================

            ColumnLayout {
                Layout.fillWidth: true
                Layout.fillHeight: true
                spacing: 18

                Label {
                    text: "Tipo de entrada"
                    color: "white"
                    font.pixelSize: 23
                    font.bold: true
                }

                Label {
                    text: root.evento
                          ? root.evento.lugar || ""
                          : ""

                    color: "#aab3c9"
                    Layout.fillWidth: true
                    wrapMode: Text.WordWrap
                }

                ScrollView {
                    id: tarifasScroll

                    Layout.fillWidth: true
                    Layout.fillHeight: true

                    clip: true
                    contentWidth: availableWidth
                    contentHeight: tarifas.implicitHeight

                    GridLayout {
                        id: tarifas

                        width: tarifasScroll.availableWidth

                        columns: 2
                        uniformCellWidths: true

                        columnSpacing: 14
                        rowSpacing: 14

                        Repeater {
                            model: root.tiposEntrada

                            delegate: Button {
                                id: botonTipo

                                required property var modelData

                                readonly property bool seleccionado:
                                    root.tipoSeleccionado !== null
                                    && String(root.tipoSeleccionado.id)
                                       === String(
                                           botonTipo.modelData.id
                                       )

                                Layout.fillWidth: true
                                Layout.minimumWidth: 150

                                implicitHeight: 120

                                enabled: !root.procesando
                                         && !root.bloqueada

                                background: Rectangle {
                                    radius: 16

                                    color: botonTipo.seleccionado
                                           ? "#7154d9"
                                           : botonTipo.down
                                             ? "#38435d"
                                             : "#293249"

                                    border.width: 2

                                    border.color:
                                        botonTipo.seleccionado
                                        ? "#c5b5ff"
                                        : "#414d68"
                                }

                                contentItem: Column {
                                    spacing: 10

                                    Label {
                                        width: parent.width

                                        text: botonTipo.modelData.nombre
                                        color: "white"
                                        font.pixelSize: 20

                                        horizontalAlignment:
                                            Text.AlignHCenter

                                        elide: Text.ElideRight
                                    }

                                    Label {
                                        width: parent.width

                                        text: root.euros(
                                            Math.round(
                                                Number(
                                                    botonTipo
                                                    .modelData.precio
                                                ) * 100
                                            )
                                        )

                                        color: "white"
                                        font.pixelSize: 30
                                        font.bold: true

                                        horizontalAlignment:
                                            Text.AlignHCenter
                                    }
                                }

                                onClicked: root.tipoElegido(
                                    botonTipo.modelData
                                )
                            }
                        }
                    }
                }

                Label {
                    visible: root.tiposEntrada.length === 0

                    text: "Este evento no tiene tarifas disponibles."
                    color: "#ff9caa"

                    wrapMode: Text.WordWrap
                    Layout.fillWidth: true
                }
            }

            // ==========================================
            // PANEL DE VENTA
            // ==========================================

            Rectangle {
                Layout.preferredWidth: 350
                Layout.fillHeight: true

                radius: 20
                color: "#1c2232"
                border.color: "#30394e"

                ScrollView {
                    id: panelScroll

                    anchors.fill: parent
                    anchors.margins: 24

                    clip: true
                    contentWidth: availableWidth
                    contentHeight: panel.implicitHeight

                    ColumnLayout {
                        id: panel

                        width: panelScroll.availableWidth
                        spacing: 16

                        Label {
                            text: "Venta en efectivo"
                            color: "white"
                            font.pixelSize: 23
                            font.bold: true
                        }

                        Label {
                            text: root.tipoSeleccionado
                                  ? root.tipoSeleccionado.nombre
                                    + " · "
                                    + root.euros(root.precioCentimos)
                                  : "Selecciona un tipo de entrada"

                            color: "#b7a4ff"
                            font.pixelSize: 18

                            wrapMode: Text.WordWrap
                            Layout.fillWidth: true
                        }

                        Label {
                            text: "Cantidad"
                            color: "white"
                            font.pixelSize: 18
                        }

                        GridLayout {
                            Layout.fillWidth: true

                            columns: 3
                            uniformCellWidths: true

                            columnSpacing: 10
                            rowSpacing: 10

                            Repeater {
                                model: 10

                                delegate: Button {
                                    id: botonCantidad

                                    required property int index

                                    readonly property int numero:
                                        index + 1

                                    Layout.fillWidth: true

                                    Layout.columnSpan:
                                        numero === 10 ? 3 : 1

                                    implicitHeight: 58
                                    text: numero.toString()

                                    enabled:
                                        root.tipoSeleccionado !== null
                                        && !root.procesando
                                        && !root.bloqueada

                                    background: Rectangle {
                                        radius: 10

                                        color:
                                            root.cantidad
                                            === botonCantidad.numero
                                            ? "#7154d9"
                                            : "#293249"

                                        border.color:
                                            root.cantidad
                                            === botonCantidad.numero
                                            ? "#c5b5ff"
                                            : "#414d68"
                                    }

                                    contentItem: Label {
                                        text: botonCantidad.text
                                        color: "white"

                                        font.pixelSize: 24
                                        font.bold: true

                                        horizontalAlignment:
                                            Text.AlignHCenter

                                        verticalAlignment:
                                            Text.AlignVCenter
                                    }

                                    onClicked:
                                        root.cantidadElegida(numero)
                                }
                            }
                        }

                        RowLayout {
                            Layout.fillWidth: true

                            Label {
                                text: "TOTAL"
                                color: "#aab3c9"
                            }

                            Item {
                                Layout.fillWidth: true
                            }

                            Label {
                                text: root.euros(root.totalCentimos)

                                color: "white"
                                font.pixelSize: 32
                                font.bold: true
                            }
                        }

                        Label {
                            text: "Recibe el efectivo antes de confirmar."
                            color: "#aab3c9"

                            wrapMode: Text.WordWrap
                            Layout.fillWidth: true
                        }

                        BusyIndicator {
                            running: root.procesando
                            visible: running

                            Layout.alignment: Qt.AlignHCenter
                        }

                        Label {
                            text: root.mensaje
                            visible: text.length > 0

                            color: root.hayError
                                   ? "#ff9caa"
                                   : "#83e6b5"

                            wrapMode: Text.WordWrap
                            Layout.fillWidth: true
                        }

                        // ==================================
                        // CONFIRMAR COBRO
                        // ==================================

                        Button {
                            id: confirmar

                            Layout.fillWidth: true
                            implicitHeight: 76

                            visible: !root.impresionCompletada

                            enabled:
                                root.tipoSeleccionado !== null
                                && !root.procesando
                                && !root.bloqueada

                            background: Rectangle {
                                radius: 12

                                color: !confirmar.enabled
                                       ? "#354052"
                                       : confirmar.down
                                         ? "#199c70"
                                         : "#24b985"
                            }

                            contentItem: Label {
                                text: root.procesando
                                      ? "Procesando…"
                                      : root.bloqueada
                                        ? "Operación pendiente"
                                        : "Confirmar cobro\ne imprimir"

                                color: "white"
                                font.pixelSize: 20
                                font.bold: true

                                horizontalAlignment:
                                    Text.AlignHCenter

                                verticalAlignment:
                                    Text.AlignVCenter
                            }

                            onClicked: root.cobroConfirmado()
                        }

                        // ==================================
                        // NUEVA VENTA
                        // ==================================

                        Button {
                            id: nuevaVenta

                            Layout.fillWidth: true
                            implicitHeight: 76

                            visible: root.impresionCompletada
                            enabled: !root.procesando

                            background: Rectangle {
                                radius: 12

                                color: nuevaVenta.down
                                       ? "#5c40bd"
                                       : "#7154d9"
                            }

                            contentItem: Label {
                                text: "Nueva venta"
                                color: "white"
                                font.pixelSize: 20
                                font.bold: true

                                horizontalAlignment:
                                    Text.AlignHCenter

                                verticalAlignment:
                                    Text.AlignVCenter
                            }

                            onClicked:
                                root.nuevaVentaSolicitada()
                        }

                        Label {
                            visible:
                                root.bloqueada && !root.procesando

                            text: root.impresionCompletada
                                  ? "Comprueba que han salido todos "
                                    + "los tickets antes de comenzar "
                                    + "una nueva venta."
                                  : root.hayError
                                    ? "Comprueba la operación antes "
                                      + "de repetirla. No vuelvas "
                                      + "a cobrar."
                                    : "La operación está pendiente "
                                      + "de completar."

                            color: "#aab3c9"
                            wrapMode: Text.WordWrap
                            Layout.fillWidth: true
                        }
                    }
                }
            }
        }
    }
}
