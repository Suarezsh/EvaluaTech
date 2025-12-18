<div align="center">

# EvaluaTech 
### Sistema de Gestión y Calificación Automática de Exámenes 

</div>

<p align="center">
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5"/>
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3"/>
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript"/>
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap"/>
  <img src="https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white" alt="jQuery"/>
  <img src="https://img.shields.io/badge/OpenCV-5C3EE8?style=for-the-badge&logo=opencv&logoColor=white" alt="OpenCV"/>
</p>

<p align="center">
  <a href="https://github.com/Suarezsh/EvaluaTech" title="Repo">
    <img src="https://img.shields.io/badge/GitHub-Repositorio-blue?style=for-the-badge&logo=github" alt="Repo"/>
  </a>
</p>

> **Misión:** Transformar la evaluación educativa, ahorrando tiempo valioso a los docentes y proporcionando análisis de datos precisos para mejorar el rendimiento estudiantil.

**EvaluaTech** es una plataforma web integral diseñada para revolucionar la forma en que los docentes crean, administran y califican exámenes. El sistema automatiza el tedioso proceso de corrección manual mediante un innovador motor de Visión por Computadora que se ejecuta directamente en el navegador, garantizando eficiencia, privacidad y precisión.

---

## 📚 Tabla de Contenidos
1. [🚀 Demo en Vivo](#-demo-en-vivo)
2. [✨ Características Principales](#-características-principales)
3. [🤖 El Motor del Sistema: `algoritmoSuarezSH`](#-el-motor-del-sistema-algoritmosuarezsh)
4. [🖼️ Demostración del Escaneo](#️-demostración-del-escaneo-en-acción)
5. [🛠️ Stack Tecnológico](#️-stack-tecnológico)
6. [📦 Instalación y Puesta en Marcha](#-instalación-y-puesta-en-marcha)
7. [👨‍💻 Autor](#-autor)

---

## 🚀 Demo en Vivo

¡Prueba el sistema en tiempo real y explora todo su potencial!

- **URL:** [**https://evaluatech.sfysh.com/**](https://evaluatech.sfysh.com/)
- **Usuario:** `prueba`
- **Contraseña:** `123456`

---

## ✨ Características Principales

EvaluaTech ofrece una solución robusta para todo el ciclo de vida de la evaluación.

### 👨‍🏫 Para Docentes (`/app`):
-   🧠 **Gestión Académica Completa:** Administra tus estudiantes, cursos y exámenes en un solo lugar.
-   ✍️ **Creación de Exámenes Personalizados:** Diseña exámenes con títulos, notas, y organiza las preguntas por categorías.
-   🏦 **Banco de Preguntas Dinámico:** Crea preguntas con hasta 5 alternativas. ¡Incluso puedes añadir imágenes para mayor claridad!
-   📄 **Generación de Hojas de Examen:** Descarga en PDF tanto el examen para imprimir como la hoja de respuestas optimizada para la calificación automática.
-   🤖 **Calificación Automática (Individual y por Lotes):** Sube los exámenes escaneados (imagen o PDF) y observa cómo el sistema los califica en segundos.
-   📊 **Reportes y Analíticas Avanzadas:** Obtén estadísticas detalladas del rendimiento por estudiante, por examen y por pregunta para tomar decisiones informadas.

### 👑 Para Administradores (`/admin`):
-   🎓 **Gestión Central de Docentes:** Crea, edita y administra las cuentas de los docentes que utilizan la plataforma.
-   🔐 **Control Total de Acceso:** Define la vigencia de las cuentas y gestiona los permisos dentro del sistema.
-   📈 **Dashboard General:** Visualiza estadísticas clave de uso de la plataforma.

---

## 🤖 El Motor del Sistema: `algoritmoSuarezSH`

La joya de la corona de EvaluaTech es su motor de calificación, el **`algoritmoSuarezSH`**. Este no es un algoritmo común; se ejecuta **100% en el navegador del cliente** utilizando la potencia de **OpenCV.js**.

### ¿Cómo funciona la magia?

1.  **Corrección de Perspectiva:** El algoritmo identifica 4 marcadores en las esquinas de la hoja escaneada y los usa para corregir cualquier distorsión, obteniendo una imagen perfectamente plana.
2.  **Mapeo por Plantilla:** Utiliza el archivo `js/pdf_config.js` como un "mapa" que le indica dónde se encuentra cada burbuja de respuesta.
3.  **Análisis de Densidad de Píxeles:** En lugar de una simple lectura, analiza la "oscuridad" de cada burbuja para determinar si fue marcada por el estudiante.
4.  **Lógica de Decisión Inteligente:**
    -   ✅ **Correcto:** Si solo la burbuja correcta está marcada.
    -   ❌ **Incorrecto:** Si una burbuja incorrecta está marcada.
    -   ⚠️ **Error de Marca:** Si se marcan varias burbujas en la misma pregunta.
    -   ⭕ **En Blanco:** Si no se marca ninguna burbuja.

### Ventajas Competitivas:
-   🔐 **Privacidad Absoluta:** ¡Las imágenes de los exámenes nunca salen de la computadora del docente!
-   ⚡ **Rendimiento y Escalabilidad:** Reduce drásticamente la carga y los costos del servidor.
-   ⏱️ **Retroalimentación Instantánea:** Los resultados aparecen casi en tiempo real.

## 🖼️ Demostración del Escaneo en Acción

<div align="center">

**AQUI VA IMAGEN**

*(Sugerencia: Coloca aquí un GIF o una imagen de alta calidad que muestre el panel de diagnóstico visual del algoritmo mientras procesa una hoja de respuestas).*

</div>

---

## 🛠️ Stack Tecnológico

| Categoría   | Tecnología                                                                                             |
|-------------|--------------------------------------------------------------------------------------------------------|
| **Frontend**  | `HTML5`, `CSS3`, `JavaScript (ES6+)`, `Bootstrap 5`, `jQuery`, `Chart.js`, `SweetAlert2`, `DataTables.js` |
| **Backend**   | `PHP 8.2` (Puro, sin frameworks)                                                                       |
| **Base de Datos**| `MySQL` / `MariaDB`                                                                                    |
| **Motor CV**  | `OpenCV.js` (Visión por Computadora en el cliente)                                                     |
| **Servidor**  | `Apache` (Compatible con entornos como XAMPP)                                                          |

---

## 📦 Instalación y Puesta en Marcha

Para ejecutar este proyecto en tu entorno local:

1.  **Configurar Entorno:** Instala [XAMPP](https://www.apachefriends.org/es/index.html) (Apache + PHP + MySQL).
2.  **Clonar Repositorio:**
    ```bash
    git clone https://github.com/Suarezsh/EvaluaTech.git
    ```
    Mueve el proyecto a tu carpeta `htdocs`.
3.  **Base de Datos:**
    - Crea una DB llamada `sistema_examenes` en `phpMyAdmin`.
    - Importa `bd.txt` (o `bd.sql`) para generar las tablas.
4.  **Configurar Conexión:**
    - Verifica que las credenciales en `admin/bd/conexion.php` y `app/bd/conexion.php` sean correctas (`root` y sin contraseña por defecto en XAMPP).
5.  **Ejecutar:** Inicia Apache y MySQL, y navega a `http://localhost/EvaluaTech/`.

---

## 👨‍💻 Autor

Desarrollado con dedicación por **Suarez.sh**.

<p align="center">
  <a href="https://github.com/Suarezsh" title="GitHub">
    <img src="https://img.shields.io/badge/GitHub-Suarezsh-blue?style=social&logo=github" alt="GitHub"/>
  </a>
  <a href="https://sfysh.com/" title="Portfolio">
    <img src="https://img.shields.io/badge/Portfolio-sfysh.com-green?style=flat" alt="Portfolio"/>
  </a>
</p>