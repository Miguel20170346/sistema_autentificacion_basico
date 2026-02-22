# Usamos la imagen oficial de PHP con el servidor Apache
FROM php:apache

# Copiamos nuestro código PHP a la carpeta pública del servidor web en el contenedor
COPY . /var/www/html/

# Exponemos el puerto 80 (puerto por defecto de Apache)
EXPOSE 80