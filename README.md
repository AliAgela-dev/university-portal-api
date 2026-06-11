# University Portal API

A standalone **JSON REST API** for a university portal — Departments, Students, Courses, Professors and Enrollments. There is **no UI**: you consume it from any front-end you like (React, Vue, Angular, Svelte, plain `fetch`, a mobile app, Postman, …).

Built with Laravel using a clean **Controller → Service → DTO** architecture. **CORS is open**, so a browser front-end on any origin can call it.

---

## Base URL

- Local: `http://127.0.0.1:8000`
- Deployed: _set this to your deployment URL_

All endpoints are under **`/api`**. There is no authentication — it's an open teaching API.

## Quick look

```bash
GET /api            # directory of resources
GET /api/students   # list students
```

```json
{
  "data": [
    {
      "id": 1,
      "name": "Alice Johnson",
      "email": "alice.johnson.1@students.uni.edu",
      "student_number": "S10001",
      "department": { "id": 1, "name": "Computer Science" }
    }
  ]
}
```

---

## Endpoints

Each resource has the five standard REST endpoints:

| Method | URL | Action |
|--------|-----|--------|
| `GET` | `/api/{resource}` | list all |
| `POST` | `/api/{resource}` | create one |
| `GET` | `/api/{resource}/{id}` | get one |
| `PUT` | `/api/{resource}/{id}` | update one |
| `DELETE` | `/api/{resource}/{id}` | delete one |

Resources: **`departments`**, **`students`**, **`courses`**, **`professors`**, **`enrollments`**.

### Request bodies (what to send on POST / PUT)

| Resource | Fields |
|----------|--------|
| `departments` | `name` (required) |
| `students` | `name` (required), `email` (required, unique), `student_number` (optional), `department_id` (optional) |
| `courses` | `title` (required), `course_code` (required, unique), `credit_hours` (required, 1–12), `department_id` (optional) |
| `professors` | `name` (required), `email` (required, unique), `department_id` (optional) |
| `enrollments` | `student_id` (required), `course_id` (required), `grade` (optional) |

> Relationships are sent as **ids** (`department_id`, `student_id`, `course_id`) and returned as **nested objects** (`"department": { "id": 1, "name": "..." }`).

### Response shapes

A single resource is wrapped in `data`:

```json
// GET /api/courses/3
{
  "data": {
    "id": 3,
    "title": "Web Development",
    "course_code": "CS305",
    "credit_hours": 3,
    "department": { "id": 1, "name": "Computer Science" }
  }
}
```

```json
// GET /api/enrollments/1
{
  "data": {
    "id": 1,
    "grade": "A",
    "student": { "id": 5, "name": "Alice Johnson" },
    "course":  { "id": 3, "title": "Web Development", "course_code": "CS305" }
  }
}
```

A list is a `data` array. A delete returns `{ "message": "... deleted." }`.

### Status codes

| Code | When |
|------|------|
| `200` | OK (list, show, update, delete) |
| `201` | Created (POST) |
| `404` | No record with that id — `{ "message": "Student not found." }` |
| `422` | Validation failed (see below) |

Validation errors look like this:

```json
{
  "message": "The email field is required.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

---

## Examples

**curl**

```bash
# list
curl http://127.0.0.1:8000/api/departments

# create
curl -X POST http://127.0.0.1:8000/api/departments \
  -H "Content-Type: application/json" \
  -d '{"name":"Robotics"}'

# update
curl -X PUT http://127.0.0.1:8000/api/departments/13 \
  -H "Content-Type: application/json" \
  -d '{"name":"Robotics & AI"}'

# delete
curl -X DELETE http://127.0.0.1:8000/api/departments/13
```

**JavaScript (any front-end)**

```js
const API = "http://127.0.0.1:8000/api";

// GET
const res = await fetch(`${API}/students`);
const { data } = await res.json();

// POST
await fetch(`${API}/students`, {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ name: "Sara Ali", email: "sara@uni.edu", department_id: 1 }),
});
```

---

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed     # creates tables + rich sample data
php artisan serve              # http://127.0.0.1:8000
```

The seeder loads a generous data set: **12 departments, 36 professors, 77 courses, 240 students, ~1,280 enrollments.**

Run the test suite:

```bash
php artisan test
```

---

## Deploy it

This repo is container-ready (see `Dockerfile`). It uses SQLite, so it needs no separate database service.

**Railway** (easiest — auto-detects the Dockerfile)
1. Push this repo to GitHub.
2. On [railway.app](https://railway.app): _New Project → Deploy from GitHub repo_ → pick this repo.
3. Railway builds the Dockerfile and gives you a public URL. Done.

**Render**
1. Push to GitHub.
2. On [render.com](https://render.com): _New → Web Service_ → connect the repo → Runtime **Docker**.
3. Deploy. You get a public `*.onrender.com` URL.

**Fly.io** (CLI)
```bash
fly launch        # detects the Dockerfile, creates fly.toml
fly deploy
```

> **Data note:** the container uses SQLite on its local disk and runs `migrate --seed` on boot, so the API always starts with fresh sample data. Records created at runtime are lost when the container restarts/redeploys. That's fine for a teaching API. To persist data, attach a volume for `database/database.sqlite` or switch `DB_CONNECTION` to a hosted Postgres/MySQL.

---

## Data model

```
departments --+--< students        (a student belongs to a department)
              +--< courses
              +--< professors

students --< enrollments >-- courses   (an enrollment links one student to one
                                        course, with an optional grade)
```

## Architecture

Same layered design as the rest of the course projects:

- **Routes** (`routes/api.php`) — `Route::apiResource()` per resource.
- **Controllers** (`app/Http/Controllers/Api`) — validate input, call the service, return JSON.
- **Services** (`app/Services`) — all database access; return DTOs.
- **DTOs** (`app/DTOs`) — typed objects; `toArray()` produces the JSON shape.
