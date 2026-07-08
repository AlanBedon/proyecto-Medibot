# Microservicios en MEDIBOT AI

MEDIBOT AI usa una arquitectura mixta:

- Aplicacion principal monolitica modular en Laravel.
- Microservicio independiente para inteligencia artificial.

## Microservicio implementado

```txt
microservices/ai-service
```

Responsabilidad:

- Recibir peticiones HTTP desde Laravel.
- Encapsular llamadas a Groq para texto.
- Encapsular llamadas a Groq Vision para imagenes.
- Permitir Ollama como opcion local para pruebas de imagenes.
- Separar credenciales y comunicacion de IA del sistema principal.
- Responder estado de salud con `/health`.
- Responder generaciones IA con `/generate`.

## Comunicacion

Laravel llama al microservicio con:

```txt
POST http://127.0.0.1:8101/generate
```

Header:

```txt
X-MEDIBOT-TOKEN: medibot-local-token
```

Configuracion Laravel:

```env
AI_MICROSERVICE_ENABLED=true
AI_MICROSERVICE_URL=http://127.0.0.1:8101
AI_MICROSERVICE_TOKEN=medibot-local-token
AI_MICROSERVICE_TIMEOUT=25
AI_PROVIDER=groq
GROQ_MODEL=llama-3.3-70b-versatile
AI_IMAGE_PROVIDER=groq
GROQ_VISION_MODEL=meta-llama/llama-4-scout-17b-16e-instruct
OLLAMA_BASE_URL=http://127.0.0.1:11434
OLLAMA_VISION_MODEL=moondream
```

## Arrancar el microservicio

Opcion 1:

```bash
php -S 127.0.0.1:8101 -t microservices/ai-service/public
```

Opcion 2 en Windows:

```bat
scripts\start-ai-microservice.bat
```

## Verificar

```bash
php artisan microservice:ai-check
```

Si `/health` responde `200`, el microservicio esta activo.

Si `/generate` responde `502`, la comunicacion Laravel -> microservicio funciona, pero el proveedor de IA rechazo o no completo la solicitud.

Casos comunes:

- Groq `429`: limite gratuito alcanzado temporalmente.
- Groq `401`: clave incorrecta o revocada.
- Groq Vision `401`: clave incorrecta o revocada.
- Groq Vision `413`: imagen base64 demasiado grande.
- Ollama opcional `Connection refused`: Ollama no esta instalado o no esta abierto.

## Flujo

```mermaid
flowchart LR
    Usuario["Paciente / Doctor / Admin"] --> Laravel["Laravel MEDIBOT AI"]
    Laravel --> Service["AI Microservice :8101"]
    Service --> Groq["Groq API"]
    Service --> Vision["Groq Vision"]
    Service --> Ollama["Ollama local opcional"]
    Laravel --> DB["MySQL / MariaDB"]
    Laravel --> PDF["DomPDF"]
```

## Por que cuenta como microservicio

El servicio de IA:

- Corre en un proceso separado.
- Tiene endpoints propios.
- Se comunica por HTTP.
- Puede levantarse, apagarse o reemplazarse sin modificar las rutas principales de Laravel.
- Aisla una responsabilidad del sistema: inteligencia artificial.
