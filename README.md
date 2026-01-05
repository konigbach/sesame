# Sesame API

A work entry tracking system built with Symfony 8.

## What is this?

Sesame is a simple API for tracking work hours. Users can register, log in, and then create work entries to track when they start and stop working. Each user can only see and manage their own entries.

## Architecture

This project follows **Domain-Driven Design (DDD)** principles with a **hexagonal architecture** (also known as ports and adapters). We also use **CQRS** (Command Query Responsibility Segregation) to separate read and write operations.

### Layer Structure

```
src/
├── Application/     # Use cases (commands, queries, handlers)
├── Domain/          # Business logic and entities
├── Infrastructure/  # External concerns (database, security, events)
└── UI/              # Controllers and HTTP layer
```

**Domain** is the core - it knows nothing about the outside world. It contains our entities (`User`, `WorkEntry`), value objects (`Uuid`), and repository interfaces.

**Application** orchestrates use cases. Commands handle writes (create user, start work entry), queries handle reads (list users, get work entry). Each has a dedicated handler.

**Infrastructure** implements the interfaces defined in Domain. This is where Doctrine repositories, password hashers, and event buses live.

**UI** handles HTTP requests. Controllers receive requests, dispatch commands/queries, and return JSON responses.

### Why this structure?

The main benefit is that business logic stays isolated from framework concerns. We could swap Doctrine for another ORM, or Symfony for another framework, without touching the Domain layer. It also makes testing easier since we can mock infrastructure components.

## Authentication

Most endpoints require a JWT token. To get one:

1. Create a user account
2. Log in with your credentials
3. Use the returned token in the `Authorization` header

```
Authorization: Bearer <your-token>
```

## API Endpoints

### Authentication

#### POST /api/auth/login

Authenticate and get a JWT token.

**Request:**
```json
{
  "email": "john@example.com",
  "password": "your-password"
}
```

**Response (200):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "userId": "550e8400-e29b-41d4-a716-446655440000"
}
```

---

### Users

#### POST /api/users

Create a new user account. This is a public endpoint (no auth required).

**Request:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "securepassword123"
}
```

**Response (201):**
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000"
}
```

#### GET /api/users

List all users. Requires authentication.

**Response (200):**
```json
[
  {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "name": "John Doe",
    "email": "john@example.com",
    "createdAt": "2024-01-15T10:30:00+00:00",
    "updatedAt": null
  }
]
```

#### GET /api/users/{id}

Get a specific user by ID.

**Response (200):**
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000",
  "name": "John Doe",
  "email": "john@example.com",
  "createdAt": "2024-01-15T10:30:00+00:00",
  "updatedAt": null
}
```

#### PUT /api/users/{id}

Update a user's information.

**Request:**
```json
{
  "name": "John Smith",
  "email": "john.smith@example.com"
}
```

**Response (200):**
```json
{
  "message": "User updated"
}
```

#### DELETE /api/users/{id}

Delete a user.

**Response (204):**
```json
{
  "message": "User deleted"
}
```

---

### Work Entries

Work entries track time periods. Each entry has a start date and an optional end date. Users can only access their own entries.

#### POST /api/work-entries

Start a new work entry.

**Request:**
```json
{
  "startDate": "2024-01-15T09:00:00+00:00"
}
```

The `startDate` is optional - if omitted, it defaults to the current time.

**Response (201):**
```json
{
  "id": "660e8400-e29b-41d4-a716-446655440001"
}
```

#### GET /api/work-entries

List all work entries for the authenticated user.

**Response (200):**
```json
[
  {
    "id": "660e8400-e29b-41d4-a716-446655440001",
    "userId": "550e8400-e29b-41d4-a716-446655440000",
    "startDate": "2024-01-15T09:00:00+00:00",
    "endDate": "2024-01-15T17:30:00+00:00",
    "createdAt": "2024-01-15T09:00:00+00:00",
    "updatedAt": "2024-01-15T17:30:00+00:00"
  }
]
```

#### GET /api/work-entries/{id}

Get a specific work entry. Returns 403 if the entry belongs to another user.

**Response (200):**
```json
{
  "id": "660e8400-e29b-41d4-a716-446655440001",
  "userId": "550e8400-e29b-41d4-a716-446655440000",
  "startDate": "2024-01-15T09:00:00+00:00",
  "endDate": null,
  "createdAt": "2024-01-15T09:00:00+00:00",
  "updatedAt": null
}
```

#### PUT /api/work-entries/{id}

Update a work entry's dates.

**Request:**
```json
{
  "startDate": "2024-01-15T09:00:00+00:00",
  "endDate": "2024-01-15T17:30:00+00:00"
}
```

**Response (200):**
```json
{
  "message": "Work entry updated"
}
```

#### DELETE /api/work-entries/{id}

Delete a work entry.

**Response (204):**
```json
{
  "message": "Work entry deleted"
}
```

#### POST /api/work-entries/{id}/finish

Finish a work entry by setting its end date.

**Request:**
```json
{
  "endDate": "2024-01-15T17:30:00+00:00"
}
```

The `endDate` is optional - if omitted, it defaults to the current time.

**Response (200):**
```json
{
  "message": "Work entry finished"
}
```

## Error Responses

The API returns consistent error responses:

**401 Unauthorized:**
```json
{
  "error": "Missing or invalid Authorization header"
}
```

**403 Forbidden:**
```json
{
  "error": "You do not have permission to access this resource"
}
```

**404 Not Found:**
```json
{
  "error": "User not found"
}
```

## Running Locally

```bash
# Start the containers
docker compose up -d

# Run migrations
docker compose exec php bin/console doctrine:migrations:migrate

# Run tests
docker compose exec php ./bin/phpunit
```

The API will be available at `http://localhost:8080`.

## E2E Testing

A shell script is provided to test the complete workflow:

```bash
./e2e-test.sh
```

This script runs through the full user journey:

1. **Create a user** - Registers a new test account
2. **Login** - Authenticates and obtains a JWT token
3. **Create work entry** - Starts a new work entry
4. **Finish work entry** - Sets the end date on the entry
5. **Verify** - Fetches the entry to confirm it was updated
6. **Check Elasticsearch** - Queries the `users` and `work_entries` indices

Example output:

```
=== E2E Test Starting ===

1. Creating user...
Response: {"id":"8e5119f6-a963-4a7a-a8a4-39371d2b70ff"}
User ID: 8e5119f6-a963-4a7a-a8a4-39371d2b70ff

2. Logging in...
Token obtained: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

3. Creating work entry...
Response: {"id":"d4b65861-2032-459c-9818-fd6abc3c7a43"}

4. Finishing work entry...
Response: {"message":"Work entry finished"}

5. Fetching work entry to verify...
Response: {"id":"d4b65861-2032-459c-9818-fd6abc3c7a43","endDate":"2024-01-15T17:30:00+00:00",...}

6. Checking Elasticsearch indices...
Users index: {"hits":{"total":{"value":5},...}}
Work entries index: {"hits":{"total":{"value":4},...}}

=== E2E Test Complete ===
```

## Tech Stack

- PHP 8.4
- Symfony 8
- PostgreSQL 16
- Doctrine ORM
- PHPUnit for testing
- Docker for local development
- Deptrac for architecture enforcement
- Elasticsearch for indexing and searching data
- PHPStan for static analysis
