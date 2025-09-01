# Translation Management Service

A Laravel-based API service for managing translations with support for multiple locales and tagging.

## Features

-   Store translations for multiple locales
-   Tag translations for context
-   CRUD operations for translations
-   Search translations by key, text, or tags
-   JSON export for frontend applications
-   Token-based authentication
-   Performance optimized for large datasets

## Setup Instructions

1. Clone the repository from "main" branch
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Generate test data: `php artisan translations:generate 100000`

## API Documentation

After setup, access API documentation at `/api/documentation`

## Performance Testing

The service is optimized for performance:

-   All endpoints respond in < 200ms
-   JSON export handles 100k+ records in < 500ms
-   Database indexing and query optimization
-   Caching for frequently accessed data

## Testing

Run tests with: `php artisan test`

## Docker Setup

1. Run `docker-compose up -d`
2. Access the application at `http://localhost:8000`

## Design Choices

-   Used custom token authentication for simplicity
-   Implemented database indexing for performance
-   Added caching for export endpoints
-   Used pagination for listing endpoints
-   Implemented search with multiple criteria
-   Followed PSR-12 and SOLID principles
