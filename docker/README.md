# Despliegue del contenedor web

`docker compose up --build -d` construye la aplicación y publica Nginx en el
puerto `8080`. La imagen compila los recursos de AssetMapper; Nginx sirve `/assets/`
con caché inmutable y compresión Gzip para respuestas de texto.

El contenedor escucha HTTP en el puerto 80. En producción, termina TLS en un
proxy inverso y configura Symfony para confiar únicamente en las direcciones/IP
de ese proxy. La aplicación envía `Strict-Transport-Security` solo cuando Symfony
reconoce la solicitud como HTTPS; por eso no se fuerza HTTPS en el servidor local
ni se debe confiar en `X-Forwarded-Proto` de clientes no confiables.
