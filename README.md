
# GTI Technical Assesment
Technical Assesment for GTI.

## Requirements
- Docker
- PHP 8.2 or higher
- Composer
- MySql Server / MariaDB Server
## Installation
- on project root directory and docker folder copy `.env.example` and rename it `.env`
```bash
    cp .env.example .env
    cp docker/.env.example .env
```
- edit and put in necessary items on `.env`
```env
    DB_CONNECTION=mysql
    DB_HOST=db
    DB_PORT={DB_PORT}
    DB_DATABASE={DB_NAME}
    DB_USERNAME={DB_USERNAME}
    DB_PASSWORD={DB_PASSWORD}'
```
- edit and put in necessary items on `docker/.env`
```env
    DB_NAME={DB_NAME}'
    DB_ROOT_PASSWORD={DB_NAME}

```

- go to `{project_root_directory}/docker` and run
```bash
    docker compose up -d
```
- Once the docker container is running you need to interact with the container. To interact with the container you must run
```bash
    docker exec -it apache bash
```

- Once you've accessed the container. Install project dependencies by running:
``` bash
    composer install
```

- Then you can generate the application key
``` bash
    php artisan key:generate
```

- You can now migrate and seed the database, run:
```bash
    php artisan migrate --seed
```

- The Application should be running at this point



## Notes

- This application uses Bearer Authentication
- When the Database is seeded it generates default users you can use for login credentials
```
    ADMIN:
     email => admin@test.com
     password => 123password
    
    USER:
     email => user@test.com
     password => 123password
```
- To generate API Documentation you can run
```bash
    php artisan scribe:generate
```
you can access this by going to `http:://localhost:8080/docs`

- On `http:://localhost:8080/docs` you can download a postman collection that you can use to test the APIs.
## Running Tests

To run tests, run the following command

```bash
  php artisan test
```

