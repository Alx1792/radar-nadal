FROM php:8.4-cli

WORKDIR /app
COPY web/ /app

# Carpeta donde se montará el volumen radar-dades
RUN mkdir -p /dades

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "/app"]
