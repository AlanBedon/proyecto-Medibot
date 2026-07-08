# MEDIBOT AI

Sistema web en Laravel para gestionar pacientes, doctores, administradores, citas medicas, diagnosticos, historial clinico, certificados PDF y asistencia con IA usando Groq.

## Stack

- PHP 8.2+
- Laravel 12
- MySQL/MariaDB desde XAMPP
- Blade + Bootstrap 5 + Font Awesome
- Groq como proveedor principal gratuito para texto
- Groq Vision como proveedor para analisis de imagenes
- Ollama local como opcion para pruebas de imagenes
- Microservicio HTTP local para aislar llamadas de IA
- DomPDF para certificados y reportes PDF

## Modulos principales

### Paciente

- Registro e inicio de sesion.
- Chat medico con IA para orientar sintomas.
- Asistente paso a paso para crear citas.
- Edicion, cancelacion y eliminacion logica de sus citas.
- Historial medico visible con diagnosticos propios.
- Escaner de imagenes medicas con IA.

### Doctor

- Panel con citas pendientes, confirmadas y atendidas.
- Vista de sus citas asignadas.
- Editar horario/estado de citas.
- Confirmar, cancelar o eliminar citas.
- Atender cita y registrar diagnostico.
- Generar borrador de informe medico con IA.
- Historial medico de sus pacientes.
- Certificado PDF por cita atendida.

### Administrador

- Dashboard general del sistema.
- CRUD de pacientes.
- CRUD de doctores, incluyendo creacion de usuario doctor para login.
- CRUD de administradores.
- CRUD de citas.
- Filtrado de citas por doctor.
- Atencion de citas y registro de diagnosticos.
- Cambio de nivel clinico de diagnostico.
- Reportes PDF.
- Certificado PDF por cita.
- Panel de IA administrativa con analisis operativo.

## Niveles de diagnostico

Los diagnosticos usan tres niveles:

- `NORMAL`
- `MEDIO`
- `GRAVE`

Estos niveles se guardan en `diagnosticos.nivelUrgencia`.

## Integracion de IA

La IA esta separada en dos capas:

- Laravel arma el prompt con datos controlados de la base de datos.
- El microservicio local recibe el prompt y llama al proveedor configurado.

Flujo:

```txt
Base de datos -> Laravel -> MedibotAiService -> Microservicio IA -> Groq/Groq Vision -> Respuesta
```

Endpoint interno:

```txt
POST http://127.0.0.1:8101/generate
```

Proveedor actual para texto:

```env
AI_PROVIDER=groq
GROQ_MODEL=llama-3.3-70b-versatile
```

Proveedor actual para imagenes:

```env
AI_IMAGE_PROVIDER=groq
GROQ_VISION_MODEL=meta-llama/llama-4-scout-17b-16e-instruct
```

Si el microservicio o el proveedor no responden, el sistema usa respuestas locales de respaldo para que el flujo no se rompa.

## Variables de entorno IA

En `.env`:

```env
AI_PROVIDER=groq
AI_IMAGE_PROVIDER=groq
AI_MICROSERVICE_ENABLED=true
AI_MICROSERVICE_URL=http://127.0.0.1:8101
AI_MICROSERVICE_TOKEN=medibot-local-token
AI_MICROSERVICE_TIMEOUT=25

OLLAMA_BASE_URL=http://127.0.0.1:11434
OLLAMA_VISION_MODEL=moondream
OLLAMA_TIMEOUT=60

GROQ_API_KEY=tu_clave_groq
GROQ_MODEL=llama-3.3-70b-versatile
GROQ_VISION_MODEL=meta-llama/llama-4-scout-17b-16e-instruct
GROQ_BASE_URL=https://api.groq.com/openai/v1
GROQ_TIMEOUT=20
```

No subas claves reales a repositorios publicos. Si una clave se comparte por accidente, borrala en el panel del proveedor y crea una nueva.

## Archivos importantes

- `routes/web.php`: rutas web, API interna, admin, doctor y paciente.
- `app/Http/Controllers/AdminController.php`: administracion, CRUD, reportes e IA administrativa.
- `app/Http/Controllers/DoctorController.php`: citas del doctor, atencion, diagnosticos y certificados.
- `app/Http/Controllers/ChatController.php`: chat medico publico y autenticado.
- `app/Http/Controllers/Api/AiAppointmentController.php`: asistente IA de citas y escaner.
- `app/Services/MedibotAiService.php`: reglas medicas locales, prompts y llamadas al microservicio.
- `microservices/ai-service/public/index.php`: microservicio que llama a Groq y Groq Vision.
- `resources/views/pdf`: plantillas PDF.
- `docs/MICROSERVICES.md`: arquitectura de microservicios aplicada.
- `docs/PROMPTS_DATOS.md`: datos de entrada y salida usados en los prompts.
- `docs/IA_GROQ_OLLAMA.md`: conexion actual de IA.

## PDFs

La generacion PDF usa `barryvdh/laravel-dompdf`.

Plantillas:

- `resources/views/pdf/certificado-cita.blade.php`
- `resources/views/pdf/reporte-citas.blade.php`

Rutas principales:

- Admin: `/admin/citas/{id}/certificado-pdf`
- Doctor: `/doctor/citas/{id}/certificado-pdf`
- Reporte admin: `/admin/reportes/citas-pdf`

## Instalacion local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Con XAMPP, asegurate de tener MySQL encendido y la base configurada en `.env`.

## Comandos utiles

```bash
php artisan config:clear
php artisan migrate
php artisan view:cache
php artisan test
```

Levantar microservicio de IA:

```bash
php -S 127.0.0.1:8101 -t microservices/ai-service/public
```

Verificar microservicio:

```bash
php artisan microservice:ai-check
```

## Usuarios

El proyecto trae un admin por migracion:

```txt
Correo: admin@medibot.com
Clave: Admin12345
```

Cuando el administrador crea un doctor desde el CRUD, tambien se crea o actualiza un usuario con rol `doctor` usando el correo del doctor. El panel doctor busca su perfil medico por correo.
