# 🚀 Guía de Deploy - Generador de Presupuestos Huella Studios

## Opciones de Hosting Gratuito

### 1. **Render.com** (Recomendado) ⭐

**Ventajas:**
- ✅ Plan gratuito con 750 horas/mes
- ✅ Soporte nativo para Laravel
- ✅ Base de datos PostgreSQL gratuita
- ✅ Deploy automático desde GitHub
- ✅ SSL gratuito

**Pasos para deploy:**

1. **Sube tu código a GitHub:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git remote add origin https://github.com/TU_USUARIO/huella-fee.git
   git push -u origin main
   ```

2. **Crea cuenta en Render:**
   - Ve a https://render.com
   - Regístrate con GitHub

3. **Crea un nuevo Web Service:**
   - Click en "New +" → "Web Service"
   - Conecta tu repositorio de GitHub
   - Configura:
     - **Name:** `huella-fee`
     - **Environment:** `PHP`
     - **Build Command:** `composer install --no-dev --optimize-autoloader && php artisan key:generate --force`
     - **Start Command:** `php artisan serve --host=0.0.0.0 --port=$PORT`

4. **Configura Variables de Entorno:**
   En la sección "Environment" agrega:
   ```
   APP_NAME=Huella Studios
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=(se genera automáticamente)
   LOG_CHANNEL=stderr
   LOG_LEVEL=error
   ```

5. **Deploy:**
   - Click en "Create Web Service"
   - Espera a que termine el build (5-10 minutos)
   - Tu app estará disponible en: `https://huella-fee.onrender.com`

---

### 2. **Railway.app**

**Ventajas:**
- ✅ $5 de crédito mensual gratis
- ✅ Deploy muy simple
- ✅ Base de datos incluida

**Pasos:**

1. Ve a https://railway.app
2. Conecta tu GitHub
3. Click en "New Project" → "Deploy from GitHub repo"
4. Selecciona tu repositorio
5. Railway detectará automáticamente que es Laravel
6. Agrega variables de entorno en "Variables"
7. ¡Listo! Tu app estará en una URL tipo: `https://huella-fee.up.railway.app`

---

### 3. **Fly.io**

**Ventajas:**
- ✅ Tier gratuito generoso
- ✅ Muy rápido

**Pasos:**

1. Instala Fly CLI:
   ```bash
   curl -L https://fly.io/install.sh | sh
   ```

2. Login:
   ```bash
   fly auth login
   ```

3. Inicializa:
   ```bash
   fly launch
   ```

4. Sigue las instrucciones en pantalla

---

## ⚙️ Configuración Importante

### Variables de Entorno Necesarias

Asegúrate de configurar estas variables en tu plataforma de hosting:

```env
APP_NAME="Huella Studios"
APP_ENV=production
APP_DEBUG=false
APP_KEY=(generar con: php artisan key:generate)
LOG_CHANNEL=stderr
LOG_LEVEL=error
```

### Permisos de Storage

Si usas almacenamiento de archivos, asegúrate de que `storage/` y `bootstrap/cache/` tengan permisos de escritura.

---

## 📝 Notas Importantes

1. **Base de Datos:** Esta app no requiere base de datos (usa SQLite localmente), así que no necesitas configurar una en producción.

2. **Archivos Temporales:** Los PDFs se generan on-demand y no se guardan, así que no necesitas storage persistente.

3. **SSL:** Todas las plataformas mencionadas incluyen SSL gratuito.

4. **Límites del Plan Gratuito:**
   - **Render:** 750 horas/mes (suficiente para uso moderado)
   - **Railway:** $5 crédito/mes (suficiente para apps pequeñas)
   - **Fly.io:** 3 VMs compartidas gratis

---

## 🔧 Troubleshooting

### Error: "APP_KEY not set"
- Genera una clave: `php artisan key:generate`
- Copia el valor y agrégalo como variable de entorno `APP_KEY`

### Error: "Storage not writable"
- En Render/Railway, esto generalmente no es problema
- Si persiste, verifica permisos en `storage/` y `bootstrap/cache/`

### La app se "duerme" después de inactividad
- **Render:** El plan gratuito "duerme" después de 15 min de inactividad
- **Solución:** Usa un servicio como UptimeRobot para hacer ping cada 5 minutos

---

## 🎯 Recomendación Final

**Para empezar rápido:** Usa **Render.com**
- Es el más fácil de configurar
- Tiene buena documentación
- Soporte excelente para Laravel

¿Necesitas ayuda? Abre un issue en el repositorio.

