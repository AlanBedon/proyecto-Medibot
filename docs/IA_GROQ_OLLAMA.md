# Conexion IA Groq y vision

Esta guia explica donde esta conectada la IA actual del proyecto MEDIBOT AI.

## Archivos principales

```txt
config/services.php
app/Services/MedibotAiService.php
microservices/ai-service/public/index.php
```

## Proveedor de texto

El texto se genera con Groq desde el microservicio:

```env
AI_PROVIDER=groq
GROQ_API_KEY=tu_clave_groq
GROQ_MODEL=llama-3.3-70b-versatile
GROQ_VISION_MODEL=meta-llama/llama-4-scout-17b-16e-instruct
GROQ_BASE_URL=https://api.groq.com/openai/v1
GROQ_TIMEOUT=20
```

Funciones de Laravel que arman prompts:

- `generarRespuestaIa`
- `generarRespuestaAgendamientoIa`
- `generarAnalisisAdministrativo`
- `generarAnalisisAdministrativoEstructurado`
- `generarBorradorAtencionMedica`

## Proveedor de imagenes

Las imagenes se procesan con Groq Vision:

```env
AI_IMAGE_PROVIDER=groq
GROQ_VISION_MODEL=meta-llama/llama-4-scout-17b-16e-instruct
```

Ollama puede quedar como opcion local de pruebas:

```env
AI_IMAGE_PROVIDER=ollama
OLLAMA_BASE_URL=http://127.0.0.1:11434
OLLAMA_VISION_MODEL=moondream
OLLAMA_TIMEOUT=60
```

Funcion principal:

- `analizarImagenMedica`

## Endpoint interno

Laravel envia los prompts al microservicio por:

```txt
POST http://127.0.0.1:8101/generate
```

Header:

```txt
X-MEDIBOT-TOKEN: medibot-local-token
```

Body:

```json
{
  "prompt": "texto armado por Laravel",
  "temperature": 0.35,
  "maxOutputTokens": 300
}
```

## Probar

Levantar microservicio:

```bash
php -S 127.0.0.1:8101 -t microservices/ai-service/public
```

Verificar desde Laravel:

```bash
php artisan microservice:ai-check
```

Si responde `OK`, Laravel ya esta conectado al microservicio y Groq esta respondiendo.

Para imagenes locales opcionales con Ollama:

```bash
ollama pull moondream
```

Luego prueba el escaner desde la pantalla de paciente.

## Respaldo local

Si Groq Vision u Ollama fallan, `MedibotAiService` devuelve respuestas locales para que el usuario no quede bloqueado. Eso mantiene funcionando el chat, el triaje y la agenda aun cuando el proveedor externo no responda.
