cmake_minimum_required(VERSION 3.18)

project(EventikDesktop VERSION 0.1 LANGUAGES CXX)

set(CMAKE_CXX_STANDARD 17)
set(CMAKE_CXX_STANDARD_REQUIRED ON)

find_package(Qt6 REQUIRED COMPONENTS Quick Network QuickControls2)

qt_standard_project_setup(REQUIRES 6.10)

# ---------------------------------------------------------
# libusb
# ---------------------------------------------------------

# En Windows puedes configurar, por ejemplo:
# LIBUSB_ROOT=C:/dependencias/libusb
set(LIBUSB_ROOT "" CACHE PATH
    "Carpeta de instalación de libusb"
)

set(LIBUSB_HINTS)

if(LIBUSB_ROOT)
    list(APPEND LIBUSB_HINTS "${LIBUSB_ROOT}")
endif()

# Ubicaciones de Homebrew en macOS.
if(APPLE)
    list(APPEND LIBUSB_HINTS
        /opt/homebrew/opt/libusb
        /usr/local/opt/libusb
    )
endif()

find_path(LIBUSB_INCLUDE_DIR
    NAMES libusb.h
    HINTS ${LIBUSB_HINTS}
    PATH_SUFFIXES
        include/libusb-1.0
        include
    REQUIRED
)

find_library(LIBUSB_LIBRARY
    NAMES
        usb-1.0
        libusb-1.0
    HINTS ${LIBUSB_HINTS}
    PATH_SUFFIXES
        lib
        lib64
    REQUIRED
)

# ---------------------------------------------------------
# Contenido importado, si existe
# ---------------------------------------------------------

if(EXISTS "${CMAKE_CURRENT_LIST_DIR}/importedcontent/CMakeLists.txt")
    add_subdirectory(
        "${CMAKE_CURRENT_LIST_DIR}/importedcontent"
    )
endif()

# ---------------------------------------------------------
# Aplicación
# ---------------------------------------------------------

qt_add_executable(appEventikDesktop
    main.cpp
)

qt_add_qml_module(appEventikDesktop
    URI EventikDesktop

    QML_FILES
        Main.qml
        SalePage.qml
        EventsPage.qml

    SOURCES
        eventservice.h
        eventservice.cpp
        usbprinter.h
        usbprinter.cpp
        authservice.h authservice.cpp
        saleservice.h saleservice.cpp
        qrgenerator.h qrgenerator.cpp
        qrcodegen.hpp qrcodegen.cpp
        apiconfig.h
        RESOURCES
        desktop.md

)

# ---------------------------------------------------------
# Recursos
# ---------------------------------------------------------

qt_add_resources(appEventikDesktop "datos_prueba"
    PREFIX "/"

    FILES
        eventos.json
        qr-prueba.png
)

# ---------------------------------------------------------
# Propiedades del ejecutable
# ---------------------------------------------------------

set_target_properties(appEventikDesktop PROPERTIES
    MACOSX_BUNDLE_BUNDLE_VERSION
        "${PROJECT_VERSION}"

    MACOSX_BUNDLE_SHORT_VERSION_STRING
        "${PROJECT_VERSION_MAJOR}.${PROJECT_VERSION_MINOR}"

    MACOSX_BUNDLE TRUE
    WIN32_EXECUTABLE TRUE
)

# ---------------------------------------------------------
# Encabezados y bibliotecas
# ---------------------------------------------------------

target_include_directories(appEventikDesktop PRIVATE
    "${LIBUSB_INCLUDE_DIR}"
)

target_link_libraries(appEventikDesktop PRIVATE
    Qt6::Quick
    Qt6::Network
    Qt6::QuickControls2
    "${LIBUSB_LIBRARY}"
)

# ---------------------------------------------------------
# Instalación
# ---------------------------------------------------------

include(GNUInstallDirs)

install(TARGETS appEventikDesktop
    BUNDLE DESTINATION .
    LIBRARY DESTINATION "${CMAKE_INSTALL_LIBDIR}"
    RUNTIME DESTINATION "${CMAKE_INSTALL_BINDIR}"
)