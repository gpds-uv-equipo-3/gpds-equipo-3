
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

Para considerar que una funcionalidad cumple con los requisitos del proyecto, deberá satisfacer las siguientes condiciones:

- [ ] La funcionalidad cumple con los requisitos establecidos en la historia de usuario.
- [ ] El sistema realiza correctamente la acción solicitada por el usuario.
- [ ] Se realizaron pruebas para verificar el funcionamiento esperado.
- [ ] No se presentan errores que impidan utilizar la funcionalidad.
- [ ] La interfaz es comprensible y permite utilizar la funcionalidad correctamente.
- [ ] Los cambios fueron enviados mediante un Pull Request.
- [ ] Otro integrante revisó el código y aprobó los cambios.
- [ ] Se atendieron las observaciones realizadas durante la revisión.
- [ ] Las pruebas automatizadas de GitHub Actions finalizaron correctamente.
- [ ] Los cambios fueron fusionados correctamente en la rama `main`.

La funcionalidad será aceptada cuando cumpla los criterios correspondientes y pueda comprobarse su correcto funcionamiento.

---

## 10. Flujo de trabajo con GitHub

El equipo utilizará el siguiente proceso para integrar cambios al proyecto:

1. Crear una rama individual para desarrollar la funcionalidad.
2. Realizar los cambios correspondientes en el código.
3. Ejecutar las pruebas necesarias.
4. Crear un Pull Request utilizando la plantilla del repositorio.
5. Solicitar la revisión de otro integrante.
6. Corregir las observaciones realizadas.
7. Verificar que GitHub Actions ejecute correctamente las pruebas.
8. Aprobar y fusionar el Pull Request en la rama `main`.

---

## 11. Integración continua (GitHub Actions)

El proyecto utilizará GitHub Actions para automatizar la ejecución de pruebas durante el proceso de integración de cambios.

El flujo de trabajo permitirá:

- Ejecutar pruebas automatizadas.
- Detectar errores durante el desarrollo.
- Verificar los cambios enviados mediante Pull Requests.
- Comprobar que los cambios puedan integrarse correctamente a la rama principal.

La integración se considerará satisfactoria cuando las verificaciones configuradas finalicen correctamente.

