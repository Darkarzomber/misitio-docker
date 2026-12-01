# Mi Landing Page - Docker

Sitio web en PHP + Apache con MySQL, desplegado con Docker Compose.

## Estructura
- `index.html`: formulario de registro
- `guardar.php`, `vista.php`, `eliminar.php`: operaciones sobre la base de datos
- `enviar_correo.php`: envío de correo con PHPMailer
- `Dockerfile`, `docker-compose.yml`: infraestructura
- `init.sql`: estructura de la base de datos
- `.env.example`: variables de entorno de muestra

## Requisitos
- Docker y Docker Compose
- Git

## Despliegue desde cero
    git clone https://github.com/Darkarzomber/misitio-docker.git
    cd misitio-docker
    cp .env.example .env
    nano .env
    docker compose up -d --build

El sitio queda en http://localhost:8080

## Respaldo
    mkdir -p backups
    docker exec misitio_db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --databases LandingPageDB' > backups/respaldo_$(date +%F).sql

## Restauración
    docker exec -i misitio_db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' < backups/respaldo_FECHA.sql

## Seguridad
`.env` no se sube al repositorio. Las credenciales se leen con `getenv()`.
