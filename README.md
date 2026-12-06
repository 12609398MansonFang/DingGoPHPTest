
# DingGo PHP Technical Assessment

## Prerequisites

- Git
- Docker Desktop

Ensure Docker Desktop is running before proceeding.

All terminal commands below are written for Windows PowerShell.

## Step 0 - Stop existing Docker containers

Stop all running Docker containers to avoid port conflicts.

Note: This will also stop containers unrelated to this project.
Skip this step if ports 8000 and 1433 are already available.

```powershell
docker ps -q | ForEach-Object { docker stop $_ }
```

Verify that no containers are running.

```powershell
docker ps
```

## Step 1 - Create a project directory

Navigate to your preferred working directory and run:

```powershell
mkdir DingGo
cd DingGo
```

## Step 2 - Clone the repository

```powershell
git clone YOUR_GITHUB_REPOSITORY_URL
cd DingGoPHPTest
```

## Step 3 - Configure the environment file

Create a `.env` file from the provided template.

```powershell
Copy-Item .env.example .env
```

Open the `.env` file using a text editor and ensure the following configuration is present.

```ini
COMPOSE_PROJECT_NAME=dinggo-assessment

APP_NAME=DingGo
APP_ENV=local
APP_KEY=
APP_DEBUG=false
APP_URL=http://localhost:8000

DB_CONNECTION=sqlsrv
DB_HOST=sqlserver
DB_PORT=1433
DB_DATABASE=DingGoPHPTest
DB_USERNAME=sa
DB_PASSWORD=
DB_ENCRYPT=yes
DB_TRUST_SERVER_CERTIFICATE=true

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

DINGGO_API_BASE_URL=https://app.dev.aws.dinggo.com.au/phptest/
```

Ensure COMPOSE_PROJECT_NAME is unique to this installation.
If a Docker project with this name already exists, choose a different name to avoid reusing an existing database volume.

Set DB_PASSWORD to a strong password containing uppercase and lowercase letters, numbers and special characters.

Avoid using `$` in the password to prevent Docker Compose variable interpolation issues.

Leave APP_KEY empty for now.

Save the `.env` file.

## Step 4 - Build and start Docker containers

```powershell
docker compose up -d --build
```

Verify that both containers are running.

```powershell
docker compose ps -a
```

Both `app` and `sqlserver` should have a status of Up.

## Step 5 - Generate the Laravel application key

```powershell
docker compose exec app php artisan key:generate --show
```

Copy the generated key, including the `base64:` prefix, into the `.env` file.

```ini
APP_KEY=base64:YOUR_GENERATED_KEY
```

Save the `.env` file.

Recreate the application container to apply the updated environment variables.

```powershell
docker compose up -d --force-recreate --no-deps app
```

## Step 6 - Create the SQL Server database

Check that SQL Server has completed its initialisation.

```powershell
docker compose logs sqlserver --tail=30
```

Once SQL Server is ready for client connections, create the database.

```powershell
docker compose exec sqlserver /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -C -Q "IF DB_ID('DingGoPHPTest') IS NULL CREATE DATABASE [DingGoPHPTest];"
```

Enter the database password configured in Step 3 when prompted.

## Step 7 - Run database migrations

```powershell
docker compose exec app php artisan migrate
```

Verify that all migrations have been executed successfully.

```powershell
docker compose exec app php artisan migrate:status
```

All migrations should display a status of Ran.

The database tables, constraints and relationships are created automatically through Laravel migrations.

The supplied `database/schema.sql` file is provided for reference and does not need to be executed separately.

## Step 8 - Launch the application

Open the following URL in your browser:

http://localhost:8000

Log in using your DingGo API username and key.

Vehicle and repair quote data will automatically be imported upon successful login.

The application is now ready to use.

## Step 9 - Run automated tests (Optional)

```powershell
docker compose exec app php artisan test --filter=DingGoApiServiceTest
```

## Step 10 - Stop the application

```powershell
docker compose down
```

The database is persisted using a Docker volume.

To restart the application:

```powershell
docker compose up -d
```
