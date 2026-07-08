# MEDIBOT AI Service

Microservicio HTTP para aislar las llamadas de IA fuera de la aplicacion Laravel principal.

## Endpoints

```txt
GET /health
POST /generate
```

`POST /generate` requiere el header:

```txt
X-MEDIBOT-TOKEN: medibot-local-token
```

Body:

```json
{
  "prompt": "Responde solo OK",
  "temperature": 0.35,
  "maxOutputTokens": 300
}
```

Para imagenes, Laravel envia tambien `inlineData` con `mime_type` y `data` en base64.

## Proveedores

- Texto: Groq.
- Imagenes: Groq Vision.
- Imagenes locales opcionales: Ollama con `moondream`.

## Ejecutar

Desde la raiz del proyecto:

```bash
php -S 127.0.0.1:8101 -t microservices/ai-service/public
```

La app Laravel consume este servicio usando:

```env
AI_MICROSERVICE_ENABLED=true
AI_MICROSERVICE_URL=http://127.0.0.1:8101
AI_MICROSERVICE_TOKEN=medibot-local-token
```

Si el microservicio no esta activo, Laravel usa su fallback interno.
