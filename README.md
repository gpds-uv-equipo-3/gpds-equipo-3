
# GPDS – Equipo 3
## Proyecto: CATTOR

**Asignatura:** Gestión del Proceso de Desarrollo de Software  
**Semestre:** Quinto semestre  
**Número de equipo:** 3

---

## 1. Integrantes

| Integrante | Usuario de GitHub |
|---|---|
| Maximiliano Sánchez García | [@MaxGarcia-code](https://github.com/MaxGarcia-code) |
| Bryan Ramírez Robles | [@Squie33](https://github.com/Squie33) |
| Brian Alexander | [@nucamendi18](https://github.com/nucamendi18) |
| Miguel Ángel Pérez Morales | [@MiguelPerez28](https://github.com/MiguelPerez28) |
| Víctor Arturo Pacheco Ruiz | [@Victorpachecozk](https://github.com/Victorpachecozk) |

*Verificar los nombres completos y completar los usuarios de GitHub de cada integrante.*

---

## 2. Descripción del proyecto

**CATTOR** es un sistema web enfocado en la venta de boletos para viajes turísticos a diferentes destinos del mundo.

El proyecto busca mejorar y ampliar un sistema previamente desarrollado, incorporando nuevas funcionalidades y corrigiendo aspectos que dificultan su utilización.

---

## 3. Problemática

Actualmente, los clientes interesados en adquirir boletos para los viajes disponibles de CATTOR realizan el proceso de compra mediante WhatsApp. Esto provoca que el procedimiento dependa de la comunicación directa con el personal y que no exista un proceso de compra completamente automatizado.

Por esta razón, se busca mejorar el sistema para que los usuarios puedan consultar los viajes disponibles y realizar sus compras de una manera más sencilla, organizada y eficiente, reduciendo la dependencia de los procesos manuales.

---

## 4. Tecnologías utilizadas

Las tecnologías identificadas para el desarrollo y mantenimiento del sistema son:

- MariaDB
- MySQL
- PostgreSQL
- JavaScript
- TypeScript
- HTML
- CSS
- PHP

---

## 5. Mejoras principales del proyecto

1. Implementar una contraseña segura durante el registro de usuarios.
2. Incorporar notificaciones visuales cuando el usuario reciba un correo.
3. Mejorar los filtros para permitir búsquedas por países, ciudades y fechas.
4. Optimizar el registro de nuevos viajes desde el apartado de administración.
5. Realizar mejoras en la interfaz de usuario.
6. Mejorar el sistema de puntos de encuentro mediante enlaces de Google Maps.

---

## 6. Acuerdos de trabajo

1. **Organización y responsabilidad:** Cada integrante deberá cumplir con las actividades asignadas y respetar los tiempos de entrega establecidos por el equipo.

2. **Control de versiones:** Cada integrante trabajará en su propia rama de GitHub. Los cambios se incorporarán a la rama principal mediante Pull Requests y deberán ser revisados por otro compañero.

3. **Comunicación y colaboración:** El equipo mantendrá comunicación constante para compartir avances, resolver dudas, informar sobre problemas y coordinar la integración de las funcionalidades.

---

## 7. Repositorio

Este repositorio contiene la documentación y los cambios realizados durante el desarrollo del proyecto CATTOR.

[**Repositorio:** https://github.com/gpds-uv-equipo-3/gpds-equipo-3](https://github.com/gpds-uv-equipo-3/gpds-equipo-3)

---

## 8. Definición de Terminado (Definition of Done)

Una historia de usuario o funcionalidad se considerará terminada cuando cumpla con las siguientes condiciones:

1. **Criterios de aceptación:** La funcionalidad cumple todos los criterios de aceptación definidos en su historia de usuario en Jira.
2. **Implementación:** El código está implementado y funciona de acuerdo con los requisitos establecidos.
3. **Pruebas:** Se realizaron las pruebas correspondientes para comprobar el funcionamiento de la funcionalidad. Las pruebas automatizadas disponibles deben ejecutarse satisfactoriamente.
4. **Revisión de código:** Los cambios fueron enviados mediante un Pull Request y revisados por al menos otro integrante del equipo.
5. **Corrección de observaciones:** Los comentarios y observaciones realizados durante la revisión fueron atendidos antes de fusionar los cambios.
6. **Integración:** El Pull Request fue aprobado y fusionado correctamente en la rama `main`.
7. **Seguridad:** No se incluyen contraseñas, credenciales, archivos `.env` ni información sensible en el repositorio.
8. **Verificación final:** Se comprobó que la integración no afectara el funcionamiento de las funcionalidades existentes.

Una historia podrá cambiarse a estado **Done** en Jira únicamente cuando haya cumplido las condiciones aplicables de esta definición.

---


## 9. Criterios de aceptación

Para considerar que una tarea o historia de usuario está terminada, debe cumplir con los siguientes criterios:

- [ ] La funcionalidad cumple con los requisitos establecidos en la historia de usuario.
- [ ] Se cumplen los criterios de aceptación definidos en Jira.
- [ ] Se realizaron las pruebas correspondientes.
- [ ] Las pruebas finalizaron correctamente.
- [ ] No se introdujeron errores que afecten otras funcionalidades.
- [ ] El código fue revisado por otro integrante del equipo.
- [ ] Se atendieron las observaciones realizadas durante la revisión.
- [ ] El Pull Request cuenta con la aprobación correspondiente.
- [ ] GitHub Actions ejecutó correctamente el flujo de pruebas.
- [ ] Los cambios fueron fusionados a la rama `main`.
- [ ] La documentación fue actualizada cuando fue necesario.

## 10. Flujo de trabajo con GitHub

Para mantener una organización adecuada y facilitar la colaboración, el equipo seguirá el siguiente flujo de trabajo:

1. Consultar la historia de usuario o tarea asignada en Jira.
2. Crear una rama nueva a partir de `main`.
3. Realizar los cambios correspondientes en la rama de trabajo.
4. Ejecutar las pruebas necesarias para verificar el funcionamiento.
5. Subir los cambios al repositorio de GitHub.
6. Crear un Pull Request hacia la rama `main`, utilizando la plantilla establecida.
7. Solicitar la revisión de otro integrante del equipo.
8. Atender las observaciones y realizar las correcciones necesarias.
9. Verificar que GitHub Actions ejecute correctamente las pruebas.
10. Una vez aprobado el Pull Request, fusionar los cambios a `main`.

## 11. Integración continua mediante GitHub Actions

El proyecto utiliza GitHub Actions para automatizar la revisión de los cambios realizados en el repositorio.

El flujo de trabajo permite:

- Ejecutar comprobaciones automáticas del código.
- Detectar errores de sintaxis.
- Verificar que los cambios cumplan con las comprobaciones configuradas.
- Ejecutar el flujo de pruebas cuando se crea o actualiza un Pull Request.
- Mostrar los resultados de cada ejecución para facilitar la revisión del equipo.

La integración continua ayuda a detectar errores antes de fusionar los cambios a la rama `main` y contribuye a mantener la calidad del proyecto CATTOR.
