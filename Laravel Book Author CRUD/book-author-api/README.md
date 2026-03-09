# Book & Author Management System API

A RESTful API built with Laravel 11 for managing books and authors. This system provides full CRUD operations for both entities with proper request validation and clean code architecture.

## Features

- **Author Management**: Create, read, update, and delete authors
- **Book Management**: Create, read, update, and delete books
- **Relationships**: One-to-Many relationship between Authors and Books
- **Validation**: Comprehensive request validation for all endpoints
- **JSON API**: Clean JSON responses for all operations
- **RESTful Design**: Follows RESTful API conventions

## Requirements

- PHP >= 8.2
- Composer
- SQLite (default) or MySQL/PostgreSQL

## Installation

### 1. Clone the Repository

```bash
cd book-author-api
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup

By default, the application uses SQLite. Create the database file:

```bash
touch database/database.sqlite
```

For MySQL/PostgreSQL, update the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_author_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations

Execute the migration command to create the database tables:

```bash
php artisan migrate
```

### 6. Start the Development Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Authors

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/authors` | List all authors |
| POST | `/api/authors` | Create a new author |
| GET | `/api/authors/{id}` | Get a specific author |
| PUT | `/api/authors/{id}` | Update an author |
| DELETE | `/api/authors/{id}` | Delete an author |

### Books

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/books` | List all books |
| POST | `/api/books` | Create a new book |
| GET | `/api/books/{id}` | Get a specific book |
| PUT | `/api/books/{id}` | Update a book |
| DELETE | `/api/books/{id}` | Delete a book |

## Request/Response Examples

### Authors

#### Create Author

**Request:**
```http
POST /api/authors
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "bio": "A prolific writer with over 20 years of experience."
}
```

**Response:**
```json
{
    "success": true,
    "message": "Author created successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@example.com",
        "bio": "A prolific writer with over 20 years of experience.",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z"
    }
}
```

#### List All Authors

**Request:**
```http
GET /api/authors
```

**Response:**
```json
{
    "success": true,
    "message": "Authors retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john.doe@example.com",
            "bio": "A prolific writer...",
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "books_count": 3
        }
    ]
}
```

#### Get Single Author

**Request:**
```http
GET /api/authors/1
```

**Response:**
```json
{
    "success": true,
    "message": "Author retrieved successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@example.com",
        "bio": "A prolific writer...",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z",
        "books_count": 3,
        "books": [
            {
                "id": 1,
                "title": "The Great Adventure",
                "author_id": 1,
                "published_year": 2020,
                "created_at": "2024-01-15T10:35:00.000000Z",
                "updated_at": "2024-01-15T10:35:00.000000Z"
            }
        ]
    }
}
```

#### Update Author

**Request:**
```http
PUT /api/authors/1
Content-Type: application/json

{
    "name": "John Smith",
    "bio": "Updated biography"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Author updated successfully",
    "data": {
        "id": 1,
        "name": "John Smith",
        "email": "john.doe@example.com",
        "bio": "Updated biography",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T11:00:00.000000Z"
    }
}
```

#### Delete Author

**Request:**
```http
DELETE /api/authors/1
```

**Response:**
```json
{
    "success": true,
    "message": "Author deleted successfully",
    "data": null
}
```

### Books

#### Create Book

**Request:**
```http
POST /api/books
Content-Type: application/json

{
    "title": "The Great Adventure",
    "author_id": 1,
    "published_year": 2020
}
```

**Response:**
```json
{
    "success": true,
    "message": "Book created successfully",
    "data": {
        "id": 1,
        "title": "The Great Adventure",
        "author_id": 1,
        "published_year": 2020,
        "created_at": "2024-01-15T10:35:00.000000Z",
        "updated_at": "2024-01-15T10:35:00.000000Z",
        "author": {
            "id": 1,
            "name": "John Doe",
            "email": "john.doe@example.com",
            "bio": "A prolific writer..."
        }
    }
}
```

#### List All Books

**Request:**
```http
GET /api/books
```

**Response:**
```json
{
    "success": true,
    "message": "Books retrieved successfully",
    "data": [
        {
            "id": 1,
            "title": "The Great Adventure",
            "author_id": 1,
            "published_year": 2020,
            "created_at": "2024-01-15T10:35:00.000000Z",
            "updated_at": "2024-01-15T10:35:00.000000Z",
            "author": {
                "id": 1,
                "name": "John Doe",
                "email": "john.doe@example.com"
            }
        }
    ]
}
```

#### Get Single Book

**Request:**
```http
GET /api/books/1
```

**Response:**
```json
{
    "success": true,
    "message": "Book retrieved successfully",
    "data": {
        "id": 1,
        "title": "The Great Adventure",
        "author_id": 1,
        "published_year": 2020,
        "created_at": "2024-01-15T10:35:00.000000Z",
        "updated_at": "2024-01-15T10:35:00.000000Z",
        "author": {
            "id": 1,
            "name": "John Doe",
            "email": "john.doe@example.com",
            "bio": "A prolific writer..."
        }
    }
}
```

#### Update Book

**Request:**
```http
PUT /api/books/1
Content-Type: application/json

{
    "title": "The Great Adventure - Revised Edition",
    "published_year": 2021
}
```

**Response:**
```json
{
    "success": true,
    "message": "Book updated successfully",
    "data": {
        "id": 1,
        "title": "The Great Adventure - Revised Edition",
        "author_id": 1,
        "published_year": 2021,
        "created_at": "2024-01-15T10:35:00.000000Z",
        "updated_at": "2024-01-15T11:15:00.000000Z",
        "author": {
            "id": 1,
            "name": "John Doe",
            "email": "john.doe@example.com"
        }
    }
}
```

#### Delete Book

**Request:**
```http
DELETE /api/books/1
```

**Response:**
```json
{
    "success": true,
    "message": "Book deleted successfully",
    "data": null
}
```

## Validation Rules

### Author Validation

| Field | Rules | Description |
|-------|-------|-------------|
| name | required, string, max:255 | Author's full name |
| email | required, string, email, max:255, unique | Author's email address |
| bio | nullable, string, max:1000 | Author's biography (optional) |

### Book Validation

| Field | Rules | Description |
|-------|-------|-------------|
| title | required, string, max:255 | Book title |
| author_id | required, integer, exists:authors,id | Author ID (must exist) |
| published_year | required, integer, min:1000, max:current_year+1 | Publication year |

## Database Structure

### Authors Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint unsigned | Primary key, auto-increment |
| name | varchar(255) | Author's name |
| email | varchar(255) | Unique email address |
| bio | text | Biography (nullable) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

### Books Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint unsigned | Primary key, auto-increment |
| title | varchar(255) | Book title |
| author_id | bigint unsigned | Foreign key to authors.id |
| published_year | integer | Year of publication |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

### Relationships

- **Author** has many **Books** (`hasMany`)
- **Book** belongs to one **Author** (`belongsTo`)
- Foreign key constraint with cascade delete on `author_id`

## Project Structure

```
book-author-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthorController.php
│   │   │   ├── BookController.php
│   │   │   └── Controller.php
│   │   └── Requests/
│   │       ├── StoreAuthorRequest.php
│   │       ├── UpdateAuthorRequest.php
│   │       ├── StoreBookRequest.php
│   │       └── UpdateBookRequest.php
│   └── Models/
│       ├── Author.php
│       └── Book.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_authors_table.php
│       └── 2024_01_01_000002_create_books_table.php
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   └── database.php
├── storage/
├── composer.json
├── .env.example
├── artisan
└── README.md
```

## Useful Commands

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migrate (drop all tables and re-run)
php artisan migrate:fresh

# Start development server
php artisan serve

# Run tests
php artisan test

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Generate application key
php artisan key:generate
```

## Testing the API

You can test the API using tools like:

- [Postman](https://www.postman.com/)
- [Insomnia](https://insomnia.rest/)
- [cURL](https://curl.se/)
- [HTTPie](https://httpie.io/)

### Example cURL Commands

```bash
# Create an author
curl -X POST http://localhost:8000/api/authors \
  -H "Content-Type: application/json" \
  -d '{"name":"Jane Doe","email":"jane@example.com","bio":"A great author"}'

# List all authors
curl http://localhost:8000/api/authors

# Create a book
curl -X POST http://localhost:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{"title":"My Book","author_id":1,"published_year":2024}'

# List all books
curl http://localhost:8000/api/books
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
