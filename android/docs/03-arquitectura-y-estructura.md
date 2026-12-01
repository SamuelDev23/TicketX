# Arquitectura y estructura

La aplicación sigue una organización MVVM por capas dentro del módulo `app`.

## Capas

- `ui`: pantallas Compose, componentes reutilizables, ViewModels, navegación y tema visual.
- `domain`: modelos, contratos de repositorio y casos de uso.
- `data`: cliente Retrofit, DTOs y repositorios concretos.

## Puntos de entrada

- `MainActivity`: inicia Compose.
- `TicketXApplication`: crea el repositorio de salud usando `BuildConfig.API_BASE_URL`.
- `TicketXApp`: aplica `TicketXTheme` y monta `TicketXNavigation`.

## Estructura principal

```text
app/src/main/java/com/ticketx/app/
├── MainActivity.kt
├── TicketXApplication.kt
├── data/
│   ├── remote/api/TicketXApi.kt
│   ├── remote/dto/HealthResponseDto.kt
│   └── repository/HealthRepositoryImpl.kt
├── domain/
│   ├── model/
│   ├── repository/HealthRepository.kt
│   └── usecase/CheckApiHealth.kt
└── ui/
    ├── navigation/
    ├── splash/
    ├── welcome/
    ├── login/
    ├── events/
    ├── scanner/
    ├── components/
    └── theme/
```

## Navegación

Las rutas se declaran en `AppRoute` y se conectan en `TicketXNavigation`:

`Splash → Welcome → Login → Events → Scanner(eventId)`

La ruta del lector recibe `eventId` como argumento `Long`.
