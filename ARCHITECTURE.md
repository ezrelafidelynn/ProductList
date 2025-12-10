# 🏗️ Architecture Overview

## System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                         USER BROWSER                             │
│                    http://localhost:5173                         │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             │ HTTP Requests
                             │
┌────────────────────────────▼────────────────────────────────────┐
│                      VUE.JS FRONTEND                             │
│                         (Port 5173)                              │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  App.vue - Main Component                                 │  │
│  │  ├── Books List Display (Grid Layout)                     │  │
│  │  ├── Add/Edit Form Modal                                  │  │
│  │  ├── Delete Confirmation                                  │  │
│  │  └── API Integration                                      │  │
│  └──────────────────────────────────────────────────────────┘  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  services/api.js - API Service Layer                      │  │
│  │  ├── getAllBooks()                                        │  │
│  │  ├── getBook(isbn)                                        │  │
│  │  ├── createBook(data)                                     │  │
│  │  ├── updateBook(isbn, data)                              │  │
│  │  └── deleteBook(isbn)                                     │  │
│  └──────────────────────────────────────────────────────────┘  │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             │ Axios HTTP Calls
                             │ http://localhost:8000/api
                             │
┌────────────────────────────▼────────────────────────────────────┐
│                     LARAVEL BACKEND                              │
│                         (Port 8000)                              │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  routes/api.php - API Routes                              │  │
│  │  └── Route::apiResource('buku', BukuController::class)   │  │
│  └──────────────────┬───────────────────────────────────────┘  │
│                     │                                            │
│  ┌──────────────────▼───────────────────────────────────────┐  │
│  │  BukuController - Request Handler                         │  │
│  │  ├── index()    - GET    /api/buku                       │  │
│  │  ├── show()     - GET    /api/buku/{isbn}               │  │
│  │  ├── store()    - POST   /api/buku                       │  │
│  │  ├── update()   - PUT    /api/buku/{isbn}               │  │
│  │  └── destroy()  - DELETE /api/buku/{isbn}               │  │
│  └──────────────────┬───────────────────────────────────────┘  │
│                     │                                            │
│  ┌──────────────────▼───────────────────────────────────────┐  │
│  │  Buku Model - Eloquent ORM                                │  │
│  │  ├── Table: buku                                          │  │
│  │  ├── Primary Key: isbn                                    │  │
│  │  └── Fillable: isbn, judul, pengarang, tahun            │  │
│  └──────────────────┬───────────────────────────────────────┘  │
│                     │                                            │
│  ┌──────────────────▼───────────────────────────────────────┐  │
│  │  config/cors.php - CORS Configuration                     │  │
│  │  └── Allows: localhost:5173, localhost:3000              │  │
│  └──────────────────────────────────────────────────────────┘  │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             │ SQL Queries
                             │
┌────────────────────────────▼────────────────────────────────────┐
│                      MySQL DATABASE                              │
│                        (Port 3306)                               │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Database: buku_db                                        │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Table: buku                                        │  │  │
│  │  │  ├── isbn (VARCHAR, PRIMARY KEY)                   │  │  │
│  │  │  ├── judul (VARCHAR)                               │  │  │
│  │  │  ├── pengarang (VARCHAR)                           │  │  │
│  │  │  ├── tahun (INT)                                   │  │  │
│  │  │  ├── created_at (TIMESTAMP)                        │  │  │
│  │  │  └── updated_at (TIMESTAMP)                        │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

## Data Flow

### 1. GET All Books (Read)

```
User clicks on page
    ↓
Vue.js App.vue → mounted()
    ↓
api.getAllBooks()
    ↓
Axios GET → http://localhost:8000/api/buku
    ↓
Laravel Router → BukuController@index
    ↓
Buku::orderBy('tahun', 'desc')->get()
    ↓
MySQL: SELECT * FROM buku ORDER BY tahun DESC
    ↓
JSON Response → Vue.js
    ↓
Display in Grid Layout
```

### 2. POST Create Book (Create)

```
User fills form → clicks "Simpan"
    ↓
Vue.js submitForm()
    ↓
api.createBook(formData)
    ↓
Axios POST → http://localhost:8000/api/buku
    ↓
Laravel Router → BukuController@store
    ↓
Validation (isbn unique, required fields)
    ↓
Buku::create($validated)
    ↓
MySQL: INSERT INTO buku VALUES (...)
    ↓
JSON Response (201 Created) → Vue.js
    ↓
Close modal → Refresh list → Show success alert
```

### 3. PUT Update Book (Update)

```
User clicks "Edit" → modifies form → clicks "Update"
    ↓
Vue.js editBook(book) → submitForm()
    ↓
api.updateBook(isbn, formData)
    ↓
Axios PUT → http://localhost:8000/api/buku/{isbn}
    ↓
Laravel Router → BukuController@update
    ↓
Buku::findOrFail($isbn)
    ↓
Validation (required fields)
    ↓
$book->update($validated)
    ↓
MySQL: UPDATE buku SET ... WHERE isbn = ?
    ↓
JSON Response → Vue.js
    ↓
Close modal → Refresh list → Show success alert
```

### 4. DELETE Remove Book (Delete)

```
User clicks "Hapus" → confirms deletion
    ↓
Vue.js deleteBookConfirm(book)
    ↓
confirm() dialog → Yes
    ↓
api.deleteBook(isbn)
    ↓
Axios DELETE → http://localhost:8000/api/buku/{isbn}
    ↓
Laravel Router → BukuController@destroy
    ↓
Buku::findOrFail($isbn)
    ↓
$book->delete()
    ↓
MySQL: DELETE FROM buku WHERE isbn = ?
    ↓
JSON Response → Vue.js
    ↓
Refresh list → Show success alert
```

## Component Breakdown

### Frontend Components

**App.vue**

- Main application component
- Manages state (books array, form data, loading, errors)
- Handles CRUD operations
- Displays UI (header, buttons, cards, modal)

**services/api.js**

- Axios instance with base URL
- API method wrappers
- Centralized HTTP client configuration

### Backend Components

**BukuController.php**

- index(): List all books (ordered by year)
- show(): Get single book by ISBN
- store(): Create new book (with validation)
- update(): Update existing book
- destroy(): Delete book

**Buku.php (Model)**

- Eloquent ORM model
- Defines table name, primary key
- Mass assignment protection
- Timestamps enabled

**Migration**

- Creates buku table structure
- Defines columns and types
- Sets primary key

**Seeder**

- Populates initial sample data
- 10 sample books for testing

## API Endpoints

| Method | Endpoint           | Controller Method | Description   |
| ------ | ------------------ | ----------------- | ------------- |
| GET    | `/api/buku`        | index()           | Get all books |
| GET    | `/api/buku/{isbn}` | show()            | Get one book  |
| POST   | `/api/buku`        | store()           | Create book   |
| PUT    | `/api/buku/{isbn}` | update()          | Update book   |
| DELETE | `/api/buku/{isbn}` | destroy()         | Delete book   |

## Security Features

1. **CORS Protection**: Only allows requests from localhost:5173
2. **Validation**: Server-side input validation
3. **Primary Key**: ISBN as unique identifier
4. **SQL Injection Protection**: Eloquent ORM parameterized queries
5. **Error Handling**: Try-catch blocks in frontend and backend

## Performance Considerations

1. **Ordering**: Books sorted by year (DESC) in database query
2. **Single Page App**: No page reloads, smooth UX
3. **Async Operations**: All API calls are asynchronous
4. **Lazy Loading**: Components loaded on demand
5. **Optimistic UI**: Form closes before server response

## Scalability Options

Future improvements:

- Add pagination for large datasets
- Implement search/filter functionality
- Add authentication (Laravel Sanctum)
- Image uploads for book covers
- Category/genre classification
- Multiple language support
- Export to PDF/Excel
- Advanced filtering and sorting

---

This architecture follows the **MVC pattern** on the backend and **Component-based architecture** on the frontend, communicating via **RESTful API**.
