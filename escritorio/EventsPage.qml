import QtQuick
import QtQuick.Controls
import QtQuick.Layouts

Item {
    id: root

    property var eventos: []
    property string nombreEmpleado: ""
    property bool cargando: false
    property string errorCarga: ""

    property bool comprobandoApi: false
    property bool apiCorrecta: false
    property string estadoApi: ""

    signal eventoElegido(var evento)
    signal actualizarSolicitado()
    signal healthSolicitado()

    Connections {
        target: eventService

        function onHealthResultado(correcto, mensaje) {
            root.comprobandoApi = false
            root.apiCorrecta = correcto
            root.estadoApi = mensaje
        }
    }

    ColumnLayout {
        anchors.fill: parent
        anchors.margins: 32
        spacing: 20

        RowLayout {
            Layout.fillWidth: true
            spacing: 12

            Label {
                text: "eventik."
                color: "#b7a4ff"
                font.pixelSize: 32
                font.bold: true
            }

            Item {
                Layout.fillWidth: true
            }

            Button {
                text: root.comprobandoApi
                      ? "Conectando…"
                      : "Comprobar API"

                enabled: !root.comprobandoApi

                onClicked: {
                    root.comprobandoApi = true
                    root.estadoApi = "Comprobando conexión…"
                    root.healthSolicitado()
                }
            }

            Button {
                text: "Actualizar"
                enabled: !root.cargando

                onClicked: root.actualizarSolicitado()
            }
        }

        Label {
            text: "Selecciona un evento"
            color: "white"
            font.pixelSize: 28
            font.bold: true
        }

        Label {
            text: "Empleado: " + root.nombreEmpleado
            color: "#aab3c9"
            wrapMode: Text.WordWrap
            Layout.fillWidth: true
        }

        Label {
            text: root.estadoApi
            visible: text.length > 0

            color: root.comprobandoApi
                   ? "#aab3c9"
                   : root.apiCorrecta
                     ? "#83e6b5"
                     : "#ff9caa"

            wrapMode: Text.WordWrap
            Layout.fillWidth: true
            Layout.maximumHeight: 90
            clip: true
        }

        BusyIndicator {
            running: root.cargando
            visible: running
            Layout.alignment: Qt.AlignHCenter
        }

        Label {
            text: root.errorCarga
            visible: text.length > 0
            color: "#ff9caa"
            wrapMode: Text.WordWrap
            Layout.fillWidth: true
        }

        ScrollView {
            id: scroll

            Layout.fillWidth: true
            Layout.fillHeight: true

            clip: true
            contentWidth: availableWidth
            contentHeight: lista.implicitHeight

            ColumnLayout {
                id: lista

                width: scroll.availableWidth
                spacing: 16

                Repeater {
                    model: root.eventos

                    delegate: Button {
                        id: botonEvento

                        required property var modelData

                        Layout.fillWidth: true
                        implicitHeight: contenido.implicitHeight + 40

                        enabled: !root.cargando

                        background: Rectangle {
                            radius: 16

                            color: botonEvento.down
                                   ? "#38435d"
                                   : botonEvento.hovered
                                     ? "#283249"
                                     : "#1c2232"

                            border.color: "#414d68"
                        }

                        contentItem: RowLayout {
                            id: contenido

                            spacing: 20

                            ColumnLayout {
                                Layout.fillWidth: true
                                spacing: 8

                                Label {
                                    text: botonEvento.modelData.nombre
                                    color: "white"
                                    font.pixelSize: 24
                                    font.bold: true

                                    Layout.fillWidth: true
                                    wrapMode: Text.WordWrap
                                }

                                Label {
                                    text: botonEvento.modelData.lugar || ""
                                    color: "#aab3c9"

                                    Layout.fillWidth: true
                                    wrapMode: Text.WordWrap
                                }
                            }

                            Label {
                                text: "→"
                                color: "#b7a4ff"
                                font.pixelSize: 32
                            }
                        }

                        onClicked: root.eventoElegido(
                            botonEvento.modelData
                        )
                    }
                }

                Label {
                    visible: root.eventos.length === 0
                             && !root.cargando
                             && root.errorCarga.length === 0

                    text: "No hay eventos disponibles."
                    color: "#aab3c9"
                }
            }
        }
    }
}
